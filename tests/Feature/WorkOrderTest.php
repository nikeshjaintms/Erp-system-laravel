<?php

namespace Tests\Feature;

use App\Models\clients;
use App\Models\Item;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class WorkOrderTest extends TestCase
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

    public function test_work_order_index_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.work-orders.index'));

        $response->assertOk();
        $response->assertViewIs('admin.work-orders.index');
        $response->assertSee('Work Orders');
        $response->assertSee('Work Order Register &amp; Tonnage Rates', false);
    }

    public function test_work_order_datatables_ajax_returns_json(): void
    {
        $client = clients::create([
            'name' => 'Apex Infra Corp',
            'phone' => '9898989898',
            'email' => 'apex@infra.com',
            'site_address' => 'Highway Project Site #4',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-0001',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
            'is_tonnage_rate_used' => true,
            'tonnage_rate' => 1250.00,
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'PLATE-900',
            'item_name' => 'Shuttering Steel Plate 900x600',
            'quantity' => 100,
            'hire_rate' => 15.00,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.work-orders.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
        $response->assertJsonFragment([
            'work_order_no' => 'WO-0001',
            'client_name' => 'Apex Infra Corp',
        ]);
    }

    public function test_work_order_create_page_renders_with_defaults(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.work-orders.create'));

        $response->assertOk();
        $response->assertViewIs('admin.work-orders.create');
        $response->assertSee('New Work Order');
        $response->assertSee('SUMIT SHUTTERING STORE(GJ)');
    }

    public function test_work_order_store_creates_record_and_items(): void
    {
        $client = clients::create([
            'name' => 'Builder One Ltd',
            'email' => 'builder@one.com',
            'phone' => '9876543210',
            'site_address' => 'Metro Station Line 3',
            'permanent_address' => 'Corporate Tower #12',
        ]);

        $item = Item::create([
            'item_code' => 'PROP-3M',
            'name' => 'Adjustable Telescopic Prop 3m',
            'unit' => 'PCS',
            'unit_price' => 12.00,
            'is_active' => true,
        ]);

        $payload = [
            'work_order_no' => 'WO-0042',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'client_so_no' => 'SO-CLIENT-889',
            'is_tonnage_rate_used' => 1,
            'tonnage_rate' => 1800.50,
            'has_validity' => 1,
            'validity_from_date' => now()->toDateString(),
            'validity_to_date' => now()->addDays(60)->toDateString(),
            'site_address' => 'Metro Station Line 3',
            'billing_address' => 'Corporate Tower #12',
            'description' => 'Rental agreement for heavy duty shuttering props.',
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'days' => 30,
                    'quantity' => 250,
                    'hire_rate' => 14.50,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.work-orders.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'work_order_no' => 'WO-0042',
            'client_id' => $client->id,
            'client_so_no' => 'SO-CLIENT-889',
            'is_tonnage_rate_used' => 1,
            'tonnage_rate' => 1800.50,
            'has_validity' => 1,
            'total' => 108750.00, // 250 * 30 * 14.50
            'gst_rate' => 18.00,
            'gst_amount' => 19575.00, // 108750 * 0.18
            'final_total' => 128325.00, // 108750 + 19575
        ]);

        $this->assertDatabaseHas('work_order_items', [
            'item_code' => 'PROP-3M',
            'days' => 30,
            'quantity' => 250,
            'hire_rate' => 14.50,
            'amount' => 108750.00,
        ]);
    }

    public function test_work_order_calculates_total_after_18_percent_gst_and_final_total(): void
    {
        $client = clients::create([
            'name' => 'Calculations Corp',
            'email' => 'calc@corp.com',
            'phone' => '9988776655',
        ]);

        $item1 = Item::create([
            'item_code' => 'PROP-1',
            'name' => 'Prop 1',
            'unit' => 'NOS',
            'unit_price' => 5.00,
            'is_active' => true,
        ]);

        $item2 = Item::create([
            'item_code' => 'PROP-2',
            'name' => 'Prop 2',
            'unit' => 'NOS',
            'unit_price' => 2.00,
            'is_active' => true,
        ]);

        $payload = [
            'work_order_no' => 'WO-CALC-1',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'items' => [
                [
                    'item_id' => $item1->id,
                    'item_code' => $item1->item_code,
                    'item_name' => $item1->name,
                    'days' => 30,
                    'quantity' => 10,
                    'hire_rate' => 5.00, // 10 * 30 * 5 = 1500
                ],
                [
                    'item_id' => $item2->id,
                    'item_code' => $item2->item_code,
                    'item_name' => $item2->name,
                    'days' => 10,
                    'quantity' => 20,
                    'hire_rate' => 2.00, // 20 * 10 * 2 = 400
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.work-orders.store'), $payload);

        $response->assertRedirect();
        // Total = 1900.00, 18% GST = 342.00, Final Total = 2242.00
        $this->assertDatabaseHas('work_orders', [
            'work_order_no' => 'WO-CALC-1',
            'total' => 1900.00,
            'gst_rate' => 18.00,
            'gst_amount' => 342.00,
            'final_total' => 2242.00,
        ]);
    }

    public function test_work_order_store_validates_required_fields(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.work-orders.store'), [
            'work_order_no' => '',
            'date' => '',
            'client_id' => '',
            'items' => [],
        ]);

        $response->assertSessionHasErrors(['work_order_no', 'date', 'client_id', 'items']);
    }

    public function test_work_order_show_displays_voucher(): void
    {
        $client = clients::create([
            'name' => 'Metro Rail Developers',
            'email' => 'metro@rail.com',
            'phone' => '9112233445',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-0099',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
            'created_by' => $this->user->id,
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'BEAM-2.5M',
            'item_name' => 'H-Beam Wooden 2.5m',
            'quantity' => 80,
            'hire_rate' => 25.00,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.work-orders.show', $wo));

        $response->assertOk();
        $response->assertViewIs('admin.work-orders.show');
        $response->assertSee('WO-0099');
        $response->assertSee('Metro Rail Developers');
        $response->assertSee('H-Beam Wooden 2.5m');
        $response->assertSee('Days');
        $response->assertSee('18% GST');
        $response->assertSee('Final Total');
    }

    public function test_work_order_edit_renders_with_prefilled_data(): void
    {
        $client = clients::create([
            'name' => 'Skyline Builders',
            'email' => 'skyline@builders.com',
            'phone' => '9000000000',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-0100',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'SPAN-3M',
            'item_name' => 'Acrow Span 3.0m',
            'quantity' => 50,
            'hire_rate' => 18.00,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.work-orders.edit', $wo));

        $response->assertOk();
        $response->assertViewIs('admin.work-orders.edit');
        $response->assertSee('WO-0100');
        $response->assertSee('Skyline Builders');
    }

    public function test_work_order_update_modifies_record_and_items(): void
    {
        $client = clients::create([
            'name' => 'Client A',
            'email' => 'clienta@test.com',
            'phone' => '9111111111',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-0101',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'OLD-ITEM',
            'item_name' => 'Old Item Name',
            'quantity' => 10,
            'hire_rate' => 10,
        ]);

        $updatePayload = [
            'work_order_no' => 'WO-0101',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'client_so_no' => 'SO-NEW-99',
            'is_tonnage_rate_used' => 1,
            'tonnage_rate' => 1400.00,
            'items' => [
                [
                    'item_code' => 'NEW-ITEM',
                    'item_name' => 'New Item Name',
                    'quantity' => 75,
                    'hire_rate' => 22.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->put(route('admin.work-orders.update', $wo), $updatePayload);

        $response->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'id' => $wo->id,
            'client_so_no' => 'SO-NEW-99',
            'tonnage_rate' => 1400.00,
        ]);

        $this->assertDatabaseHas('work_order_items', [
            'work_order_id' => $wo->id,
            'item_code' => 'NEW-ITEM',
            'quantity' => 75,
        ]);

        $this->assertDatabaseMissing('work_order_items', [
            'item_code' => 'OLD-ITEM',
        ]);
    }

    public function test_work_order_destroy_marks_as_cancelled(): void
    {
        $client = clients::create([
            'name' => 'Client Void',
            'email' => 'clientvoid@test.com',
            'phone' => '9222222222',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-CANCEL-1',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.work-orders.destroy', $wo));

        $response->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'id' => $wo->id,
            'status' => 'Cancelled',
        ]);
    }

    public function test_work_order_activate_restores_active_status(): void
    {
        $client = clients::create([
            'name' => 'Client Restore',
            'email' => 'clientrestore@test.com',
            'phone' => '9333333333',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-RESTORE-1',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Cancelled',
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.work-orders.activate', $wo));

        $response->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'id' => $wo->id,
            'status' => 'Active',
        ]);
    }

    public function test_work_order_pdf_generates_successfully(): void
    {
        $client = clients::create([
            'name' => 'PDF Client Enterprises',
            'email' => 'pdfclient@enterprises.com',
            'phone' => '9444444444',
            'site_address' => 'Sector 62, Noida Industrial Hub',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-PDF-001',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'TUBE-6M',
            'item_name' => 'Scaffolding MS Pipe Tube 6.0m',
            'quantity' => 120,
            'hire_rate' => 8.50,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.work-orders.pdf', $wo));

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_work_orders_by_client_endpoint_returns_json_and_latest_work_order(): void
    {
        $client = clients::create([
            'name' => 'By Client Test Corp',
            'email' => 'byclient@test.com',
            'phone' => '9555555555',
        ]);

        $wo1 = WorkOrder::create([
            'work_order_no' => 'WO-CLIENT-001',
            'date' => now()->subDays(5)->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Completed',
            'total' => 5000,
            'final_total' => 5900,
        ]);

        $wo2 = WorkOrder::create([
            'work_order_no' => 'WO-CLIENT-002',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
            'total' => 8000,
            'final_total' => 9440,
        ]);

        // Default returns only pending (Active) work orders
        $response = $this->actingAs($this->user)->getJson(route('admin.clients.work-orders', $client));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'client_id' => $client->id,
            'latest_work_order_no' => 'WO-CLIENT-002',
        ]);
        $response->assertJsonCount(1, 'work_orders');

        // With status=all returns all work orders
        $responseAll = $this->actingAs($this->user)->getJson(route('admin.clients.work-orders', [$client, 'status' => 'all']));
        $responseAll->assertOk();
        $responseAll->assertJsonCount(2, 'work_orders');
    }

    public function test_work_order_store_supports_custom_and_zero_gst_rate(): void
    {
        $client = clients::create([
            'name' => 'Custom GST Client',
            'email' => 'customgst@test.com',
            'phone' => '9666666666',
        ]);

        $item = Item::create([
            'item_code' => 'GST-ITEM-1',
            'name' => 'GST Test Item',
            'unit' => 'NOS',
            'unit_price' => 100.00,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.work-orders.store'), [
            'work_order_no' => 'WO-GST-12',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'gst_rate' => 12,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'days' => 2,
                    'quantity' => 5,
                    'hire_rate' => 100.00, // 5 * 2 * 100 = 1000
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'work_order_no' => 'WO-GST-12',
            'total' => 1000.00,
            'gst_rate' => 12.00,
            'gst_amount' => 120.00,
            'final_total' => 1120.00,
        ]);

        $wo = WorkOrder::where('work_order_no', 'WO-GST-12')->firstOrFail();
        $showResponse = $this->actingAs($this->user)->get(route('admin.work-orders.show', $wo));
        $showResponse->assertOk();
        $showResponse->assertSee('12% GST');
        $showResponse->assertDontSee('18% GST');

        // Zero GST case
        $zeroResponse = $this->actingAs($this->user)->post(route('admin.work-orders.store'), [
            'work_order_no' => 'WO-GST-0',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'gst_rate' => 0,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'days' => 1,
                    'quantity' => 10,
                    'hire_rate' => 100.00,
                ],
            ],
        ]);

        $zeroResponse->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'work_order_no' => 'WO-GST-0',
            'total' => 1000.00,
            'gst_rate' => 0.00,
            'gst_amount' => 0.00,
            'final_total' => 1000.00,
        ]);

        $zeroWo = WorkOrder::where('work_order_no', 'WO-GST-0')->firstOrFail();
        $this->assertSame(0.0, $zeroWo->gst_amount_calculated);
        $this->assertSame('0', $zeroWo->gst_rate_label);
    }

    public function test_work_order_edit_and_update_support_editable_gst_rate(): void
    {
        $client = clients::create([
            'name' => 'Editable GST Client',
            'email' => 'editgst@test.com',
            'phone' => '9777777777',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-EDIT-GST',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
            'total' => 2000.00,
            'gst_rate' => 18.00,
            'gst_amount' => 360.00,
            'final_total' => 2360.00,
        ]);

        WorkOrderItem::create([
            'work_order_id' => $wo->id,
            'item_code' => 'EDIT-ITEM',
            'item_name' => 'Editable Item',
            'days' => 1,
            'quantity' => 20,
            'hire_rate' => 100.00,
            'amount' => 2000.00,
        ]);

        $editResponse = $this->actingAs($this->user)->get(route('admin.work-orders.edit', $wo));
        $editResponse->assertOk();
        $editResponse->assertSee('name="gst_rate"', false);
        $editResponse->assertSee('value="18"', false);

        $updateResponse = $this->actingAs($this->user)->put(route('admin.work-orders.update', $wo), [
            'work_order_no' => 'WO-EDIT-GST',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'gst_rate' => 5.5,
            'items' => [
                [
                    'item_code' => 'EDIT-ITEM',
                    'item_name' => 'Editable Item',
                    'days' => 1,
                    'quantity' => 20,
                    'hire_rate' => 100.00,
                ],
            ],
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'id' => $wo->id,
            'total' => 2000.00,
            'gst_rate' => 5.50,
            'gst_amount' => 110.00,
            'final_total' => 2110.00,
        ]);
    }

    public function test_work_order_validates_gst_rate_range(): void
    {
        $client = clients::create([
            'name' => 'Validation GST Client',
            'email' => 'valgst@test.com',
            'phone' => '9888888888',
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.work-orders.store'), [
            'work_order_no' => 'WO-GST-INVALID',
            'date' => now()->toDateString(),
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'gst_rate' => 150,
            'items' => [
                [
                    'item_code' => 'VAL-ITEM',
                    'item_name' => 'Validation Item',
                    'days' => 1,
                    'quantity' => 1,
                    'hire_rate' => 100.00,
                ],
            ],
        ]);

        $response->assertSessionHasErrors(['gst_rate']);
    }

    public function test_work_order_create_and_edit_default_hire_rate_to_zero_without_auto_fill(): void
    {
        $createResponse = $this->actingAs($this->user)->get(route('admin.work-orders.create'));
        $createResponse->assertOk();
        $createResponse->assertSee("item.hire_rate !== undefined && item.hire_rate !== null && item.hire_rate !== '' ? item.hire_rate : '0'", false);
        $createResponse->assertDontSee('parseFloat(price).toFixed(2)', false);
        $createResponse->assertDontSee('parseFloat(match.unit_price).toFixed(2)', false);

        $client = clients::create([
            'name' => 'Manual Rate Client',
            'email' => 'manualrate@test.com',
            'phone' => '9898989898',
        ]);

        $wo = WorkOrder::create([
            'work_order_no' => 'WO-RATE-0',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'status' => 'Active',
        ]);

        $editResponse = $this->actingAs($this->user)->get(route('admin.work-orders.edit', $wo));
        $editResponse->assertOk();
        $editResponse->assertSee("item.hire_rate !== undefined && item.hire_rate !== null && item.hire_rate !== '' ? item.hire_rate : '0'", false);
        $editResponse->assertDontSee('parseFloat(price).toFixed(2)', false);
    }
}
