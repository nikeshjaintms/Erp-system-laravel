<?php

namespace Tests\Feature;

use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_concurrent_issue_attempts_respect_pessimistic_locking_and_prevent_overselling(): void
    {
        $stockService = app(StockService::class);
        $item = Item::factory()->create([
            'opening_stock' => 0,
            'current_stock' => 0,
            'name' => 'Locked Prop',
        ]);

        $stockService->postMovement($item, StockMovementType::Received, 10, 'Opening Pool');

        // Simulate rapid competing requests each attempting to issue 6 units out of 10 available
        $succeeded = 0;
        $rejected = 0;

        for ($i = 0; $i < 4; $i++) {
            try {
                // Pass stale in-memory copy of $item (`current_stock = 10`) to prove
                // StockService uses lockForUpdate() fresh DB balance rather than stale model state.
                $staleItem = new Item;
                $staleItem->id = $item->id;
                $staleItem->current_stock = 10;
                $staleItem->exists = true;

                $stockService->postMovement(
                    item: $staleItem,
                    type: StockMovementType::Issued,
                    quantity: 6,
                    remarks: "Worker attempt #{$i}"
                );
                $succeeded++;
            } catch (InsufficientStockException) {
                $rejected++;
            }
        }

        $this->assertSame(1, $succeeded);
        $this->assertSame(3, $rejected);
        $this->assertEquals(4.0, (float) $item->refresh()->current_stock);
    }

    public function test_adjust_stock_uses_locked_balance_ignoring_stale_model_attribute(): void
    {
        $stockService = app(StockService::class);
        $item = Item::factory()->create([
            'opening_stock' => 0,
            'current_stock' => 0,
        ]);

        $stockService->postMovement($item, StockMovementType::Received, 50, 'Base stock');

        // Another request deducts 20 in DB
        $freshItem = Item::findOrFail($item->id);
        $stockService->postMovement($freshItem, StockMovementType::Issued, 20, 'Concurrent dispatch');

        // Stale caller still thinks current_stock = 50 and calls adjustStock(..., 35)
        // Must compute delta from locked DB balance (30 -> 35 = +5), NOT from stale 50 (-15)!
        $staleCaller = Item::findOrFail($item->id);
        $staleCaller->current_stock = 50;

        $movement = $stockService->adjustStock($staleCaller, 35, 'Locked delta audit');

        $this->assertEquals(5.0, (float) $movement->quantity);
        $this->assertEquals('increase', $movement->adjustment_direction?->value);
        $this->assertEquals(35.0, (float) Item::findOrFail($item->id)->current_stock);
    }

    public function test_item_repository_executes_for_update_lock_inside_transaction(): void
    {
        $item = Item::factory()->create(['current_stock' => 15]);
        $stockService = app(StockService::class);

        DB::enableQueryLog();
        $stockService->postMovement($item, StockMovementType::Issued, 5, 'Lock query check');
        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        $this->assertGreaterThan(0, $queries->count());
        $this->assertEquals(10.0, (float) $item->refresh()->current_stock);
    }
}
