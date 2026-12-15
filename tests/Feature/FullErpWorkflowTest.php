<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\BillingNote;
use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class FullErpWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_erp_lifecycle_across_all_modules(): void
    {
        Permission::findOrCreate('manage-inventory', 'web');

        $admin = User::factory()->create([
            'email' => 'erp.admin@example.com',
            'password' => Hash::make('secret123'),
        ]);
        $admin->givePermissionTo('manage-inventory');

        // 1. Auth: Login & Dashboard
        $this->post(route('login.post'), [
            'email' => 'erp.admin@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk();

        // 2. Masters: Godown, Item, Client
        $this->post(route('admin.godowns.store'), [
            'name' => 'E2E Main Godown',
            'code' => 'GDN-E2E',
            'city' => 'Surat',
            'is_active' => true,
        ])->assertRedirect(route('admin.godowns.index'));
        $godown = Godown::where('code', 'GDN-E2E')->firstOrFail();

        $this->post(route('admin.items.store'), [
            'item_code' => 'E2E-PROP-01',
            'name' => 'E2E Shuttering Prop',
            'opening_stock' => 100,
            'unit' => 'PCS',
            'unit_price' => 10.00,
            'is_active' => 1,
        ])->assertRedirect(route('admin.items.index'));
        $item = Item::where('item_code', 'E2E-PROP-01')->firstOrFail();
        $this->assertSame(100.0, (float) $item->current_stock);

        $this->post(route('admin.clients.store'), [
            'client_code' => 'E2E-CL-01',
            'name' => 'E2E Infra Builders',
            'email' => 'e2e@infra.test',
            'phone' => '9876543210',
            'gst_number' => '24AAACE1234F1Z5',
            'site_address' => 'Metro Site 9',
            'permanent_address' => 'Corporate Park 1',
        ])->assertRedirect(route('admin.clients.index'));
        $client = clients::where('email', 'e2e@infra.test')->firstOrFail();

        // 3. Stock Ledger: Add stock (+50 => 150)
        $this->post(route('admin.stock.add.store'), [
            'item_id' => $item->id,
            'quantity' => 50,
            'type' => 'received',
            'reference_no' => 'PO-E2E-1',
            'remarks' => 'Initial purchase top-up',
        ])->assertRedirect(route('admin.stock.index'));
        $this->assertSame(150.0, (float) $item->refresh()->current_stock);

        // 4. Quotations: Create, Approve, PDF
        $this->post(route('admin.quotations.store'), [
            'quotation_no' => 'QT-E2E-001',
            'date' => '2026-11-01',
            'valid_until' => '2026-12-01',
            'client_id' => $client->id,
            'contractor_name' => $client->name,
            'billing_address' => $client->permanent_address,
            'site_address' => $client->site_address,
            'godown' => $godown->name,
            'gst_rate' => 18,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'quantity' => 60,
                    'rate_rpd' => 10.00,
                    'days' => 30,
                    'loss_charge' => 0,
                    'security_amt' => 50,
                    'weight' => 5,
                ],
            ],
        ])->assertRedirect();
        $quotation = Quotation::where('quotation_no', 'QT-E2E-001')->firstOrFail();

        $this->post(route('admin.quotations.approve', $quotation))->assertRedirect();
        $this->assertSame('Approved', $quotation->refresh()->status);
        $this->get(route('admin.quotations.pdf', $quotation))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 5. Work Order: Create with custom GST (12%), Update GST to 18%, PDF
        $this->post(route('admin.work-orders.store'), [
            'work_order_no' => 'WO-E2E-001',
            'date' => '2026-11-01',
            'godown' => $godown->name,
            'godown_id' => $godown->id,
            'client_id' => $client->id,
            'gst_rate' => 12,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'days' => 30,
                    'quantity' => 60,
                    'hire_rate' => 10.00,
                ],
            ],
        ])->assertRedirect();
        $workOrder = WorkOrder::where('work_order_no', 'WO-E2E-001')->firstOrFail();
        $this->assertSame(12.0, (float) $workOrder->gst_rate);
        $this->assertSame(2160.0, (float) $workOrder->gst_amount);

        $this->put(route('admin.work-orders.update', $workOrder), [
            'work_order_no' => 'WO-E2E-001',
            'date' => '2026-11-01',
            'godown' => $godown->name,
            'godown_id' => $godown->id,
            'client_id' => $client->id,
            'gst_rate' => 18,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'days' => 30,
                    'quantity' => 60,
                    'hire_rate' => 10.00,
                ],
            ],
        ])->assertRedirect();
        $this->assertSame(18.0, (float) $workOrder->refresh()->gst_rate);
        $this->get(route('admin.work-orders.pdf', $workOrder))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 6. Issue To Client: Issue 60 units on 2026-11-01 (stock: 150 -> 90), Approve, PDF
        $this->post(route('admin.issue-to-client.store'), [
            'issue_no' => 'SHI-E2E-01',
            'date' => '2026-11-01',
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'godown' => $godown->name,
            'billing_code' => 'BILL-E2E',
            'client_ref_no' => 'REF-E2E',
            'site_address' => $client->site_address,
            'billing_address' => $client->permanent_address,
            'transporter_id' => 'TR-E2E',
            'transporter_name' => 'Fast Track Movers',
            'transporter_gst_no' => '24AABCF1234F1Z5',
            'eway_bill_no' => 'EWB-E2E-01',
            'eway_billing_date' => '2026-11-01',
            'sending_state' => 'Gujarat',
            'distance_km' => 15,
            'root_permit_no' => 'RP-01',
            'vehicle_number' => 'GJ-05-AB-1111',
            'gate_entry_no' => 'GE-01',
            'truck_in_time' => '09:00 AM',
            'truck_out_time' => '10:00 AM',
            'time_out_dispatch' => '10:15 AM',
            'toll_kanta_name' => 'Highway Kanta',
            'toll_receipt_no' => 'TK-01',
            'total_weight_kg' => 300,
            'driver_name' => 'Mahesh Kumar',
            'driver_mobile_no' => '9876543210',
            'driver_aadhaar_no' => '123456789012',
            'driver_license' => 'GJ05-2020-001122',
            'driver_address' => 'Transport Nagar',
            'gr_no' => 'GR-01',
            'gr_date' => '2026-11-01',
            'gr_to' => 'Metro Site 9',
            'mt' => '10 MT',
            'valid_upto' => '2026-11-30',
            'mode_of_transport' => 'By Road',
            'work_order_no' => $workOrder->work_order_no,
            'use_print_setting' => 'Challan',
            'cartage' => 0,
            'cartage_rate_per_ton' => 0,
            'loading' => 0,
            'unloading' => 0,
            'laffa_charges' => 0,
            'misc_charges' => 0,
            'green_tax' => 0,
            'painting_charges' => 0,
            'dismantling_charges' => 0,
            'approx_value_of_goods' => 600,
            'approx_tax_value' => 108,
            'description' => 'E2E dispatch challan',
            'approx_taxable_amt' => 600,
            'cgst_rate' => 9,
            'cgst_amount' => 54,
            'sgst_rate' => 9,
            'sgst_amount' => 54,
            'igst_rate' => 0,
            'igst_amount' => 0,
            'net_amount' => 708,
            'tax_category' => 'GST 18% (Standard)',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 60,
                    'rate' => 10.00,
                    'item_weight' => 5,
                ],
            ],
        ])->assertRedirect();
        $issue = ClientIssue::where('issue_no', 'SHI-E2E-01')->firstOrFail();
        $this->assertSame(90.0, (float) $item->refresh()->current_stock);

        $this->post(route('admin.issue-to-client.approve', $issue))
            ->assertRedirect();
        $this->assertSame('Approved', $issue->refresh()->status);
        $this->get(route('admin.issue-to-client.pdf', $issue))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 7. Receive From Client: Check client stock (60), Receive 25 (5 rejected => 20 usable => stock 110)
        $this->getJson(route('admin.receive-from-client.client-stock', $client))
            ->assertOk()
            ->assertJsonPath('stock.0.balance_at_client', 60);

        $this->post(route('admin.receive-from-client.store'), [
            'receive_no' => 'SHR-E2E-01',
            'date' => '2026-11-16',
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'godown' => $godown->name,
            'billing_code' => 'BILL-E2E',
            'client_ref_no' => 'RET-E2E',
            'site_address' => $client->site_address,
            'billing_address' => $client->permanent_address,
            'transporter_id' => 'TR-E2E',
            'transporter_name' => 'Fast Track Movers',
            'transporter_gst_no' => '24AABCF1234F1Z5',
            'eway_bill_no' => 'EWB-E2E-02',
            'eway_billing_date' => '2026-11-16',
            'sending_state' => 'Gujarat',
            'distance_km' => 15,
            'root_permit_no' => 'RP-02',
            'vehicle_number' => 'GJ-05-AB-1111',
            'gate_entry_no' => 'GE-02',
            'truck_in_time' => '02:00 PM',
            'truck_out_time' => '03:00 PM',
            'time_out_dispatch' => '03:15 PM',
            'toll_kanta_name' => 'Highway Kanta',
            'toll_receipt_no' => 'TK-02',
            'total_weight_kg' => 125,
            'driver_name' => 'Mahesh Kumar',
            'driver_mobile_no' => '9876543210',
            'driver_aadhaar_no' => '123456789012',
            'driver_license' => 'GJ05-2020-001122',
            'driver_address' => 'Transport Nagar',
            'gr_no' => 'GR-02',
            'gr_date' => '2026-11-16',
            'gr_to' => $godown->name,
            'mt' => '5 MT',
            'mode_of_transport' => 'By Road',
            'work_order_no' => $workOrder->work_order_no,
            'against_challan_no' => $issue->issue_no,
            'tax_category' => 'GST 18% (Standard)',
            'use_print_setting' => 'Challan',
            'cartage' => 0,
            'cartage_rate_per_ton' => 0,
            'loading' => 0,
            'unloading' => 0,
            'laffa_charges' => 0,
            'misc_charges' => 0,
            'green_tax' => 0,
            'loss_charges' => 0,
            'dismantling_charges' => 0,
            'painting_charges' => 0,
            'repair_charges' => 0,
            'breakage_charges' => 0,
            'approx_value_of_goods' => 250,
            'approx_tax_value' => 45,
            'description' => 'E2E return voucher',
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => 25,
                    'rate' => 10.00,
                    'rejected_qty' => 5,
                    'breakage_qty' => 0,
                    'breakage_rate' => 0,
                    'repair_qty' => 0,
                    'repair_rate' => 0,
                ],
            ],
        ])->assertRedirect();
        $receive = ClientReceive::where('receive_no', 'SHR-E2E-01')->firstOrFail();
        $this->assertSame(110.0, (float) $item->refresh()->current_stock);

        $this->post(route('admin.receive-from-client.approve', $receive))
            ->assertRedirect();
        $this->assertSame('Approved', $receive->refresh()->status);
        $this->get(route('admin.receive-from-client.pdf', $receive))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // 8. Billing & Invoices: Generate bill data, store invoice, view PDF, cancel & uncancel
        $billData = $this->getJson(route('admin.billing.generate-data', [
            'client_id' => $client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
        ]));
        $billData->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('items.0.quantity', 35); // 60 issued - 25 returned

        $this->post(route('admin.billing.store'), [
            'date' => '2026-11-30',
            'client_id' => $client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'tax_category' => 'CGST 9% + SGST 9%',
            'godown' => $godown->name,
            'site_address' => $client->site_address,
            'billing_address' => $client->permanent_address,
            'total_hire_amt' => 14250.00,
            'taxable_amt' => 14250.00,
            'cgst_enabled' => 1,
            'cgst_percent' => 9,
            'cgst_amt' => 1282.50,
            'sgst_enabled' => 1,
            'sgst_percent' => 9,
            'sgst_amt' => 1282.50,
            'net_amt' => 16815.00,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'from_date' => '2026-11-01',
                    'to_date' => '2026-11-30',
                    'quantity' => 35,
                    'days' => 30,
                    'days_qty' => 1425,
                    'rate' => 10.00,
                    'amt' => 14250.00,
                    'total_amt' => 14250.00,
                ],
            ],
        ])->assertRedirect();
        $invoice = BillingInvoice::latest('id')->firstOrFail();

        $this->get(route('admin.billing.show', $invoice))->assertOk();
        $this->get(route('admin.billing.pdf', $invoice))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->post(route('admin.billing.cancel', $invoice))->assertRedirect();
        $this->assertSame('Cancelled', $invoice->refresh()->status);
        $this->post(route('admin.billing.uncancel', $invoice))->assertRedirect();
        $this->assertSame('Active', $invoice->refresh()->status);

        // 8b. Receive-based billing preview + Credit Note + Debit Note + cancel/restore chain
        $this->getJson(route('admin.billing.generate-from-receive', $receive))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('items.0.quantity', 25);

        $this->post(route('admin.billing-notes.store'), [
            'note_type' => 'Credit Note',
            'date' => '2026-12-01',
            'billing_invoice_id' => $invoice->id,
            'reason' => 'Discount Adjustment',
            'tax_category' => 'GST 18%',
            'cgst_enabled' => 1,
            'cgst_percent' => 9,
            'sgst_enabled' => 1,
            'sgst_percent' => 9,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'quantity' => 5,
                    'days' => 10,
                    'rate' => 10,
                ],
            ],
        ])->assertRedirect();
        $creditNote = BillingNote::where('note_type', 'Credit Note')->latest('id')->firstOrFail();
        $this->assertSame('590.00', (string) $creditNote->net_amt);

        $this->post(route('admin.billing-notes.store'), [
            'note_type' => 'Debit Note',
            'date' => '2026-12-02',
            'billing_invoice_id' => $invoice->id,
            'reason' => 'Additional Freight / Hire',
            'tax_category' => 'GST 18%',
            'cgst_enabled' => 1,
            'cgst_percent' => 9,
            'sgst_enabled' => 1,
            'sgst_percent' => 9,
            'items' => [
                [
                    'item_id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->name,
                    'quantity' => 1,
                    'days' => 1,
                    'rate' => 100,
                ],
            ],
        ])->assertRedirect();
        $debitNote = BillingNote::where('note_type', 'Debit Note')->latest('id')->firstOrFail();
        $this->assertSame('118.00', (string) $debitNote->net_amt);

        // Adjusted Net Payable = 16815 + 118 - 590 = 16,343.00
        $this->get(route('admin.billing.show', $invoice))
            ->assertOk()
            ->assertSee('16,343.00');

        // Cancel & restore Credit Note
        $this->post(route('admin.billing-notes.cancel', $creditNote))->assertRedirect();
        $this->assertSame('Cancelled', $creditNote->refresh()->status);
        $this->post(route('admin.billing-notes.uncancel', $creditNote))->assertRedirect();
        $this->assertSame('Active', $creditNote->refresh()->status);

        // Verify activity logs recorded across stock movements & admin actions
        $this->assertGreaterThan(0, Activity::count());

        // 9. Logout & verify auto-dismiss alert script on login redirect
        $logoutResp = $this->followingRedirects()->post(route('logout'));
        $logoutResp->assertOk()
            ->assertSee('You have been logged out safely.')
            ->assertSee('admin-theme.js?v=4');
    }
}
