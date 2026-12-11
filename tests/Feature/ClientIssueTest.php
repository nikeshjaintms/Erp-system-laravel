<?php

namespace Tests\Feature;

use App\Models\ClientIssue;
use App\Models\clients;
use App\Models\Item;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ClientIssueTest extends TestCase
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

    public function test_client_issue_index_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.index'));

        $response->assertOk();
        $response->assertViewIs('admin.issue-to-client.index');
        $response->assertSee('Issue To Client');
    }

    public function test_client_issue_datatables_ajax_returns_json(): void
    {
        $client = clients::create([
            'name' => 'DataTables Client',
            'phone' => '9876543210',
            'email' => 'dt@client.com',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00720',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 10,
            'status' => 'Dispatched',
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.issue-to-client.index'), [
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
        $this->assertStringContainsString('Download PDF Challan', $firstRow['actions']);
        $this->assertStringContainsString(route('admin.issue-to-client.pdf', $issue), $firstRow['actions']);
        $this->assertStringContainsString('Approve Challan', $firstRow['actions']);
        $this->assertStringContainsString('whatsapp.com', $firstRow['actions']);
        $this->assertStringContainsString('Send Email', $firstRow['actions']);
    }

    public function test_client_issue_create_page_renders_successfully(): void
    {
        $client = clients::create([
            'name' => 'Apex Infra Projects',
            'phone' => '9876543210',
            'email' => 'contact@apexinfra.com',
            'gst_number' => '24ABCDE1234F1Z5',
            'site_address' => 'GIFT City Tower B, Gandhinagar',
            'permanent_address' => 'Corporate Park, Ahmedabad',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.create'));

        $response->assertOk();
        $response->assertViewIs('admin.issue-to-client.create');
        $response->assertSee('SUMIT SHUTTERING STORE(GJ)');
        $response->assertSee($client->name);
    }

    protected function validDetailsPayload(): array
    {
        return [
            'billing_code' => 'BILL-001',
            'client_ref_no' => 'REF-001',
            'site_address' => 'GIFT City Tower B, Gandhinagar',
            'billing_address' => 'Corporate Park, Ahmedabad',
            'transporter_id' => 'TRANS-001',
            'transporter_name' => 'National Freight Logistics',
            'transporter_gst_no' => '24AABCN1234F1Z5',
            'eway_bill_no' => 'EWB-9918273645',
            'eway_billing_date' => now()->toDateString(),
            'sending_state' => 'Gujarat',
            'distance_km' => 10,
            'root_permit_no' => 'RP-GJ-771',

            'vehicle_number' => 'GJ-01-AB-1234',
            'gate_entry_no' => 'GE-2026-001',
            'truck_in_time' => '10:00 AM',
            'truck_out_time' => '11:00 AM',
            'time_out_dispatch' => '11:00 AM',
            'toll_kanta_name' => 'National Dharam Kanta',
            'toll_receipt_no' => 'TR-8819',
            'total_weight_kg' => 430.00,

            'driver_name' => 'Ramesh Patel',
            'driver_mobile_no' => '9876543210',
            'driver_aadhaar_no' => '123456789012',
            'driver_license' => 'GJ01-2019-001234',
            'driver_address' => 'Plot 12, Transport Nagar, Ahmedabad',

            'gr_no' => 'GR-9901',
            'gr_date' => now()->toDateString(),
            'gr_to' => 'Site Destination',
            'mt' => '16 MT',
            'valid_upto' => now()->addDays(30)->toDateString(),
            'mode_of_transport' => 'By Road',
            'work_order_no' => 'WO-2026-01',
            'use_print_setting' => 'Challan',

            'cartage' => 0.00,
            'cartage_rate_per_ton' => 0.00,
            'loading' => 0.00,
            'unloading' => 0.00,
            'laffa_charges' => 0.00,
            'misc_charges' => 0.00,
            'green_tax' => 0.00,
            'painting_charges' => 0.00,
            'dismantling_charges' => 0.00,
            'approx_value_of_goods' => 0.00,
            'approx_tax_value' => 0.00,
            'description' => 'Materials dispatched in good condition via road transport.',

            // Tax calculations
            'approx_taxable_amt' => 16500.00,
            'cgst_rate' => 9.0,
            'cgst_amount' => 1485.00,
            'sgst_rate' => 9.0,
            'sgst_amount' => 1485.00,
            'igst_rate' => 0.0,
            'igst_amount' => 0.00,
            'net_amount' => 19470.00,
            'tax_category' => 'GST 18% (Standard)',
        ];
    }

    public function test_can_store_client_issue_and_deduct_inventory_stock(): void
    {
        $client = clients::create([
            'name' => 'Shree Construction Ltd',
            'phone' => '9123456789',
            'email' => 'info@shreeconst.com',
            'site_address' => 'Metro Line 3, Station 4 Site',
            'permanent_address' => 'Ring Road, Surat',
        ]);

        $item1 = Item::factory()->create([
            'item_code' => 'SHT-PLATE-01',
            'name' => 'Shuttering Plate 900x600',
            'current_stock' => 100,
            'unit_price' => 450,
        ]);

        $item2 = Item::factory()->create([
            'item_code' => 'PROP-ADJ-02',
            'name' => 'Adjustable Steel Prop 3m',
            'current_stock' => 50,
            'unit_price' => 750,
        ]);

        $payload = [
            'issue_no' => 'SHI00890',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'site_address' => 'Metro Line 3, Station 4 Site',
            'billing_address' => 'Ring Road, Surat',
            ...$this->validDetailsPayload(),
            'items' => [
                [
                    'item_id' => $item1->id,
                    'quantity' => 20,
                    'rate' => 450,
                    'item_weight' => 12.5,
                    'total_weight' => 250,
                    'work_order_no' => 'WO-771',
                ],
                [
                    'item_id' => $item2->id,
                    'quantity' => 10,
                    'rate' => 750,
                    'item_weight' => 18.0,
                    'total_weight' => 180,
                    'work_order_no' => 'WO-772',
                ],
            ],
            'approx_taxable_amt' => 16500,
            'cgst_rate' => 9,
            'cgst_amount' => 1485,
            'sgst_rate' => 9,
            'sgst_amount' => 1485,
            'net_amount' => 19470,
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $issue = ClientIssue::where('issue_no', 'SHI00890')->first();
        $this->assertNotNull($issue);

        $response->assertRedirect(route('admin.issue-to-client.show', $issue));
        $response->assertSessionHas('success');

        // Check stock was deducted
        $this->assertEquals(80.0, (float) $item1->refresh()->current_stock);
        $this->assertEquals(40.0, (float) $item2->refresh()->current_stock);

        // Check line items saved
        $this->assertCount(2, $issue->items);
        $this->assertEquals(30.0, (float) $issue->total_quantity);
    }

    public function test_client_issue_validation_fails_when_required_fields_missing(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), [
            'issue_no' => '',
            'client_id' => '',
        ]);

        $response->assertSessionHasErrors(['issue_no', 'date', 'client_id', 'godown', 'items', 'vehicle_number', 'transporter_name', 'billing_code', 'client_ref_no', 'site_address', 'billing_address', 'transporter_id']);
    }

    public function test_can_delete_client_issue_and_restock_inventory(): void
    {
        $client = clients::create([
            'name' => 'Demo Client',
            'email' => 'demo@client.com',
            'phone' => '9988776655',
        ]);
        $item = Item::factory()->create(['current_stock' => 50]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00999',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 15,
        ]);

        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 15,
            'rate' => 100,
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.issue-to-client.destroy', $issue));

        $response->assertRedirect(route('admin.issue-to-client.index'));
        $this->assertDatabaseMissing('client_issues', ['id' => $issue->id]);

        // Restocked
        $this->assertEquals(65.0, (float) $item->refresh()->current_stock);
    }

    public function test_can_save_with_mandatory_dispatch_details_and_items_while_filtering_empty_rows(): void
    {
        $client = clients::create([
            'name' => 'Quick Save Client',
            'email' => 'quicksave@client.com',
            'phone' => '9991112223',
        ]);

        $item = Item::factory()->create([
            'current_stock' => 200,
            'unit_price' => 150,
        ]);

        // Payload has top details + all mandatory details + items table with row 1 filled and rows 2, 3 left empty
        $payload = [
            'issue_no' => 'SHI00998',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'items' => [
                1 => [
                    'item_id' => $item->id,
                    'quantity' => 10,
                    'rate' => 150,
                    'work_order_no' => 'WO-TOP-01',
                ],
                2 => [
                    'item_id' => '',
                    'quantity' => 0,
                    'rate' => 0,
                ],
                3 => [
                    'item_id' => null,
                    'quantity' => '',
                ],
            ],
            // Notice: tax tab fields are completely omitted/optional!
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('client_issues', [
            'issue_no' => 'SHI00998',
            'client_id' => $client->id,
            'total_quantity' => 10,
        ]);
        $this->assertDatabaseHas('client_issue_items', [
            'item_id' => $item->id,
            'quantity' => 10,
            'work_order_no' => 'WO-TOP-01',
        ]);
    }

    public function test_fails_when_quantity_exceeds_stock_and_retains_input(): void
    {
        $client = clients::create([
            'name' => 'Exceed Stock Client',
            'email' => 'exceed@client.com',
            'phone' => '9998887776',
        ]);

        $item = Item::factory()->create([
            'name' => 'Industrial Component Type-10',
            'current_stock' => 160,
            'unit_price' => 250,
        ]);

        $payload = [
            'issue_no' => 'SHI00997',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'items' => [
                1 => [
                    'item_id' => $item->id,
                    'quantity' => 219, // Exceeds available stock of 160
                    'rate' => 250,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)
            ->from(route('admin.issue-to-client.create'))
            ->post(route('admin.issue-to-client.store'), $payload);

        $response->assertRedirect(route('admin.issue-to-client.create'));
        $response->assertSessionHasErrors('general');
        $oldItems = session('_old_input.items');
        $firstItem = is_array($oldItems) ? (reset($oldItems)) : null;
        $this->assertEquals(219, (float) ($firstItem['quantity'] ?? 0));
    }

    public function test_fails_when_vehicle_number_or_transporter_name_is_missing(): void
    {
        $client = clients::create([
            'name' => 'Transport Check Client',
            'email' => 'transport@client.com',
            'phone' => '9997776665',
        ]);

        $item = Item::factory()->create([
            'current_stock' => 50,
        ]);

        $payload = [
            'issue_no' => 'SHI00996',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'vehicle_number' => '', // missing
            'transporter_name' => '', // missing
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 5,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $response->assertSessionHasErrors(['vehicle_number', 'transporter_name']);
    }

    public function test_fails_when_tax_calculation_fields_are_missing(): void
    {
        $client = clients::create([
            'name' => 'Tax Check Client',
            'email' => 'taxcheck@client.com',
            'phone' => '9996665554',
        ]);

        $item = Item::factory()->create([
            'current_stock' => 50,
        ]);

        $payload = [
            'issue_no' => 'SHI00995',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'approx_taxable_amt' => '', // missing
            'net_amount' => '', // missing
            'tax_category' => '', // missing
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 5,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $response->assertSessionHasErrors(['approx_taxable_amt', 'net_amount']);
    }

    public function test_can_download_issue_challan_pdf(): void
    {
        $client = clients::create([
            'name' => 'SHREE SAI SHRADDHA ASSOCIATES',
            'email' => 'shreesai@client.com',
            'phone' => '9899272586',
            'gst_number' => '24ABKFS3673C1Z7',
            'site_address' => 'Plot 14, GIDC Industrial Estate, Ankleshwar',
            'permanent_address' => 'Corporate Office, Bharuch',
        ]);

        $item = Item::factory()->create([
            'name' => 'CUPLOCK STANDARD 3.0 MTR',
            'item_code' => 'CS-30',
            'current_stock' => 100,
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00724',
            'date' => '2024-03-06',
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'site_address' => 'Plot 14, GIDC Industrial Estate, Ankleshwar',
            'billing_address' => 'Corporate Office, Bharuch',
            'vehicle_number' => 'GJ16AX2027',
            'transporter_name' => 'SELF PARTY',
            'driver_name' => 'CHTRSI BHAI',
            'driver_mobile_no' => '9724260359',
            'mode_of_transport' => 'By Road',
            'total_quantity' => 50,
            'total_weight_actual' => 560.00,
            'status' => 'Dispatched',
        ]);

        $issue->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'quantity' => 50,
            'rate' => 12.00,
            'total_weight' => 560.00,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.pdf', $issue));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Issue-Challan-SHI00724.pdf', $response->headers->get('content-disposition'));
    }

    public function test_can_stream_issue_challan_pdf(): void
    {
        $client = clients::create([
            'name' => 'Stream Test Client',
            'email' => 'stream@client.com',
            'phone' => '9876543210',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00725',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 10,
            'status' => 'Dispatched',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.pdf', [
            'issue_to_client' => $issue,
            'stream' => 1,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('inline', $response->headers->get('content-disposition'));
    }

    public function test_show_page_renders_pdf_links_and_challan_view(): void
    {
        $client = clients::create([
            'name' => 'Preview Client',
            'email' => 'preview@client.com',
            'phone' => '9876543210',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00726',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 25,
            'status' => 'Dispatched',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.show', $issue));

        $response->assertOk();
        $response->assertSee('Download PDF');
        $response->assertSee('View PDF');
        $response->assertSee('GOODS FOR HIRE NOT FOR SALE');
        $response->assertSee('SHI00726');
        $response->assertSee('Send WhatsApp');
        $response->assertSee('Send Email');
    }

    public function test_can_approve_client_issue(): void
    {
        $client = clients::create([
            'name' => 'Approve Test Client',
            'phone' => '9876543210',
            'email' => 'approve@client.com',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00729',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 10,
            'status' => 'Dispatched',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('admin.issue-to-client.approve', $issue));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'Approved',
        ]);

        $this->assertEquals('Approved', $issue->refresh()->status);
    }

    public function test_can_send_client_issue_email(): void
    {
        Mail::fake();

        $client = clients::create([
            'name' => 'Email Test Client',
            'phone' => '9876543210',
            'email' => 'client@testcorp.com',
        ]);

        $issue = ClientIssue::create([
            'issue_no' => 'SHI00730',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'total_quantity' => 10,
            'status' => 'Dispatched',
        ]);

        $response = $this->actingAs($this->user)->postJson(route('admin.issue-to-client.send-email', $issue));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
        ]);
    }

    public function test_can_create_issue_with_cgst_and_sgst_without_explicit_tax_category(): void
    {
        $client = clients::create([
            'name' => 'Tax Test Client',
            'phone' => '9812345678',
            'email' => 'tax@corp.com',
        ]);

        $item = Item::factory()->create([
            'item_code' => 'TX-001',
            'name' => 'Tax Item 1',
            'unit' => 'NOS',
            'unit_price' => 200,
            'current_stock' => 50,
            'is_active' => true,
        ]);

        $payload = [
            'issue_no' => 'SHI-TAX-001',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'approx_taxable_amt' => 10000.00,
            'cgst_rate' => 9.0,
            'cgst_amount' => 900.00,
            'sgst_rate' => 9.0,
            'sgst_amount' => 900.00,
            'igst_rate' => 0,
            'igst_amount' => 0,
            'net_amount' => 11800.00,
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 10,
                    'rate' => 200,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('client_issues', [
            'issue_no' => 'SHI-TAX-001',
            'approx_taxable_amt' => 10000.00,
            'cgst_rate' => 9.0,
            'cgst_amount' => 900.00,
            'sgst_rate' => 9.0,
            'sgst_amount' => 900.00,
            'igst_rate' => 0,
            'igst_amount' => 0,
            'net_amount' => 11800.00,
        ]);
    }

    public function test_can_create_issue_with_igst_disabling_cgst_and_sgst(): void
    {
        $client = clients::create([
            'name' => 'Interstate Client',
            'phone' => '9812345679',
            'email' => 'interstate@corp.com',
        ]);

        $item = Item::factory()->create([
            'item_code' => 'TX-002',
            'name' => 'Tax Item 2',
            'unit' => 'NOS',
            'unit_price' => 500,
            'current_stock' => 50,
            'is_active' => true,
        ]);

        $payload = [
            'issue_no' => 'SHI-TAX-002',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'approx_taxable_amt' => 20000.00,
            'cgst_rate' => 0,
            'cgst_amount' => 0,
            'sgst_rate' => 0,
            'sgst_amount' => 0,
            'igst_rate' => 18.0,
            'igst_amount' => 3600.00,
            'net_amount' => 23600.00,
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 5,
                    'rate' => 500,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('client_issues', [
            'issue_no' => 'SHI-TAX-002',
            'approx_taxable_amt' => 20000.00,
            'cgst_rate' => 0,
            'cgst_amount' => 0,
            'sgst_rate' => 0,
            'sgst_amount' => 0,
            'igst_rate' => 18.0,
            'igst_amount' => 3600.00,
            'net_amount' => 23600.00,
            'tax_category' => 'IGST 18%',
        ]);
    }

    public function test_issue_create_defaults_rate_to_zero_without_item_price_auto_fill(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.create'));

        $response->assertOk();
        $response->assertSee("prefilled.rate !== undefined && prefilled.rate !== null && prefilled.rate !== '' ? prefilled.rate : '0'", false);
        $response->assertDontSee('itemRate.toFixed(2)', false);
    }

    public function test_pending_work_order_endpoint_returns_full_details_and_items_for_issue_create(): void
    {
        $client = clients::create([
            'name' => 'WO Auto Fill Client',
            'phone' => '9876543210',
            'email' => 'woautofill@client.com',
        ]);

        $item = Item::factory()->create([
            'item_code' => 'WO-ITEM-01',
            'name' => 'Steel Prop 3m',
            'current_stock' => 75,
            'unit_price' => 15,
        ]);

        $workOrder = WorkOrder::create([
            'work_order_no' => 'WO-0003',
            'date' => '2026-12-01',
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            'client_id' => $client->id,
            'client_so_no' => 'SO-991',
            'site_address' => 'Plot 10, Industrial MIDC Phase 2',
            'billing_address' => 'Corporate Tower #10, Business Park',
            'has_validity' => true,
            'validity_to_date' => '2026-12-31',
            'description' => 'Pending WO delivery schedule',
            'gst_rate' => 18,
            'status' => 'Active',
        ]);

        $workOrder->items()->create([
            'item_id' => $item->id,
            'item_code' => $item->item_code,
            'item_name' => $item->name,
            'days' => 10,
            'quantity' => 25,
            'hire_rate' => 15,
            'amount' => 3750,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.clients.work-orders', [
            'client' => $client,
            'status' => 'pending',
        ]));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('work_orders.0.work_order_no', 'WO-0003')
            ->assertJsonPath('work_orders.0.godown', 'SUMIT SHUTTERING STORE(GJ)')
            ->assertJsonPath('work_orders.0.client_so_no', 'SO-991')
            ->assertJsonPath('work_orders.0.validity_to_date', '2026-12-31')
            ->assertJsonPath('work_orders.0.site_address', 'Plot 10, Industrial MIDC Phase 2')
            ->assertJsonPath('work_orders.0.billing_address', 'Corporate Tower #10, Business Park')
            ->assertJsonPath('work_orders.0.description', 'Pending WO delivery schedule')
            ->assertJsonPath('work_orders.0.items.0.item_id', $item->id)
            ->assertJsonPath('work_orders.0.items.0.quantity', 25)
            ->assertJsonPath('work_orders.0.items.0.hire_rate', 15)
            ->assertJsonPath('work_orders.0.items.0.current_stock', 75);

        $createPage = $this->actingAs($this->user)->get(route('admin.issue-to-client.create'));
        $createPage->assertOk()
            ->assertSee('applyWorkOrderToIssueForm', false)
            ->assertSee('Items Preview')
            ->assertSee('Auto-fill Load Info')
            ->assertSee('buildIssueLoadSummary', false);
    }

    public function test_inactive_item_cannot_be_issued_and_cancel_is_idempotent(): void
    {
        $client = clients::factory()->create(['email' => 'issue-notify@example.com']);
        $inactiveItem = Item::factory()->create([
            'current_stock' => 50,
            'is_active' => false,
        ]);
        $activeItem = Item::factory()->create([
            'current_stock' => 50,
            'is_active' => true,
        ]);

        // Issuing inactive item must fail and roll back
        $this->actingAs($this->user)
            ->from(route('admin.issue-to-client.create'))
            ->post(route('admin.issue-to-client.store'), [
                'issue_no' => 'SHI-INACTIVE-01',
                'date' => now()->toDateString(),
                'client_id' => $client->id,
                'godown' => 'SUMIT SHUTTERING STORE(GJ)',
                ...$this->validDetailsPayload(),
                'items' => [
                    ['item_id' => $inactiveItem->id, 'quantity' => 5, 'rate' => 100],
                ],
            ])
            ->assertRedirect(route('admin.issue-to-client.create'))
            ->assertSessionHasErrors('general');

        $this->assertEquals(50.0, (float) $inactiveItem->refresh()->current_stock);
        $this->assertDatabaseMissing('client_issues', ['issue_no' => 'SHI-INACTIVE-01']);

        // Create active issue -> deducts stock (50 -> 35)
        $this->actingAs($this->user)
            ->post(route('admin.issue-to-client.store'), [
                'issue_no' => 'SHI-CANCEL-01',
                'date' => now()->toDateString(),
                'client_id' => $client->id,
                'godown' => 'SUMIT SHUTTERING STORE(GJ)',
                ...$this->validDetailsPayload(),
                'items' => [
                    ['item_id' => $activeItem->id, 'quantity' => 15, 'rate' => 100],
                ],
            ])
            ->assertRedirect();

        $issue = ClientIssue::where('issue_no', 'SHI-CANCEL-01')->firstOrFail();
        $this->assertEquals(35.0, (float) $activeItem->refresh()->current_stock);

        Mail::fake();
        $this->actingAs($this->user)
            ->post(route('admin.issue-to-client.send-email', $issue), ['email' => 'issue-notify@example.com'])
            ->assertRedirect();

        $this->actingAs($this->user)
            ->post(route('admin.issue-to-client.approve', $issue))
            ->assertRedirect();
        $this->assertEquals('Approved', $issue->refresh()->status);

        // Cancel once -> restocks 35 -> 50
        $this->actingAs($this->user)
            ->post(route('admin.issue-to-client.cancel', $issue))
            ->assertRedirect();
        $this->assertEquals('Cancelled', $issue->refresh()->status);
        $this->assertEquals(50.0, (float) $activeItem->refresh()->current_stock);

        // Cancel twice -> must NOT double-restock!
        $this->actingAs($this->user)
            ->post(route('admin.issue-to-client.cancel', $issue))
            ->assertRedirect();
        $this->assertEquals(50.0, (float) $activeItem->refresh()->current_stock);

        // Deleting already-cancelled issue -> must NOT double-restock!
        $this->actingAs($this->user)
            ->delete(route('admin.issue-to-client.destroy', $issue))
            ->assertRedirect(route('admin.issue-to-client.index'));
        $this->assertEquals(50.0, (float) $activeItem->refresh()->current_stock);
    }

    public function test_issue_create_renders_time_pickers_and_numeric_guards(): void
    {
        $page = $this->actingAs($this->user)->get(route('admin.issue-to-client.create'));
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

        $badResp = $this->actingAs($this->user)->post(route('admin.issue-to-client.store'), [
            'issue_no' => 'SHI-NUM-CHECK',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => 'SUMIT SHUTTERING STORE(GJ)',
            ...$this->validDetailsPayload(),
            'transporter_gst_no' => '23434RERER',
            'truck_in_time' => '2323',
            'truck_out_time' => '323',
            'time_out_dispatch' => '323',
            'distance_km' => 'abc',
            'total_weight_kg' => 'xyz',
            'driver_mobile_no' => '98765',
            'driver_aadhaar_no' => '1234ABCD9012',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1, 'rate' => 100],
            ],
        ]);

        $badResp->assertSessionHasErrors([
            'transporter_gst_no',
            'truck_in_time',
            'truck_out_time',
            'time_out_dispatch',
            'distance_km',
            'total_weight_kg',
            'driver_mobile_no',
            'driver_aadhaar_no',
        ]);
    }
}
