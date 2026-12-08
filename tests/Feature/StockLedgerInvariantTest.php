<?php

namespace Tests\Feature;

use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\ClientIssue;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\ItemGodownStock;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use LogicException;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class StockLedgerInvariantTest extends TestCase
{
    use RefreshDatabase;

    protected StockService $stockService;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->stockService = app(StockService::class);
        Permission::findOrCreate('manage-inventory', 'web');
        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');
    }

    public function test_multi_godown_stock_isolation_and_no_cross_contamination(): void
    {
        $item = Item::factory()->create(['opening_stock' => 0, 'current_stock' => 0]);
        $godownA = Godown::factory()->create(['name' => 'Yard A', 'code' => 'YD-A']);
        $godownB = Godown::factory()->create(['name' => 'Yard B', 'code' => 'YD-B']);

        // Add 30 to Yard A, 20 to Yard B
        $this->stockService->postMovement(
            item: $item,
            type: StockMovementType::Received,
            quantity: 30,
            remarks: 'Inward Yard A',
            userId: $this->user->id,
            godownId: $godownA->id
        );
        $this->stockService->postMovement(
            item: $item,
            type: StockMovementType::Received,
            quantity: 20,
            remarks: 'Inward Yard B',
            userId: $this->user->id,
            godownId: $godownB->id
        );

        $this->assertEquals(50.0, (float) $item->refresh()->current_stock);
        $this->assertEquals(30.0, $this->stockService->getGodownStock($item, $godownA->id));
        $this->assertEquals(20.0, $this->stockService->getGodownStock($item, $godownB->id));

        // Issuing 25 from Yard B MUST fail even though global stock is 50 and Yard A has 30
        $exceptionThrown = false;
        try {
            $this->stockService->postMovement(
                item: $item,
                type: StockMovementType::Issued,
                quantity: 25,
                remarks: 'Over-issue Yard B',
                userId: $this->user->id,
                godownId: $godownB->id
            );
        } catch (InsufficientStockException) {
            $exceptionThrown = true;
        }

        $this->assertTrue($exceptionThrown);
        $this->assertEquals(50.0, (float) $item->refresh()->current_stock);
        $this->assertEquals(30.0, $this->stockService->getGodownStock($item, $godownA->id));
        $this->assertEquals(20.0, $this->stockService->getGodownStock($item, $godownB->id));

        // Issuing 15 from Yard A leaves Yard A = 15, Yard B untouched at 20, total = 35
        $this->stockService->postMovement(
            item: $item,
            type: StockMovementType::Issued,
            quantity: 15,
            remarks: 'Dispatch Yard A',
            userId: $this->user->id,
            godownId: $godownA->id
        );

        $this->assertEquals(35.0, (float) $item->refresh()->current_stock);
        $this->assertEquals(15.0, $this->stockService->getGodownStock($item, $godownA->id));
        $this->assertEquals(20.0, $this->stockService->getGodownStock($item, $godownB->id));
    }

    public function test_fractional_large_zero_and_negative_quantities_and_ledger_immutability(): void
    {
        $item = Item::factory()->create(['opening_stock' => 0, 'current_stock' => 0]);

        $m1 = $this->stockService->postMovement($item, StockMovementType::Received, 100000.5, 'Large inward');
        $m2 = $this->stockService->postMovement($item, StockMovementType::Issued, 0.25, 'Fractional issue');

        $this->assertEquals(100000.25, (float) $item->refresh()->current_stock);
        $this->assertEquals(100000.25, (float) $m2->balance_after);

        // Zero and negative inputs rejected
        foreach ([0.0, -5.5] as $badQty) {
            try {
                $this->stockService->postMovement($item, StockMovementType::Received, $badQty);
                $this->fail('Expected InvalidArgumentException for quantity '.$badQty);
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }

        // Negative target adjustment rejected
        try {
            $this->stockService->adjustStock($item, -1, 'Negative attempt');
            $this->fail('Expected InvalidArgumentException for negative adjustment');
        } catch (InvalidArgumentException) {
            $this->addToAssertionCount(1);
        }

        // Ledger immutability: updating or deleting movements is blocked
        try {
            $m1->update(['quantity' => 1]);
            $this->fail('Expected LogicException when updating StockMovement');
        } catch (LogicException) {
            $this->addToAssertionCount(1);
        }

        try {
            $m1->delete();
            $this->fail('Expected LogicException when deleting StockMovement');
        } catch (LogicException) {
            $this->addToAssertionCount(1);
        }
    }

    public function test_random_sequence_maintains_global_and_per_godown_ledger_invariants(): void
    {
        mt_srand(424242);

        $items = [
            Item::factory()->create(['opening_stock' => 0, 'current_stock' => 0]),
            Item::factory()->create(['opening_stock' => 0, 'current_stock' => 0]),
        ];
        $godowns = [
            Godown::factory()->create(['name' => 'Inv Yard 1', 'code' => 'INV-1']),
            Godown::factory()->create(['name' => 'Inv Yard 2', 'code' => 'INV-2']),
        ];

        $client = clients::factory()->create();
        $activeIssues = [];
        $prevMovementCount = 0;

        for ($step = 0; $step < 60; $step++) {
            $item = $items[$step % 2];
            $godown = $godowns[mt_rand(0, 1)];
            $op = mt_rand(0, 5);

            try {
                if ($op === 0 || $op === 1) {
                    // Add / Receive inward stock into godown
                    $qty = round(mt_rand(5, 50) + (mt_rand(0, 3) * 0.25), 2);
                    $this->stockService->postMovement(
                        item: $item,
                        type: StockMovementType::Received,
                        quantity: $qty,
                        remarks: "Step {$step} inward",
                        userId: $this->user->id,
                        godownId: $godown->id
                    );
                } elseif ($op === 2) {
                    // Issue out of godown
                    $qty = round(mt_rand(1, 25) + (mt_rand(0, 2) * 0.5), 2);
                    $issue = ClientIssue::factory()->create([
                        'client_id' => $client->id,
                        'godown' => $godown->name,
                        'godown_id' => $godown->id,
                        'total_quantity' => $qty,
                        'status' => 'Dispatched',
                    ]);
                    $issue->items()->create([
                        'item_id' => $item->id,
                        'item_code' => $item->item_code,
                        'item_name' => $item->name,
                        'quantity' => $qty,
                        'rate' => 10,
                    ]);
                    $this->stockService->postMovement(
                        item: $item,
                        type: StockMovementType::Issued,
                        quantity: $qty,
                        remarks: "Step {$step} issue",
                        reference: $issue,
                        userId: $this->user->id,
                        godownId: $godown->id
                    );
                    $activeIssues[] = $issue;
                } elseif ($op === 3 && ! empty($activeIssues)) {
                    // Cancel an active issue via HTTP endpoint (must reverse stock once!)
                    $idx = array_rand($activeIssues);
                    $issue = $activeIssues[$idx];
                    unset($activeIssues[$idx]);

                    $this->actingAs($this->user)
                        ->post(route('admin.issue-to-client.cancel', $issue))
                        ->assertRedirect();
                } elseif ($op === 4) {
                    // Return to godown
                    $qty = round(mt_rand(1, 15) + 0.5, 2);
                    $this->stockService->postMovement(
                        item: $item,
                        type: StockMovementType::Returned,
                        quantity: $qty,
                        remarks: "Step {$step} return",
                        userId: $this->user->id,
                        godownId: $godown->id
                    );
                } else {
                    // Adjust godown balance
                    $target = round(mt_rand(0, 40), 2);
                    $this->stockService->adjustStock(
                        item: $item,
                        newQuantity: $target,
                        reason: "Step {$step} audit",
                        userId: $this->user->id,
                        godownId: $godown->id
                    );
                }
            } catch (InsufficientStockException|InvalidArgumentException) {
                // Expected domain rejections when stock is insufficient or delta is zero
            }

            // Assert monotonic movement count (movements never deleted/shrunk)
            $currentCount = StockMovement::count();
            $this->assertGreaterThanOrEqual($prevMovementCount, $currentCount);
            $prevMovementCount = $currentCount;

            // Assert exact ledger invariants for every item & every (item, godown)
            foreach ($items as $checkItem) {
                $checkItem->refresh();
                $signedGlobalSum = $this->computeSignedLedgerSum($checkItem->id, null);
                $this->assertEqualsWithDelta($signedGlobalSum, (float) $checkItem->current_stock, 0.0001);

                foreach ($godowns as $checkGodown) {
                    $godownStock = (float) (ItemGodownStock::where('item_id', $checkItem->id)
                        ->where('godown_id', $checkGodown->id)
                        ->value('current_stock') ?? 0.0);
                    $signedGodownSum = $this->computeSignedLedgerSum($checkItem->id, $checkGodown->id);
                    $this->assertEqualsWithDelta($signedGodownSum, $godownStock, 0.0001);
                }
            }
        }
    }

    public function test_stock_history_page_renders_running_balance_and_filters(): void
    {
        $item = Item::factory()->create(['opening_stock' => 0, 'current_stock' => 0]);

        $this->stockService->postMovement($item, StockMovementType::Received, 50, 'Initial Load');
        $this->stockService->postMovement($item, StockMovementType::Issued, 15, 'Dispatch A');
        $this->stockService->adjustStock($item, 40, 'Audit +5');

        $this->actingAs($this->user)
            ->get(route('admin.stock.history', $item))
            ->assertOk()
            ->assertSee('Initial Load')
            ->assertSee('Dispatch A')
            ->assertSee('Audit +5')
            ->assertSee('40.00');

        $this->actingAs($this->user)
            ->get(route('admin.stock.history', ['item' => $item->id, 'type' => 'issued', 'date_from' => now()->toDateString(), 'date_to' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Dispatch A')
            ->assertDontSee('Initial Load');
    }

    protected function computeSignedLedgerSum(int $itemId, ?int $godownId): float
    {
        $query = StockMovement::where('item_id', $itemId);
        if ($godownId !== null) {
            $query->where('godown_id', $godownId);
        }

        $sum = 0.0;
        foreach ($query->get() as $m) {
            $qty = (float) $m->quantity;
            $isIn = $m->type->isInbound($m->adjustment_direction);
            $sum += $isIn ? $qty : -$qty;
        }

        return round($sum, 4);
    }
}
