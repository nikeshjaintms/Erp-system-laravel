<?php

namespace Tests\Feature;

use App\Enums\StockMovementType;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\QrCodeGenerator;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');
    }

    public function test_items_index_page_can_be_rendered(): void
    {
        Item::factory()->count(3)->create();

        $response = $this->actingAs($this->user)->get(route('admin.items.index'));

        $response->assertOk();
        $response->assertViewIs('admin.items.index');
        $response->assertSee('Item Master');
    }

    public function test_items_datatables_ajax_returns_json_with_pagination_and_search(): void
    {
        Item::factory()->create(['item_code' => 'SKU-AJAX-01', 'name' => 'Steel Cable 10mm']);
        Item::factory()->create(['item_code' => 'SKU-AJAX-02', 'name' => 'Copper Wire 5mm']);

        $response = $this->actingAs($this->user)->getJson(route('admin.items.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $searchResponse = $this->actingAs($this->user)->getJson(route('admin.items.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Steel Cable'],
        ]), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $searchResponse->assertOk();
        $json = $searchResponse->json();
        $this->assertEquals(1, $json['recordsFiltered']);
        $this->assertStringContainsString('Steel Cable 10mm', $json['data'][0]['name']);
    }

    public function test_creating_an_item_with_only_three_fields(): void
    {
        $payload = [
            'item_code' => 'ITM-ONLY-3',
            'name' => 'Steel Flange 50mm',
            'is_active' => 1,
        ];

        $response = $this->actingAs($this->user)->post(route('admin.items.store'), $payload);

        $response->assertRedirect(route('admin.items.index'));
        $response->assertSessionHas('success');

        $item = Item::where('item_code', 'ITM-ONLY-3')->firstOrFail();
        $this->assertEquals('Steel Flange 50mm', $item->name);
        $this->assertTrue((bool) $item->is_active);
        $this->assertEquals('PCS', $item->unit);
        $this->assertEquals(0.0, (float) $item->current_stock);
    }

    public function test_creating_an_item_posts_an_opening_stock_movement_with_correct_balance(): void
    {
        $payload = [
            'item_code' => 'ITM-TEST-001',
            'name' => 'Industrial Hydraulic Filter',
            'description' => 'High quality test filter',
            'unit' => 'PCS',
            'category' => 'Hydraulics',
            'opening_stock' => 50,
            'opening_stock_date' => now()->toDateString(),
            'reorder_level' => 10,
            'cost_price' => 100.00,
            'unit_price' => 150.00,
            'is_active' => 1,
        ];

        $response = $this->actingAs($this->user)->post(route('admin.items.store'), $payload);

        $response->assertRedirect(route('admin.items.index'));
        $response->assertSessionHas('success');

        $item = Item::where('item_code', 'ITM-TEST-001')->firstOrFail();
        $this->assertEquals(50.0, (float) $item->current_stock);
        $this->assertEquals('PCS', $item->unit);

        // Verify opening stock movement was posted
        $movement = StockMovement::where('item_id', $item->id)->first();
        $this->assertNotNull($movement);
        $this->assertEquals('received', $movement->type->value);
        $this->assertEquals(50.0, (float) $movement->quantity);
        $this->assertEquals(50.0, (float) $movement->balance_after);
        $this->assertEquals('Opening Stock', $movement->remarks);
    }

    public function test_duplicate_item_code_fails_validation(): void
    {
        Item::factory()->create(['item_code' => 'ITM-DUPLICATE']);

        $payload = [
            'item_code' => 'ITM-DUPLICATE',
            'name' => 'Another Item',
            'is_active' => 1,
        ];

        $response = $this->actingAs($this->user)->post(route('admin.items.store'), $payload);

        $response->assertSessionHasErrors([
            'item_code' => 'This Item Code / SKU is already registered in Item Master.',
        ]);
    }

    public function test_missing_required_fields_fails_validation_with_proper_messages(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.items.store'), []);

        $response->assertSessionHasErrors([
            'item_code' => 'The Item Code / SKU field is required.',
            'name' => 'The Item Name field is required.',
        ]);
    }

    public function test_updating_an_item_details(): void
    {
        $item = Item::factory()->create([
            'item_code' => 'ITM-EDIT-01',
            'name' => 'Original Name',
            'unit' => 'PCS',
        ]);

        $payload = [
            'item_code' => 'ITM-EDIT-01',
            'name' => 'Updated Name',
            'is_active' => 1,
        ];

        $response = $this->actingAs($this->user)->put(route('admin.items.update', $item), $payload);

        $response->assertRedirect(route('admin.items.index'));
        $item->refresh();
        $this->assertEquals('Updated Name', $item->name);
        $this->assertEquals('PCS', $item->unit);
    }

    public function test_deleting_an_item(): void
    {
        $item = Item::factory()->create(['item_code' => 'ITM-DEL-01']);

        $response = $this->actingAs($this->user)->delete(route('admin.items.destroy', $item));

        $response->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_toggling_item_status(): void
    {
        $item = Item::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->user)->patch(route('admin.items.toggle-status', $item));

        $response->assertRedirect(route('admin.items.index'));
        $item->refresh();
        $this->assertFalse($item->is_active);
    }

    public function test_user_without_permission_cannot_access_items(): void
    {
        $unauthorizedUser = User::factory()->create();

        $response = $this->actingAs($unauthorizedUser)->get(route('admin.items.index'));
        $response->assertForbidden();
    }

    public function test_item_create_show_and_edit_pages_render_successfully(): void
    {
        $item = Item::factory()->create([
            'item_code' => 'ITM-VIEW-01',
            'name' => 'Viewable Shuttering Item',
        ]);

        $this->actingAs($this->user)->get(route('admin.items.create'))
            ->assertOk()
            ->assertViewIs('admin.items.create');

        $this->actingAs($this->user)->get(route('admin.items.show', $item))
            ->assertRedirect(route('admin.stock.history', $item));

        $this->actingAs($this->user)->get(route('admin.items.edit', $item))
            ->assertOk()
            ->assertViewIs('admin.items.edit')
            ->assertSee('Viewable Shuttering Item');
    }

    public function test_item_with_stock_movements_cannot_be_deleted_and_qr_generator_works(): void
    {
        $item = Item::factory()->create([
            'item_code' => 'ITM-LOCK-01',
            'name' => 'Protected Item',
            'opening_stock' => 0,
            'current_stock' => 0,
        ]);

        app(StockService::class)->postMovement(
            item: $item,
            type: StockMovementType::Received,
            quantity: 10,
            remarks: 'Movement guard check'
        );

        $this->actingAs($this->user)
            ->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('items', ['id' => $item->id]);

        $qrDataUri = (new QrCodeGenerator)->toDataUri('ITM-LOCK-01|Protected Item', 3, 2);
        $this->assertStringStartsWith('data:image/png;base64,', $qrDataUri);
    }
}
