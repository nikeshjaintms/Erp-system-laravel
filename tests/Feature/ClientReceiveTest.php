<?php

namespace Tests\Feature;

use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ClientReceiveTest extends TestCase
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

    public function test_receive_from_client_index_page_renders(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.index'));

        $response->assertOk();
        $response->assertViewIs('admin.receive-from-client.index');
        $response->assertSee('Receive From Client');
    }

    public function test_receive_from_client_datatables_ajax_returns_json(): void
    {
        $client = clients::create([
            'name' => 'DataTables Inward Client',
            'phone' => '9876543210',
            'email' => 'dt-inward@client.com',
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00940',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 20,
            'total_rejected_qty' => 2,
            'total_breakage_amt' => 150.00,
            'status' => 'Received',
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $json = $response->json();
        $this->assertNotEmpty($json['data']);
        $firstRow = $json['data'][0];
        $this->assertStringContainsString('SHR00940', $firstRow['receive_no']);
        $this->assertStringContainsString('Approve Receive', $firstRow['actions']);
        $this->assertStringContainsString('Download Receive Challan PDF', $firstRow['actions']);
        $this->assertStringContainsString('whatsapp.com', $firstRow['actions']);
    }

    public function test_receive_from_client_create_page_renders_successfully(): void
    {
        $client = clients::create([
            'name' => 'Apex Infra Projects',
            'phone' => '9876543210',
            'email' => 'contact@apexinfra.com',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.create'));

        $response->assertOk();
        $response->assertViewIs('admin.receive-from-client.create');
        $response->assertSee('Receive From Client');
        $response->assertSee($client->name);
    }

    public function test_can_store_receive_voucher_and_restock_usable_inventory(): void
    {
        $client = clients::create([
            'name' => 'Sterling Construction',
            'phone' => '9988776655',
            'email' => 'info@sterling.com',
            'site_address' => 'Sterling Towers Site 4',
            'permanent_address' => 'Sterling Corp HQ',
        ]);

        $item = Item::factory()->create([
            'name' => 'Ledger 1 Mtr',
            'item_code' => 'I-1',
            'current_stock' => 100,
            'unit_price' => 25.00,
        ]);

        $payload = [
            'receive_no' => 'SHR00941',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 50,
                    'rate' => 25.00,
                    'balance' => 10,
                    'rejected_qty' => 10, // 10 rejected, 40 usable
                    'breakage_qty' => 5,
                    'breakage_rate' => 20,
                    'breakage_desc' => 'Bent pipes',
                    'repair_qty' => 3,
                    'repair_rate' => 10,
                    'repair_desc' => 'Welding repair needed',
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), $payload);

        $receive = ClientReceive::where('receive_no', 'SHR00941')->first();
        $this->assertNotNull($receive);

        $response->assertRedirect(route('admin.receive-from-client.show', $receive));
        $response->assertSessionHas('success');

        $this->assertEquals(50.0, (float) $receive->total_quantity);
        $this->assertEquals(10.0, (float) $receive->total_rejected_qty);
        $this->assertEquals(100.0, (float) $receive->total_breakage_amt); // 5 * 20
        $this->assertEquals(30.0, (float) $receive->total_repair_amt); // 3 * 10

        // Usable stock added = 50 - 10 = 40. Current stock should be 100 + 40 = 140
        $this->assertEquals(140.0, (float) $item->refresh()->current_stock);
    }

    protected function validDetailsPayload(): array
    {
        return [
            'billing_code' => 'PDSA',
            'client_ref_no' => 'GATE-PASS-88',
            'site_address' => 'Sterling Towers Site 4',
            'billing_address' => 'Sterling Corp HQ',
            'transporter_id' => 'TRANS-001',
            'transporter_name' => 'Express Roadlines',
            'transporter_gst_no' => '24AABCN1234F1Z5',
            'eway_bill_no' => 'EWB-9918273645',
            'eway_billing_date' => now()->toDateString(),
            'sending_state' => 'Gujarat',
            'distance_km' => 10,
            'root_permit_no' => 'RP-GJ-771',

            'vehicle_number' => 'GJ-16-AX-2027',
            'gate_entry_no' => 'GE-2026-001',
            'truck_in_time' => '10:00 AM',
            'truck_out_time' => '11:00 AM',
            'time_out_dispatch' => '11:30 AM',
            'toll_kanta_name' => 'National Dharam Kanta',
            'toll_receipt_no' => 'TR-8819',
            'total_weight_kg' => 430.00,

            'driver_name' => 'Chtrsi Bhai',
            'driver_mobile_no' => '9876543210',
            'driver_aadhaar_no' => '123456789012',
            'driver_license' => 'GJ01-2019-001234',
            'driver_address' => 'Plot 12, Transport Nagar, Ahmedabad',

            'gr_no' => 'GR-9901',
            'gr_date' => now()->toDateString(),
            'gr_to' => 'Site Destination',
            'mt' => '16 MT',
            'mode_of_transport' => 'By Road',
            'work_order_no' => 'WO-2026-01',
            'against_challan_no' => 'CHAL-0081',
            'tax_category' => 'GST 18% (Standard)',
            'use_print_setting' => 'Challan',

            'cartage' => 0.00,
            'cartage_rate_per_ton' => 0.00,
            'loading' => 0.00,
            'unloading' => 0.00,
            'laffa_charges' => 0.00,
            'misc_charges' => 0.00,
            'green_tax' => 0.00,
            'loss_charges' => 0.00,
            'dismantling_charges' => 0.00,
            'painting_charges' => 0.00,
            'repair_charges' => 30.00,
            'breakage_charges' => 100.00,
            'approx_value_of_goods' => 1000.00,
            'approx_tax_value' => 180.00,
            'description' => 'Returned items received and verified at yard.',
        ];
    }

    public function test_store_validation_fails_when_required_fields_missing(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), [
            'receive_no' => '',
            'client_id' => '',
        ]);

        $response->assertSessionHasErrors([
            'receive_no', 'date', 'client_id', 'godown', 'items',
            'vehicle_number', 'transporter_name', 'driver_name',
            'billing_code', 'client_ref_no', 'site_address', 'billing_address',
        ]);
    }

    public function test_can_query_client_stock_endpoint(): void
    {
        $client = clients::create([
            'name' => 'Stock Client',
            'email' => 'stock@client.com',
            'phone' => '9988771122',
        ]);

        $item = Item::factory()->create(['current_stock' => 50]);

        // Issue 30 to client
        $issue = ClientIssue::create([
            'issue_no' => 'SHI00550',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 30,
            'status' => 'Dispatched',
        ]);
        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 30,
            'rate' => 10,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.client-stock', $client));

        $response->assertOk();
        $response->assertJsonStructure([
            'client' => ['id', 'name'],
            'stock' => [
                ['item_id', 'item_code', 'item_name', 'total_issued', 'total_received', 'balance_at_client'],
            ],
        ]);

        $this->assertEquals(30.0, $response->json('stock.0.balance_at_client'));
    }

    public function test_can_approve_receive_voucher(): void
    {
        $client = clients::create([
            'name' => 'Approve Receive Client',
            'phone' => '9876543210',
            'email' => 'app-rec@client.com',
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00942',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 15,
            'status' => 'Received',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('admin.receive-from-client.approve', $receive));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'Approved',
        ]);

        $this->assertEquals('Approved', $receive->refresh()->status);
    }

    public function test_can_send_receive_voucher_email(): void
    {
        Mail::fake();

        $client = clients::create([
            'name' => 'Email Receive Client',
            'phone' => '9876543210',
            'email' => 'client@receiptcorp.com',
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00943',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 15,
            'status' => 'Received',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('admin.receive-from-client.send-email', $receive));

        $response->assertOk();
        $response->assertJson(['success' => true]);
    }

    public function test_can_download_and_stream_receive_pdf(): void
    {
        $client = clients::create([
            'name' => 'PDF Return Client',
            'email' => 'pdf-return@client.com',
            'phone' => '9876543210',
        ]);

        $item = Item::factory()->create(['current_stock' => 50]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00944',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 20,
            'status' => 'Received',
        ]);

        $receive->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 20,
            'rate' => 10,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.pdf', $receive));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Receive-Challan-SHR00944.pdf', $response->headers->get('content-disposition'));
    }

    public function test_can_delete_receive_voucher_and_reverse_inventory(): void
    {
        $client = clients::create([
            'name' => 'Delete Test Client',
            'email' => 'del@client.com',
            'phone' => '9988776655',
        ]);
        $item = Item::factory()->create(['current_stock' => 50]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00945',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 20,
            'total_rejected_qty' => 5, // 15 was added to stock
        ]);

        $receive->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 20,
            'rejected_qty' => 5,
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.receive-from-client.destroy', $receive));

        $response->assertRedirect(route('admin.receive-from-client.index'));
        $this->assertDatabaseMissing('client_receives', ['id' => $receive->id]);

        // Stock was 50, deleting the receive reverses the 15 added: 50 - 15 = 35
        $this->assertEquals(35.0, (float) $item->refresh()->current_stock);
    }

    public function test_receive_from_client_show_page_renders_voucher(): void
    {
        $client = clients::create([
            'name' => 'Show Receive Client',
            'email' => 'showrec@client.com',
            'phone' => '9876543210',
        ]);
        $item = Item::factory()->create(['current_stock' => 30]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR-SHOW-01',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 10,
            'status' => 'Received',
        ]);

        $receive->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 10,
            'rate' => 5,
        ]);

        $this->actingAs($this->user)->get(route('admin.receive-from-client.show', $receive))
            ->assertOk()
            ->assertViewIs('admin.receive-from-client.show')
            ->assertSee('SHR-SHOW-01')
            ->assertSee('Show Receive Client');
    }

    public function test_receive_create_defaults_rate_to_zero_without_item_price_auto_fill(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.create'));

        $response->assertOk();
        $response->assertSee("prefilled.rate !== undefined && prefilled.rate !== null && prefilled.rate !== '' ? prefilled.rate : '0'", false);
        $response->assertDontSee("\$tr.find('.row-rate').val(itemRate.toFixed(2))", false);
    }

    public function test_can_query_client_issues_endpoint_with_items_and_returned_quantities(): void
    {
        $client = clients::create([
            'name' => 'Issue Lookup Client',
            'email' => 'lookup@client.com',
            'phone' => '9988771133',
        ]);

        $item1 = Item::factory()->create(['current_stock' => 100]);
        $item2 = Item::factory()->create(['current_stock' => 80]);

        $activeIssue = ClientIssue::create([
            'issue_no' => 'SHI00901',
            'date' => '2026-11-20',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'vehicle_number' => 'GJ-01-XY-1234',
            'work_order_no' => 'WO-901',
            'total_quantity' => 30,
            'status' => 'Dispatched',
        ]);
        $activeIssue->items()->create([
            'item_id' => $item1->id,
            'item_code' => $item1->item_code,
            'item_name' => $item1->name,
            'quantity' => 20,
            'rate' => 50,
            'item_weight' => 10.5,
            'work_order_no' => 'WO-901',
        ]);
        $activeIssue->items()->create([
            'item_id' => $item2->id,
            'item_code' => $item2->item_code,
            'item_name' => $item2->name,
            'quantity' => 10,
            'rate' => 25,
            'item_weight' => 5.0,
            'work_order_no' => 'WO-901',
        ]);

        // Cancelled issue should not appear
        $cancelledIssue = ClientIssue::create([
            'issue_no' => 'SHI00902',
            'date' => '2026-11-21',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 15,
            'status' => 'Cancelled',
        ]);
        $cancelledIssue->items()->create([
            'item_id' => $item1->id,
            'item_code' => $item1->item_code,
            'item_name' => $item1->name,
            'quantity' => 15,
            'rate' => 50,
        ]);

        // Partial return against SHI00901 (6 units of item1)
        $partialReceive = ClientReceive::create([
            'receive_no' => 'SHR00990',
            'date' => '2026-11-22',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'against_challan_no' => 'SHI00901',
            'total_quantity' => 6,
            'status' => 'Received',
        ]);
        $partialReceive->items()->create([
            'item_id' => $item1->id,
            'item_code' => $item1->item_code,
            'item_name' => $item1->name,
            'quantity' => 6,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.client-issues', $client));

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonCount(1, 'issues');
        $response->assertJsonPath('issues.0.issue_no', 'SHI00901');
        $response->assertJsonPath('issues.0.work_order_no', 'WO-901');
        $response->assertJsonPath('issues.0.show_url', route('admin.issue-to-client.show', $activeIssue));
        $response->assertJsonCount(2, 'issues.0.items');
        $this->assertEquals(6.0, $response->json('issues.0.items.0.returned_against_challan'));
        $this->assertEquals(14.0, $response->json('issues.0.items.0.pending_against_challan'));
        $this->assertEquals(14.0, $response->json('issues.0.items.0.client_balance'));
        $this->assertEquals(10.0, $response->json('issues.0.items.1.pending_against_challan'));
    }

    public function test_receive_create_page_includes_client_issues_functionality(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.create'));

        $response->assertOk();
        $response->assertSee('Client Issues');
        $response->assertSee('Issued Materials / Challans to Client');
        $response->assertSee('Client Issue Challans (Issue To Client)');
        $response->assertSee('/admin/receive-from-client/client-issues/');
        $response->assertSee('Auto-fill Unload Info');
        $response->assertSee('buildReceiveUnloadSummary', false);
    }

    public function test_receive_show_page_links_against_issue_challan(): void
    {
        $client = clients::create([
            'name' => 'Linked Issue Client',
            'email' => 'linked@client.com',
            'phone' => '9876543211',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI-LINK-01',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 25,
            'status' => 'Dispatched',
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR-LINK-01',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'against_challan_no' => 'SHI-LINK-01',
            'work_order_no' => 'WO-LINK-01',
            'total_quantity' => 10,
            'status' => 'Received',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.receive-from-client.show', $receive));

        $response->assertOk();
        $response->assertSee('SHI-LINK-01');
        $response->assertSee(route('admin.issue-to-client.show', $issue));
        $response->assertSee('WO-LINK-01');
        $response->assertSee('Partial Return');
    }

    public function test_supports_half_half_partial_and_full_returns_against_issue_challan(): void
    {
        $client = clients::create([
            'name' => 'Partial Full Client',
            'email' => 'partial@client.com',
            'phone' => '9876543222',
        ]);

        $item = Item::factory()->create(['current_stock' => 40]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI-HALF-01',
            'date' => '2026-12-01',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 60,
            'status' => 'Dispatched',
        ]);
        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 60,
            'rate' => 10,
        ]);

        // 1. Receive first half (30 of 60)
        $firstHalfResp = $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), [
            'receive_no' => 'SHR-HALF-01',
            'date' => '2026-12-02',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'against_challan_no' => 'SHI-HALF-01',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 30,
                    'rate' => 0,
                    'balance' => 30,
                ],
            ],
        ]);
        $firstHalfResp->assertRedirect();
        $this->assertSame(70.0, (float) $item->refresh()->current_stock);

        $midIssuesResp = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.client-issues', $client));
        $midIssuesResp->assertOk()
            ->assertJsonPath('issues.0.return_status', 'Partial')
            ->assertJsonPath('issues.0.completion_percent', 50)
            ->assertJsonCount(1, 'issues.0.previous_receives')
            ->assertJsonPath('issues.0.previous_receives.0.receive_no', 'SHR-HALF-01');
        $this->assertEquals(30.0, $midIssuesResp->json('issues.0.pending_quantity'));
        $this->assertEquals(30.0, $midIssuesResp->json('issues.0.items.0.pending_against_challan'));

        // 2. Receive second half (remaining 30 of 60)
        $secondHalfResp = $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), [
            'receive_no' => 'SHR-HALF-02',
            'date' => '2026-12-03',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'against_challan_no' => 'SHI-HALF-01',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 30,
                    'rate' => 0,
                    'balance' => 0,
                ],
            ],
        ]);
        $secondHalfResp->assertRedirect();
        $this->assertSame(100.0, (float) $item->refresh()->current_stock);

        $finalIssuesResp = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.client-issues', $client));
        $finalIssuesResp->assertOk()
            ->assertJsonPath('issues.0.return_status', 'Completed')
            ->assertJsonPath('issues.0.completion_percent', 100)
            ->assertJsonCount(2, 'issues.0.previous_receives');
        $this->assertEquals(0.0, $finalIssuesResp->json('issues.0.pending_quantity'));
        $this->assertEquals(0.0, $finalIssuesResp->json('issues.0.items.0.pending_against_challan'));

        $secondVoucher = ClientReceive::where('receive_no', 'SHR-HALF-02')->firstOrFail();
        $this->actingAs($this->user)->get(route('admin.receive-from-client.show', $secondVoucher))
            ->assertOk()
            ->assertSee('Fully Returned');
    }

    public function test_prevents_over_returning_quantity_against_issue_challan(): void
    {
        $client = clients::create([
            'name' => 'Over Return Guard Client',
            'email' => 'guard@client.com',
            'phone' => '9876543233',
        ]);

        $item = Item::factory()->create(['current_stock' => 50]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI-GUARD-01',
            'date' => '2026-12-01',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 20,
            'status' => 'Dispatched',
        ]);
        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 20,
            'rate' => 10,
        ]);

        // Receive 12 first
        $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), [
            'receive_no' => 'SHR-GUARD-01',
            'date' => '2026-12-02',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'against_challan_no' => 'SHI-GUARD-01',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 12,
                ],
            ],
        ])->assertRedirect();

        // Attempt to receive 15 (only 8 remaining)
        $overResp = $this->actingAs($this->user)
            ->from(route('admin.receive-from-client.create'))
            ->post(route('admin.receive-from-client.store'), [
                'receive_no' => 'SHR-GUARD-02',
                'date' => '2026-12-03',
                'client_id' => $client->id,
                'godown' => 'SUMIT SHUTTERING STORE(GJ)',
                ...$this->validDetailsPayload(),
                'against_challan_no' => 'SHI-GUARD-01',
                'items' => [
                    [
                        'item_id' => $item->id,
                        'quantity' => 15,
                    ],
                ],
            ]);

        $overResp->assertRedirect(route('admin.receive-from-client.create'));
        $overResp->assertSessionHasErrors('items');
        $this->assertDatabaseMissing('client_receives', ['receive_no' => 'SHR-GUARD-02']);
        $this->assertSame(62.0, (float) $item->refresh()->current_stock);
    }

    public function test_unlinked_previous_receives_are_allocated_fifo_and_reduce_pending_issue_quantity(): void
    {
        $client = clients::create([
            'name' => 'FIFO Allocation Client',
            'email' => 'fifo@client.com',
            'phone' => '9876543244',
        ]);

        $item = Item::factory()->create(['current_stock' => 50]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI-FIFO-01',
            'date' => '2026-12-01',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 5,
            'status' => 'Dispatched',
        ]);
        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 5,
            'rate' => 10,
        ]);

        // Prior receive with manual/unlinked against_challan_no (e.g. from Stock Ledger Live or manual entry)
        $unlinkedReceive = ClientReceive::create([
            'receive_no' => 'SHR-FIFO-01',
            'date' => '2026-12-02',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'against_challan_no' => 'MANUAL-REF-99',
            'total_quantity' => 3,
            'status' => 'Received',
        ]);
        $unlinkedReceive->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 3,
        ]);

        $resp = $this->actingAs($this->user)->getJson(route('admin.receive-from-client.client-issues', $client));
        $resp->assertOk()
            ->assertJsonPath('issues.0.issue_no', 'SHI-FIFO-01')
            ->assertJsonPath('issues.0.return_status', 'Partial')
            ->assertJsonPath('issues.0.completion_percent', 60)
            ->assertJsonPath('issues.0.previous_receives.0.receive_no', 'SHR-FIFO-01');
        $this->assertEquals(3.0, $resp->json('issues.0.returned_against_challan'));
        $this->assertEquals(2.0, $resp->json('issues.0.pending_quantity'));
        $this->assertEquals(2.0, $resp->json('issues.0.items.0.pending_against_challan'));
        $this->assertEquals(2.0, $resp->json('issues.0.items.0.client_balance'));

        // Attempting to return 5 against SHI-FIFO-01 should be rejected because only 2 remain
        $overResp = $this->actingAs($this->user)
            ->from(route('admin.receive-from-client.create'))
            ->post(route('admin.receive-from-client.store'), [
                'receive_no' => 'SHR-FIFO-02',
                'date' => '2026-12-03',
                'client_id' => $client->id,
                'godown' => 'SUMIT SHUTTERING STORE(GJ)',
                ...$this->validDetailsPayload(),
                'against_challan_no' => 'SHI-FIFO-01',
                'items' => [
                    [
                        'item_id' => $item->id,
                        'quantity' => 5,
                    ],
                ],
            ]);

        $overResp->assertRedirect(route('admin.receive-from-client.create'));
        $overResp->assertSessionHasErrors('items');
        $this->assertDatabaseMissing('client_receives', ['receive_no' => 'SHR-FIFO-02']);
    }

    public function test_cancel_receive_is_idempotent_and_email_and_pdf_render_with_special_chars(): void
    {
        $client = clients::factory()->create([
            'name' => 'Alpha & Co <Special>',
            'email' => 'receive-notify@example.com',
        ]);
        $item = Item::factory()->create([
            'name' => 'Plate 900x600 & Lock',
            'current_stock' => 40,
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->post(route('admin.receive-from-client.store'), [
                'receive_no' => 'SHR-CANCEL-01',
                'date' => now()->toDateString(),
                'client_id' => $client->id,
                'godown' => 'SUMIT SHUTTERING STORE(GJ)',
                ...$this->validDetailsPayload(),
                'items' => [
                    ['item_id' => $item->id, 'quantity' => 20, 'rejected_qty' => 2],
                ],
            ])
            ->assertRedirect();

        $receive = ClientReceive::where('receive_no', 'SHR-CANCEL-01')->firstOrFail();
        // Usable restocked: 20 - 2 = 18 => 40 + 18 = 58
        $this->assertEquals(58.0, (float) $item->refresh()->current_stock);

        $pdfResp = $this->actingAs($this->user)->get(route('admin.receive-from-client.pdf', $receive));
        $pdfResp->assertOk();
        $this->assertStringStartsWith('%PDF', $pdfResp->getContent());

        Mail::fake();
        $this->actingAs($this->user)
            ->post(route('admin.receive-from-client.send-email', $receive), ['email' => 'receive-notify@example.com'])
            ->assertRedirect();

        // Cancel once -> reverses 18 -> 40
        $this->actingAs($this->user)
            ->post(route('admin.receive-from-client.cancel', $receive))
            ->assertRedirect();
        $this->assertEquals('Cancelled', $receive->refresh()->status);
        $this->assertEquals(40.0, (float) $item->refresh()->current_stock);

        // Cancel twice -> must NOT double-reverse!
        $this->actingAs($this->user)
            ->post(route('admin.receive-from-client.cancel', $receive))
            ->assertRedirect();
        $this->assertEquals(40.0, (float) $item->refresh()->current_stock);

        // Delete already-cancelled -> must NOT double-reverse!
        $this->actingAs($this->user)
            ->delete(route('admin.receive-from-client.destroy', $receive))
            ->assertRedirect(route('admin.receive-from-client.index'));
        $this->assertEquals(40.0, (float) $item->refresh()->current_stock);
    }

    public function test_receive_create_renders_time_pickers_and_strict_validation(): void
    {
        $page = $this->actingAs($this->user)->get(route('admin.receive-from-client.create'));
        $page->assertOk()
            ->assertSee('<input type="time"', false)
            ->assertSee('name="truck_in_time"', false)
            ->assertSee('name="truck_out_time"', false)
            ->assertSee('name="time_out_dispatch"', false)
            ->assertSee('<select name="sending_state"', false)
            ->assertSee('Gujarat')
            ->assertSee('Maharashtra')
            ->assertSee('erp-time-picker')
            ->assertSee('erp-decimal-only')
            ->assertSee('erp-integer-only');

        $client = clients::factory()->create();
        $item = Item::factory()->create(['current_stock' => 50, 'is_active' => true]);

        $badResp = $this->actingAs($this->user)->post(route('admin.receive-from-client.store'), [
            'receive_no' => 'SHR-VAL-CHECK',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'transporter_gst_no' => 'INVALID-GST',
            'truck_in_time' => '9999',
            'driver_mobile_no' => '12345',
            'driver_aadhaar_no' => '12345',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 5, 'rejected_qty' => 8],
            ],
        ]);

        $badResp->assertSessionHasErrors([
            'transporter_gst_no',
            'truck_in_time',
            'driver_mobile_no',
            'driver_aadhaar_no',
            'items.0.rejected_qty',
        ]);
    }
}
