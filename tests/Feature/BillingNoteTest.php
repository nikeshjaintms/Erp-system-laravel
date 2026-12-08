<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\BillingInvoiceItem;
use App\Models\BillingNote;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BillingNoteTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected clients $client;

    protected Godown $godown;

    protected Item $item;

    protected BillingInvoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');

        $this->client = clients::create([
            'name' => 'Apex Infra Projects Pvt Ltd',
            'phone' => '9876543210',
            'email' => 'apex@example.com',
            'gst_number' => '24ABCDE1234F1Z5',
            'permanent_address' => 'CG Road, Ahmedabad',
            'site_address' => 'Sanand Industrial Estate, Gujarat',
        ]);

        $this->godown = Godown::factory()->create([
            'name' => 'Ahmedabad Main Godown',
        ]);

        $this->item = Item::factory()->create([
            'item_code' => 'SH-PROP-01',
            'name' => 'Acrow Prop 3M',
            'unit' => 'Nos',
            'is_active' => true,
        ]);

        $this->invoice = BillingInvoice::create([
            'bill_no' => 'INV-0001',
            'date' => '2026-12-01',
            'client_id' => $this->client->id,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'tax_category' => 'GST 18%',
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'site_address' => $this->client->site_address,
            'billing_address' => $this->client->permanent_address,
            'hire_charges_before_discount' => 1000.00,
            'total_hire_amt' => 1000.00,
            'taxable_amt' => 1000.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9.00,
            'cgst_amt' => 90.00,
            'sgst_enabled' => true,
            'sgst_percent' => 9.00,
            'sgst_amt' => 90.00,
            'igst_enabled' => false,
            'igst_percent' => 0.00,
            'igst_amt' => 0.00,
            'round_off_enabled' => false,
            'round_off_amt' => 0.00,
            'net_amt' => 1180.00,
            'status' => 'Active',
            'created_by' => $this->user->id,
        ]);

        BillingInvoiceItem::create([
            'billing_invoice_id' => $this->invoice->id,
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'from_date' => '2026-11-01',
            'to_date' => '2026-11-30',
            'quantity' => 10,
            'days' => 10,
            'days_qty' => 100,
            'rate' => 10.00,
            'amt' => 1000.00,
            'total_amt' => 1000.00,
        ]);
    }

    public function test_index_and_datatables_ajax_listing_and_type_filtering(): void
    {
        BillingNote::create([
            'note_no' => 'CN-00001',
            'note_type' => 'Credit Note',
            'date' => '2026-12-05',
            'billing_invoice_id' => $this->invoice->id,
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'reason' => 'Rate Difference',
            'subtotal_amt' => 100.00,
            'net_amt' => 118.00,
            'status' => 'Active',
            'created_by' => $this->user->id,
        ]);

        BillingNote::create([
            'note_no' => 'DN-00001',
            'note_type' => 'Debit Note',
            'date' => '2026-12-06',
            'billing_invoice_id' => $this->invoice->id,
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'reason' => 'Extra Days Billed',
            'subtotal_amt' => 200.00,
            'net_amt' => 236.00,
            'status' => 'Active',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('admin.billing-notes.index'))
            ->assertOk()
            ->assertSee('Credit & Debit Notes');

        // Dedicated Credit Notes HTML page
        $this->actingAs($this->user)
            ->get(route('admin.credit-notes.index'))
            ->assertOk()
            ->assertSee('Credit Notes Register')
            ->assertSee('New Credit Note');

        // Dedicated Debit Notes HTML page
        $this->actingAs($this->user)
            ->get(route('admin.debit-notes.index'))
            ->assertOk()
            ->assertSee('Debit Notes Register')
            ->assertSee('New Debit Note');

        $ajaxCredit = $this->actingAs($this->user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.billing-notes.index', ['note_type' => 'Credit Note']))
            ->assertOk();

        $ajaxCredit->assertJsonPath('recordsFiltered', 1);
        $this->assertStringContainsString('CN-00001', $ajaxCredit->json('data.0.note_no'));

        $creditPageAjax = $this->actingAs($this->user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.credit-notes.index'))
            ->assertOk();

        $creditPageAjax->assertJsonPath('recordsTotal', 1);
        $this->assertStringContainsString('CN-00001', $creditPageAjax->json('data.0.note_no'));

        $debitPageAjax = $this->actingAs($this->user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.debit-notes.index'))
            ->assertOk();

        $debitPageAjax->assertJsonPath('recordsTotal', 1);
        $this->assertStringContainsString('DN-00001', $debitPageAjax->json('data.0.note_no'));
    }

    public function test_create_and_invoice_details_endpoint_return_invoice_items_and_remaining_balance(): void
    {
        BillingNote::create([
            'note_no' => 'CN-00001',
            'note_type' => 'Credit Note',
            'date' => '2026-12-05',
            'billing_invoice_id' => $this->invoice->id,
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'reason' => 'Discount Adjustment',
            'subtotal_amt' => 100.00,
            'net_amt' => 118.00,
            'status' => 'Active',
        ]);

        $this->actingAs($this->user)
            ->get(route('admin.billing-notes.create', ['invoice_id' => $this->invoice->id, 'type' => 'Debit Note']))
            ->assertOk()
            ->assertSee('DN-00001')
            ->assertSee('INV-0001');

        $this->actingAs($this->user)
            ->get(route('admin.credit-notes.create', ['invoice_id' => $this->invoice->id]))
            ->assertOk()
            ->assertSee('New Credit Note')
            ->assertSee('Reduces Invoice');

        $this->actingAs($this->user)
            ->get(route('admin.debit-notes.create', ['invoice_id' => $this->invoice->id]))
            ->assertOk()
            ->assertSee('New Debit Note')
            ->assertSee('Adds to Invoice');

        $this->actingAs($this->user)
            ->getJson(route('admin.billing-notes.invoice-details', $this->invoice))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('invoice.bill_no', 'INV-0001')
            ->assertJsonPath('invoice.remaining_creditable_amt', 1062)
            ->assertJsonCount(1, 'invoice.items')
            ->assertJsonPath('invoice.items.0.item_code', 'SH-PROP-01');
    }

    public function test_can_create_credit_note_and_debit_note_against_active_invoice(): void
    {
        $creditResponse = $this->actingAs($this->user)
            ->post(route('admin.billing-notes.store'), [
                'note_type' => 'Credit Note',
                'date' => '2026-12-07',
                'billing_invoice_id' => $this->invoice->id,
                'reason' => 'Damaged Return Discount',
                'tax_category' => 'GST 18%',
                'cgst_enabled' => 1,
                'cgst_percent' => 9,
                'sgst_enabled' => 1,
                'sgst_percent' => 9,
                'igst_enabled' => 0,
                'round_off_enabled' => 0,
                'narration' => 'Issued against partial rebate',
                'items' => [
                    [
                        'item_id' => $this->item->id,
                        'item_code' => $this->item->item_code,
                        'item_name' => $this->item->name,
                        'sac_no' => '997313',
                        'quantity' => 5,
                        'days' => 10,
                        'rate' => 4,
                        'description' => 'Rate difference ₹4/day',
                    ],
                ],
            ]);

        $creditNote = BillingNote::where('note_type', 'Credit Note')->firstOrFail();
        $creditResponse->assertRedirect(route('admin.billing-notes.show', $creditNote));

        $this->assertEquals('CN-00001', $creditNote->note_no);
        $this->assertEquals('200.00', $creditNote->subtotal_amt);
        $this->assertEquals('18.00', $creditNote->cgst_amt);
        $this->assertEquals('18.00', $creditNote->sgst_amt);
        $this->assertEquals('236.00', $creditNote->net_amt);
        $this->assertCount(1, $creditNote->items);

        $debitResponse = $this->actingAs($this->user)
            ->post(route('admin.billing-notes.store'), [
                'note_type' => 'Debit Note',
                'date' => '2026-12-07',
                'billing_invoice_id' => $this->invoice->id,
                'reason' => 'Additional Freight / Hire',
                'tax_category' => 'IGST 18%',
                'cgst_enabled' => 0,
                'sgst_enabled' => 0,
                'igst_enabled' => 1,
                'igst_percent' => 18,
                'round_off_enabled' => 0,
                'items' => [
                    [
                        'item_id' => $this->item->id,
                        'item_code' => $this->item->item_code,
                        'item_name' => $this->item->name,
                        'sac_no' => '997313',
                        'quantity' => 1,
                        'days' => 1,
                        'rate' => 100,
                    ],
                ],
            ]);

        $debitNote = BillingNote::where('note_type', 'Debit Note')->firstOrFail();
        $debitResponse->assertRedirect(route('admin.billing-notes.show', $debitNote));

        $this->assertEquals('DN-00001', $debitNote->note_no);
        $this->assertEquals('100.00', $debitNote->subtotal_amt);
        $this->assertEquals('18.00', $debitNote->igst_amt);
        $this->assertEquals('118.00', $debitNote->net_amt);

        // Invoice show page shows linked notes and adjusted net payable: 1180 + 118 - 236 = 1062.00
        $this->actingAs($this->user)
            ->get(route('admin.billing.show', $this->invoice))
            ->assertOk()
            ->assertSee('CN-00001')
            ->assertSee('DN-00001')
            ->assertSee('Adjusted Net Payable')
            ->assertSee('1,062.00');
    }

    public function test_credit_note_cannot_exceed_remaining_creditable_balance_or_target_cancelled_invoice(): void
    {
        $overCredit = $this->actingAs($this->user)
            ->post(route('admin.billing-notes.store'), [
                'note_type' => 'Credit Note',
                'date' => '2026-12-07',
                'billing_invoice_id' => $this->invoice->id,
                'reason' => 'Over Credit Attempt',
                'cgst_enabled' => 1,
                'cgst_percent' => 9,
                'sgst_enabled' => 1,
                'sgst_percent' => 9,
                'items' => [
                    [
                        'item_id' => $this->item->id,
                        'item_code' => $this->item->item_code,
                        'item_name' => $this->item->name,
                        'quantity' => 10,
                        'days' => 10,
                        'rate' => 15, // 1500 + GST > 1180
                    ],
                ],
            ]);

        $overCredit->assertSessionHasErrors('net_amt');
        $this->assertEquals(0, BillingNote::count());

        $this->invoice->update(['status' => 'Cancelled']);

        $cancelledResp = $this->actingAs($this->user)
            ->post(route('admin.billing-notes.store'), [
                'note_type' => 'Debit Note',
                'date' => '2026-12-07',
                'billing_invoice_id' => $this->invoice->id,
                'reason' => 'Against Cancelled Invoice',
                'items' => [
                    [
                        'item_id' => $this->item->id,
                        'item_code' => $this->item->item_code,
                        'item_name' => $this->item->name,
                        'quantity' => 1,
                        'days' => 1,
                        'rate' => 50,
                    ],
                ],
            ]);

        $cancelledResp->assertSessionHasErrors('billing_invoice_id');
        $this->assertEquals(0, BillingNote::count());
    }

    public function test_show_pdf_cancel_uncancel_and_delete_billing_note(): void
    {
        $note = BillingNote::create([
            'note_no' => 'CN-00001',
            'note_type' => 'Credit Note',
            'date' => '2026-12-07',
            'billing_invoice_id' => $this->invoice->id,
            'client_id' => $this->client->id,
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'billing_address' => $this->client->permanent_address,
            'site_address' => $this->client->site_address,
            'reason' => 'Qty Shortage',
            'tax_category' => 'GST 18%',
            'subtotal_amt' => 100.00,
            'cgst_enabled' => true,
            'cgst_percent' => 9.00,
            'cgst_amt' => 9.00,
            'sgst_enabled' => true,
            'sgst_percent' => 9.00,
            'sgst_amt' => 9.00,
            'net_amt' => 118.00,
            'status' => 'Active',
            'created_by' => $this->user->id,
        ]);

        $note->items()->create([
            'item_id' => $this->item->id,
            'item_code' => $this->item->item_code,
            'item_name' => $this->item->name,
            'sac_no' => '997313',
            'quantity' => 2,
            'days' => 5,
            'rate' => 10,
            'amount' => 100,
        ]);

        $this->actingAs($this->user)
            ->get(route('admin.billing-notes.show', $note))
            ->assertOk()
            ->assertSee('CN-00001')
            ->assertSee('24ABCDE1234F1Z5')
            ->assertSee('INV-0001');

        $pdfResponse = $this->actingAs($this->user)
            ->get(route('admin.billing-notes.pdf', $note));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        $this->actingAs($this->user)
            ->post(route('admin.billing-notes.cancel', $note))
            ->assertRedirect();
        $this->assertEquals('Cancelled', $note->fresh()->status);

        $this->actingAs($this->user)
            ->post(route('admin.billing-notes.uncancel', $note))
            ->assertRedirect();
        $this->assertEquals('Active', $note->fresh()->status);

        $this->actingAs($this->user)
            ->delete(route('admin.billing-notes.destroy', $note))
            ->assertRedirect(route('admin.credit-notes.index'));
        $this->assertDatabaseMissing('billing_notes', ['id' => $note->id]);
    }
}
