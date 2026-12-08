<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\BillingController;
use App\Models\BillingInvoice;
use App\Models\BillingInvoiceItem;
use App\Models\ClientIssue;
use App\Models\ClientIssueItem;
use App\Models\ClientReceive;
use App\Models\ClientReceiveItem;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\User;
use App\Services\QrCodeGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected clients $client;

    protected Item $item;

    protected Godown $godown;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');

        $this->client = clients::create([
            'name' => 'Acme Infrastructure Ltd',
            'phone' => '9876543210',
            'email' => 'billing@acme.com',
            'gst_number' => '24AABCA1234F1Z1',
            'permanent_address' => 'Plot 45, GIDC Industrial Estate, Vadodara',
            'site_address' => 'Metro Bridge Pier #4, Surat',
        ]);

        $this->godown = Godown::create([
            'name' => 'SUMIT SHUTTERING STORE(GJ)',
            'code' => 'GDN-SSS',
            'location' => 'Ahmedabad',
            'is_active' => true,
        ]);

        $this->item = Item::create([
            'item_code' => 'SKU-0001',
            'name' => 'Cuplock Standard 3.0M',
            'unit' => 'PCS',
            'current_stock' => 500,
            'cost_price' => 150,
            'unit_price' => 12.50,
            'is_active' => true,
        ]);
    }

    public function test_billing_index_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.billing.index'));

        $response->assertOk();
        $response->assertViewIs('admin.billing.index');
        $response->assertSee('Billing &amp; Invoices', false);
        $response->assertSee('TOTAL INVOICES');
    }

    public function test_billing_index_datatables_ajax_returns_json(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => now()->startOfMonth()->toDateString(),
            'to_date' => now()->endOfMonth()->toDateString(),
            'godown' => $this->godown->name,
            'total_hire_amt' => 5000.00,
            'taxable_amt' => 5000.00,
            'net_amt' => 5900.00,
            'status' => 'Active',
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.billing.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
        $response->assertJsonFragment(['recordsTotal' => 1]);
    }

    public function test_billing_create_page_renders_with_defaults(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.billing.create'));

        $response->assertOk();
        $response->assertViewIs('admin.billing.create');
        $response->assertSee('Billing (');
        $response->assertSee('SSHB');
        $response->assertSee('Generate Bill');
        $response->assertSee('Acme Infrastructure Ltd');
    }

    public function test_billing_store_creates_invoice_and_line_items_successfully(): void
    {
        $payload = [
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'tax_category' => 'GST 18%',
            'billing_code' => 'BC-101',
            'sale_account' => 'HIRE CHARGES',
            'work_order_no' => 'WO-9988',
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'site_address' => 'Metro Bridge Pier #4, Surat',
            'billing_address' => 'Plot 45, GIDC Industrial Estate, Vadodara',
            'hire_charges_before_discount' => 3750.00,
            'is_discount_enabled' => 0,
            'discount_amt' => 0,
            'discount_percent' => 0,
            'total_hire_amt' => 3750.00,
            'breakage_charges' => 200.00,
            'repair_charges' => 150.00,
            'cartage' => 500.00,
            'taxable_amt' => 4600.00,
            'cgst_enabled' => 1,
            'cgst_percent' => 9,
            'cgst_amt' => 414.00,
            'sgst_enabled' => 1,
            'sgst_percent' => 9,
            'sgst_amt' => 414.00,
            'net_amt' => 5428.00,
            'narration' => 'November rental bill for Cuplock standard items.',
            'items' => [
                [
                    'item_id' => $this->item->id,
                    'item_code' => 'SKU-0001',
                    'item_name' => 'Cuplock Standard 3.0M',
                    'item_group' => 'SHUTTERING',
                    'from_date' => '2026-11-01',
                    'to_date' => '2026-11-30',
                    'quantity' => 10,
                    'days' => 30,
                    'days_qty' => 300,
                    'rate' => 12.50,
                    'amt' => 3750.00,
                    'dis_percent' => 0,
                    'dis_amt' => 0,
                    'amt_after_dis' => 3750.00,
                    'total_amt' => 3750.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.billing.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('billing_invoices', [
            'client_id' => $this->client->id,
            'taxable_amt' => 4600.00,
            'net_amt' => 5428.00,
            'status' => 'Active',
        ]);

        $this->assertDatabaseHas('billing_invoice_items', [
            'item_code' => 'SKU-0001',
            'quantity' => 10,
            'days' => 30,
            'total_amt' => 3750.00,
        ]);
    }

    public function test_billing_store_validates_required_fields(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.billing.store'), [
            'date' => '',
            'client_id' => '',
            'items' => [],
        ]);

        $response->assertSessionHasErrors(['date', 'client_id', 'items']);
    }

    public function test_billing_show_displays_invoice_voucher(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'godown' => $this->godown->name,
            'total_hire_amt' => 3000.00,
            'taxable_amt' => 3000.00,
            'net_amt' => 3540.00,
            'status' => 'Active',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.billing.show', $invoice));

        $response->assertOk();
        $response->assertViewIs('admin.billing.show');
        $response->assertSee('SSHB01262');
        $response->assertSee('Acme Infrastructure Ltd');
    }

    public function test_billing_pdf_generates_stream_or_download(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'godown' => $this->godown->name,
            'total_hire_amt' => 3000.00,
            'taxable_amt' => 3000.00,
            'net_amt' => 3540.00,
            'status' => 'Active',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.billing.pdf', $invoice));

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_billing_cancellation_actions(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'godown' => $this->godown->name,
            'total_hire_amt' => 3000.00,
            'taxable_amt' => 3000.00,
            'net_amt' => 3540.00,
            'status' => 'Active',
        ]);

        // Cancel Reversible
        $this->actingAs($this->user)->post(route('admin.billing.cancel', $invoice));
        $invoice->refresh();
        $this->assertEquals('Cancelled', $invoice->status);
        $this->assertEquals(3540.00, (float) $invoice->net_amt);

        // Uncancel
        $this->actingAs($this->user)->post(route('admin.billing.uncancel', $invoice));
        $invoice->refresh();
        $this->assertEquals('Active', $invoice->status);

        // Cancel & Zero
        $this->actingAs($this->user)->post(route('admin.billing.cancel-zero', $invoice));
        $invoice->refresh();
        $this->assertEquals('Cancelled & Zero', $invoice->status);
        $this->assertEquals(0, (float) $invoice->net_amt);
    }

    public function test_generate_bill_data_ajax_returns_client_issued_items_and_days(): void
    {
        $issue = ClientIssue::create([
            'issue_no' => 'SHI00725',
            'date' => '2026-11-05',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Dispatched',
        ]);

        ClientIssueItem::create([
            'client_issue_id' => $issue->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 50,
            'rate' => 12.50,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.billing.generate-data', [
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
        ]));

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'days' => 30,
        ]);
        $response->assertJsonFragment([
            'item_code' => 'SKU-0001',
            'quantity' => 50,
        ]);
    }

    public function test_billing_destroy_deletes_invoice(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01262',
            'date' => now()->toDateString(),
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'godown' => $this->godown->name,
            'status' => 'Active',
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.billing.destroy', $invoice));

        $response->assertRedirect(route('admin.billing.index'));
        $this->assertDatabaseMissing('billing_invoices', ['id' => $invoice->id]);
    }

    public function test_billing_store_validates_required_fields_with_proper_messages(): void
    {
        $response = $this->actingAs($this->user)->post(route('admin.billing.store'), []);

        $response->assertSessionHasErrors([
            'date' => 'The Bill Date field is required.',
            'client_id' => 'The Client / Company Name field is required.',
            'from_date' => 'The Rental From Date field is required.',
            'to_date' => 'The Rental To Date field is required.',
            'godown' => 'The Dispatch Godown field is required.',
            'items' => 'The Line Items field is required. Please add at least one line item.',
        ]);
    }

    public function test_qr_code_generator_produces_valid_png_data_uri(): void
    {
        $uri = (new QrCodeGenerator)->toDataUri('24ABAPG9040R1ZG|24AABCA1234F1Z1|SSHB01262|01-11-2024|218509.00|1bc8fab46ab89dfe299985653076c59ae7');

        $this->assertStringStartsWith('data:image/png;base64,', $uri);
        $binary = base64_decode(substr($uri, strlen('data:image/png;base64,')));
        $this->assertNotFalse($binary);
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $binary);
    }

    public function test_einvoice_pdf_template_renders_einvoice_details_slabs_and_indian_words(): void
    {
        // Issue 1476 on 2024-10-01 and return 258 on 2024-10-17 -> 16 days*1476 + 15 days*1218 = 23616 + 18270 = 41886
        $issue = ClientIssue::create([
            'issue_no' => 'SHI00900',
            'date' => '2024-10-01',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Dispatched',
        ]);
        ClientIssueItem::create([
            'client_issue_id' => $issue->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => 'BASE JACK 600MM',
            'quantity' => 1476,
            'rate' => 0.28,
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR00900',
            'date' => '2024-10-17',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Received',
        ]);
        ClientReceiveItem::create([
            'client_receive_id' => $receive->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => 'BASE JACK 600MM',
            'quantity' => 258,
            'rate' => 0.28,
        ]);

        $invoice = BillingInvoice::create([
            'bill_no' => 'KHS01805',
            'date' => '2024-11-01',
            'client_id' => $this->client->id,
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'total_hire_amt' => 185177.00,
            'taxable_amt' => 185177.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9,
            'cgst_amt' => 16665.93,
            'sgst_enabled' => true,
            'sgst_percent' => 9,
            'sgst_amt' => 16665.93,
            'net_amt' => 218509.00,
            'irn' => '1bc8fab46ab89dfe299985653076c59ae7f0e14fddfb093d97690caf17a349ed',
            'ack_no' => '162418795174647',
            'ack_date' => '2024-11-04',
            'status' => 'Active',
        ]);

        BillingInvoiceItem::create([
            'billing_invoice_id' => $invoice->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => 'BASE JACK 600MM',
            'item_group' => 'SHUTTERING',
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
            'quantity' => 1218,
            'days' => 31,
            'days_qty' => 41886,
            'rate' => 0.28,
            'amt' => 11728.08,
            'total_amt' => 11728.08,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.billing.pdf', $invoice));
        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));

        // Verify the rendered Blade HTML matches all E-Invoice PDF layout elements
        $controller = new class extends BillingController
        {
            public function buildData(BillingInvoice $billing): array
            {
                $billing->load(['client', 'godownModel', 'items.item']);
                $preparedItems = $this->buildInvoiceItemSlabs($billing);
                $balanceQtyText = collect($preparedItems)
                    ->map(fn (array $row) => strtoupper($row['item_name']).' - '.$this->formatQtyDisplay($row['closing_qty']))
                    ->implode(' , ');

                return [
                    'preparedItems' => $preparedItems,
                    'balanceQtyText' => $balanceQtyText,
                    'words' => $this->convertNumberToWords((float) $billing->net_amt),
                    'pages' => $this->paginateInvoiceItems($preparedItems, 12.5),
                ];
            }
        };

        $data = $controller->buildData($invoice);
        $this->assertEquals('Two Lakh Eighteen Thousand Five Hundred Nine Only', $data['words']);
        $this->assertCount(2, $data['preparedItems'][0]['slabs']);
        $this->assertEquals('1476', $data['preparedItems'][0]['slabs'][0]['label']);
        $this->assertEquals('01 Oct - 16 Oct', $data['preparedItems'][0]['slabs'][0]['period']);
        $this->assertEquals('1218(1476 - 258)', $data['preparedItems'][0]['slabs'][1]['label']);
        $this->assertEquals('17 Oct - 31 Oct', $data['preparedItems'][0]['slabs'][1]['period']);
        $this->assertEquals('BASE JACK 600MM - 1218', $data['balanceQtyText']);

        $html = view('admin.pdf.billing-invoice', [
            'billing' => $invoice->load(['client', 'godownModel', 'items.item']),
            'totalQty' => 1218,
            'totalQtyInWords' => 'One Thousand Two Hundred Eighteen Only',
            'netAmountInWords' => $data['words'],
            'clientStateCode' => '24',
            'qrCodeDataUri' => (new QrCodeGenerator)->toDataUri('TEST'),
            'preparedItems' => $data['preparedItems'],
            'balanceQtyText' => $data['balanceQtyText'],
            'pages' => $data['pages'],
        ])->render();

        $this->assertStringContainsString('GST INVOICE', $html);
        $this->assertStringContainsString('E-Invoice Details', $html);
        $this->assertStringContainsString('162418795174647', $html);
        $this->assertStringContainsString('1bc8fab46ab89dfe299985653076c59ae7', $html);
        $this->assertStringContainsString('f0e14fddfb093d97690caf17a349ed', $html);
        $this->assertStringContainsString('data:image/png;base64,', $html);
        $this->assertStringContainsString('Description For Hire Charges', $html);
        $this->assertStringContainsString('997313', $html);
        $this->assertStringContainsString('1218(1476 - 258)', $html);
        $this->assertStringContainsString('Balance Qty:BASE JACK 600MM - 1218', $html);
        $this->assertStringContainsString('Two Lakh Eighteen Thousand Five Hundred Nine Only', $html);
        $this->assertStringContainsString('BANK DETAILS', $html);
        $this->assertStringContainsString('Page 1 of 1', $html);
    }

    public function test_einvoice_pdf_paginates_across_multiple_pages_for_many_items(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'KHS01899',
            'date' => '2024-11-01',
            'client_id' => $this->client->id,
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
            'godown' => $this->godown->name,
            'total_hire_amt' => 15000.00,
            'taxable_amt' => 15000.00,
            'cgst_amt' => 1350.00,
            'sgst_amt' => 1350.00,
            'net_amt' => 17700.00,
            'irn' => '1bc8fab46ab89dfe299985653076c59ae7',
            'ack_no' => '162418795174647',
            'ack_date' => '2024-11-04',
            'status' => 'Active',
        ]);

        for ($i = 1; $i <= 12; $i++) {
            BillingInvoiceItem::create([
                'billing_invoice_id' => $invoice->id,
                'item_id' => $this->item->id,
                'item_code' => 'SKU-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'item_name' => "SHUTTERING ITEM {$i}",
                'from_date' => '2024-10-01',
                'to_date' => '2024-10-31',
                'quantity' => 10 * $i,
                'days' => 31,
                'days_qty' => 310 * $i,
                'rate' => 1.50,
                'amt' => 465 * $i,
                'total_amt' => 465 * $i,
            ]);
        }

        $response = $this->actingAs($this->user)->get(route('admin.billing.pdf', ['billing' => $invoice, 'stream' => 1]));
        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));

        $controller = new class extends BillingController
        {
            public function getPages(BillingInvoice $billing): array
            {
                $billing->load(['client', 'godownModel', 'items.item']);
                $prepared = $this->buildInvoiceItemSlabs($billing);

                return $this->paginateInvoiceItems($prepared, 13.5);
            }
        };

        $pages = $controller->getPages($invoice);
        $this->assertGreaterThan(1, count($pages));
        $this->assertFalse($pages[0]['show_footer']);
        $this->assertTrue($pages[count($pages) - 1]['show_footer']);
    }

    public function test_einvoice_pdf_pagination_keeps_page_one_full_when_footer_spills_to_page_two(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB01266',
            'date' => '2026-12-01',
            'client_id' => $this->client->id,
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-31',
            'godown' => $this->godown->name,
            'total_hire_amt' => 1222950.00,
            'cartage' => 2000.00,
            'loading' => 500.00,
            'green_tax' => 5000.00,
            'taxable_amt' => 1230450.00,
            'tcs_percent' => 0.08,
            'tcs_amt' => 1088.95,
            'cgst_amt' => 110740.50,
            'sgst_amt' => 110740.50,
            'round_off_amt' => 0.05,
            'net_amt' => 1453020.00,
            'status' => 'Active',
        ]);

        for ($i = 1; $i <= 6; $i++) {
            BillingInvoiceItem::create([
                'billing_invoice_id' => $invoice->id,
                'item_id' => $this->item->id,
                'item_code' => 'SKU-000'.$i,
                'item_name' => "INDUSTRIAL COMPONENT TYPE-{$i}",
                'from_date' => '2026-12-01',
                'to_date' => '2026-12-31',
                'quantity' => 10,
                'days' => 31,
                'days_qty' => 310,
                'rate' => 63.00,
                'amt' => 19530.00,
                'total_amt' => 19530.00,
            ]);
        }

        $controller = new class extends BillingController
        {
            public function getPages(BillingInvoice $billing): array
            {
                $billing->load(['client', 'godownModel', 'items.item']);
                $prepared = $this->buildInvoiceItemSlabs($billing);

                return $this->paginateInvoiceItems($prepared, 27.2);
            }
        };

        $pages = $controller->getPages($invoice);
        $this->assertCount(2, $pages);
        $this->assertCount(5, $pages[0]['items']);
        $this->assertFalse($pages[0]['show_footer']);
        $this->assertCount(1, $pages[1]['items']);
        $this->assertTrue($pages[1]['show_footer']);
    }

    public function test_generate_bill_data_calculates_exact_date_wise_slabs_like_gst_invoice(): void
    {
        // Replicate BASE JACK 600MM from reference PDF:
        // Oct 1: Issue 1476 (1476 * 16 days = 23616)
        // Oct 17: Return 258 -> 1218 (1218 * 11 days = 13398)
        // Oct 28: Return 2 -> 1216 (1216 * 4 days = 4864)
        // Total Days*Qty = 41878, Closing Bal = 1216
        $issue1 = ClientIssue::create([
            'issue_no' => 'SHI-SLAB-01',
            'date' => '2024-10-01',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Dispatched',
        ]);
        ClientIssueItem::create([
            'client_issue_id' => $issue1->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 1476,
            'rate' => 0.28,
        ]);

        $ret1 = ClientReceive::create([
            'receive_no' => 'SHR-SLAB-01',
            'date' => '2024-10-17',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Received',
        ]);
        ClientReceiveItem::create([
            'client_receive_id' => $ret1->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 258,
            'rate' => 0.28,
        ]);

        $ret2 = ClientReceive::create([
            'receive_no' => 'SHR-SLAB-02',
            'date' => '2024-10-28',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'status' => 'Received',
        ]);
        ClientReceiveItem::create([
            'client_receive_id' => $ret2->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 2,
            'rate' => 0.28,
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.billing.generate-data', [
            'client_id' => $this->client->id,
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
        ]));

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('days', 31);
        $response->assertJsonPath('items.0.quantity', 1216);
        $response->assertJsonPath('items.0.days_qty', 41878);
        $response->assertJsonPath('items.0.sac_no', '997313');
        $response->assertJsonCount(3, 'items.0.slabs');
        $response->assertJsonPath('items.0.slabs.0.label', '1476');
        $response->assertJsonPath('items.0.slabs.1.label', '1218(1476 - 258)');
        $response->assertJsonPath('items.0.slabs.2.label', '1216(1218 - 2)');
    }

    public function test_billing_show_page_displays_einvoice_qr_slabs_and_balance_qty(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'KHS01805',
            'date' => '2024-11-01',
            'client_id' => $this->client->id,
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
            'godown' => $this->godown->name,
            'total_hire_amt' => 185177.00,
            'taxable_amt' => 185177.00,
            'cgst_amt' => 16665.93,
            'sgst_amt' => 16665.93,
            'net_amt' => 218509.00,
            'irn' => '1bc8fab46ab89dfe299985653076c59ae7',
            'ack_no' => '162418795174647',
            'ack_date' => '2024-11-04',
            'status' => 'Active',
        ]);

        BillingInvoiceItem::create([
            'billing_invoice_id' => $invoice->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => 'ACRO SPAN 2.5 MTR',
            'from_date' => '2024-10-01',
            'to_date' => '2024-10-31',
            'quantity' => 12,
            'days' => 31,
            'days_qty' => 372,
            'rate' => 3.50,
            'amt' => 1302.00,
            'total_amt' => 1302.00,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.billing.show', $invoice));
        $response->assertOk();
        $response->assertSee('Running Bill');
        $response->assertSee('E-Invoice Details');
        $response->assertSee('162418795174647');
        $response->assertSee('data:image/png;base64,', false);
        $response->assertSee('997313');
        $response->assertSee('Balance Qty:');
        $response->assertSee('ACRO SPAN 2.5 MTR - 12');
        $response->assertSee('Two Lakh Eighteen Thousand Five Hundred Nine Only');
    }

    public function test_billing_create_enforces_mutual_gst_disable_and_igst_submission_works(): void
    {
        $createResponse = $this->actingAs($this->user)->get(route('admin.billing.create'));
        $createResponse->assertOk();
        $createResponse->assertSee('id="chkCGST"', false);
        $createResponse->assertSee('id="chkSGST"', false);
        $createResponse->assertSee('id="chkIGST"', false);
        $createResponse->assertSee('function syncGstMutualState', false);

        // Simulate browser submission with IGST selected (CGST & SGST disabled inputs omitted)
        $igstPostResponse = $this->actingAs($this->user)->post(route('admin.billing.store'), [
            'date' => '2026-12-01',
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'tax_category' => 'IGST 18%',
            'godown' => $this->godown->name,
            'site_address' => 'Site A',
            'billing_address' => 'Billing A',
            'taxable_amt' => 1000,
            'igst_enabled' => 1,
            'igst_percent' => 18,
            'igst_amt' => 180,
            'cgst_amt' => 0,
            'sgst_amt' => 0,
            'net_amt' => 1180,
            'items' => [
                [
                    'item_id' => $this->item->id,
                    'item_code' => $this->item->item_code,
                    'item_name' => $this->item->name,
                    'from_date' => '2026-11-01',
                    'to_date' => '2026-11-30',
                    'quantity' => 10,
                    'days' => 30,
                    'days_qty' => 300,
                    'rate' => 3.33,
                    'amt' => 1000,
                    'total_amt' => 1000,
                ],
            ],
        ]);

        $igstInvoice = BillingInvoice::latest('id')->first();
        $this->assertNotNull($igstInvoice);
        $igstPostResponse->assertRedirect(route('admin.billing.show', $igstInvoice));
        $this->assertFalse((bool) $igstInvoice->cgst_enabled);
        $this->assertFalse((bool) $igstInvoice->sgst_enabled);
        $this->assertTrue((bool) $igstInvoice->igst_enabled);
        $this->assertSame('180.00', number_format((float) $igstInvoice->igst_amt, 2, '.', ''));
        $this->assertSame('0.00', number_format((float) $igstInvoice->cgst_amt, 2, '.', ''));
        $this->assertSame('0.00', number_format((float) $igstInvoice->sgst_amt, 2, '.', ''));
    }

    public function test_billing_pdf_extends_column_borders_to_footer_on_last_page(): void
    {
        $invoice = BillingInvoice::create([
            'bill_no' => 'SSHB-PDF-1',
            'date' => '2026-12-01',
            'client_id' => $this->client->id,
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-31',
            'godown' => $this->godown->name,
            'total_hire_amt' => 148180.00,
            'taxable_amt' => 148180.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9,
            'cgst_amt' => 13336.20,
            'sgst_enabled' => true,
            'sgst_percent' => 9,
            'sgst_amt' => 13336.20,
            'net_amt' => 174852.40,
            'status' => 'Active',
        ]);

        BillingInvoiceItem::create([
            'billing_invoice_id' => $invoice->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => 'INDUSTRIAL COMPONENT TYPE-9',
            'from_date' => '2026-12-01',
            'to_date' => '2026-12-31',
            'quantity' => 10,
            'days' => 31,
            'days_qty' => 310,
            'rate' => 478.00,
            'amt' => 148180.00,
            'total_amt' => 148180.00,
        ]);

        $pdfResponse = $this->actingAs($this->user)->get(route('admin.billing.pdf', $invoice));
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('content-type'));

        $html = view('admin.pdf.billing-invoice', [
            'billing' => $invoice->load(['client', 'godownModel', 'items.item']),
            'totalQty' => 10.0,
            'totalQtyInWords' => 'Ten Only',
            'netAmountInWords' => 'One Lakh Seventy Four Thousand Eight Hundred Fifty Two Only',
            'clientStateCode' => '24',
            'qrCodeDataUri' => app(QrCodeGenerator::class)->toDataUri('test'),
            'preparedItems' => [[
                'item_name' => 'INDUSTRIAL COMPONENT TYPE-9',
                'sac_no' => '997313',
                'slabs' => [[
                    'label' => '10',
                    'period' => '01 Dec - 31 Dec',
                    'days' => 31,
                    'number' => 310,
                ]],
                'total_number' => 310,
                'rate' => 478.00,
                'amount' => 148180.00,
                'closing_qty' => 10,
                'units' => 3.6,
            ]],
            'balanceQtyText' => 'INDUSTRIAL COMPONENT TYPE-9 - 10',
            'pages' => [[
                'items' => [[
                    'item_name' => 'INDUSTRIAL COMPONENT TYPE-9',
                    'sac_no' => '997313',
                    'slabs' => [[
                        'label' => '10',
                        'period' => '01 Dec - 31 Dec',
                        'days' => 31,
                        'number' => 310,
                    ]],
                    'total_number' => 310,
                    'rate' => 478.00,
                    'amount' => 148180.00,
                    'closing_qty' => 10,
                    'units' => 3.6,
                ]],
                'show_footer' => true,
            ]],
        ])->render();

        $this->assertStringContainsString('<div class="col-guide-layer">', $html);
        $this->assertStringContainsString('border-top: 1.2px solid #000;', $html);
    }

    public function test_client_receives_endpoint_lists_non_cancelled_receive_vouchers_for_billing(): void
    {
        $activeReceive = ClientReceive::create([
            'receive_no' => 'SHR-BILL-01',
            'date' => '2026-11-15',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'against_challan_no' => 'SHI-BILL-01',
            'work_order_no' => 'WO-BILL-01',
            'total_quantity' => 20,
            'total_breakage_amt' => 150,
            'total_repair_amt' => 75,
            'status' => 'Received',
        ]);
        ClientReceiveItem::create([
            'client_receive_id' => $activeReceive->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 20,
            'rate' => 12.50,
        ]);

        ClientReceive::create([
            'receive_no' => 'SHR-BILL-CANCELLED',
            'date' => '2026-11-16',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'total_quantity' => 10,
            'status' => 'Cancelled',
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.billing.client-receives', $this->client));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'receives')
            ->assertJsonPath('receives.0.receive_no', 'SHR-BILL-01')
            ->assertJsonPath('receives.0.against_challan_no', 'SHI-BILL-01')
            ->assertJsonPath('receives.0.items.0.item_code', $this->item->item_code);
        $this->assertEquals(20.0, $response->json('receives.0.total_quantity'));
    }

    public function test_generate_from_receive_calculates_exact_days_wise_items_and_charges(): void
    {
        $issue = ClientIssue::create([
            'issue_no' => 'SHI-REC-BILL-01',
            'date' => '2026-11-01',
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'work_order_no' => 'WO-REC-01',
            'total_quantity' => 50,
            'status' => 'Dispatched',
        ]);
        ClientIssueItem::create([
            'client_issue_id' => $issue->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 50,
            'rate' => 10.00,
        ]);

        $receive = ClientReceive::create([
            'receive_no' => 'SHR-REC-BILL-01',
            'date' => '2026-11-15',
            'client_id' => $this->client->id,
            'billing_code' => 'BC-REC',
            'godown' => $this->godown->name,
            'site_address' => 'Site Receive Billing',
            'billing_address' => 'HQ Receive Billing',
            'against_challan_no' => 'SHI-REC-BILL-01',
            'total_quantity' => 20,
            'total_breakage_amt' => 150.00,
            'total_repair_amt' => 75.00,
            'loss_charges' => 50.00,
            'cartage' => 300.00,
            'loading' => 100.00,
            'unloading' => 50.00,
            'status' => 'Received',
        ]);
        ClientReceiveItem::create([
            'client_receive_id' => $receive->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'quantity' => 20,
            'rate' => 0,
        ]);

        // Nov 1 to Nov 15 inclusive = 15 days; 20 qty * 15 days = 300 days_qty; 300 * 10 = 3000.00
        $response = $this->actingAs($this->user)->getJson(route('admin.billing.generate-from-receive', $receive));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('from_date', '2026-11-01')
            ->assertJsonPath('to_date', '2026-11-15')
            ->assertJsonPath('days', 15)
            ->assertJsonPath('work_order_no', 'WO-REC-01')
            ->assertJsonPath('receive.receive_no', 'SHR-REC-BILL-01')
            ->assertJsonPath('items.0.item_id', $this->item->id)
            ->assertJsonPath('items.0.days', 15);

        $this->assertEquals(20.0, $response->json('items.0.quantity'));
        $this->assertEquals(300.0, $response->json('items.0.days_qty'));
        $this->assertEquals(10.0, $response->json('items.0.rate'));
        $this->assertEquals(3000.0, $response->json('items.0.total_amt'));
        $this->assertEquals(150.0, $response->json('suggested_charges.breakage'));
        $this->assertEquals(75.0, $response->json('suggested_charges.repair'));
        $this->assertEquals(50.0, $response->json('suggested_charges.loss'));
        $this->assertEquals(300.0, $response->json('suggested_charges.cartage'));
        $this->assertEquals(100.0, $response->json('suggested_charges.loading'));
        $this->assertEquals(50.0, $response->json('suggested_charges.unloading'));

        // Verify Billing Create page renders the modal and supports ?receive_id=...
        $createPage = $this->actingAs($this->user)->get(route('admin.billing.create', ['receive_id' => $receive->id]));
        $createPage->assertOk()
            ->assertSee('Generate From Receive Voucher')
            ->assertSee('receiveBillingModal')
            ->assertSee("loadBillFromReceiveVoucher({$receive->id})", false);
    }
}
