<?php

namespace Tests\Feature;

use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class QuotationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected clients $client;

    protected Godown $godown;

    protected Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');

        $this->client = clients::create([
            'name' => 'BUILD-BLUE DESIGN CONSTRUCTION',
            'phone' => '9876543210',
            'email' => 'buildblue@example.com',
            'gst_number' => '24AABCB1234F1Z5',
            'permanent_address' => 'Surat, Gujarat',
            'site_address' => 'Ankleshwar Site',
        ]);

        $this->godown = Godown::create([
            'name' => 'SUMIT SHUTTERING STORE(GJ)',
            'code' => 'SSS-GJ',
            'city' => 'Bharuch',
            'address' => 'Plot No-2, Anant Industrial, Taluka - Ankleshwar, Vill - Naugama, Distt-Bharuch, Gujarat-393001',
            'contact_number' => '9899272586/7065023600',
            'is_active' => true,
        ]);

        $this->item = Item::create([
            'item_code' => 'LDG-915',
            'name' => 'Ledger 915MM',
            'unit' => 'PCS',
            'unit_price' => 0.30,
            'current_stock' => 500,
            'is_active' => true,
        ]);
    }

    public function test_quotation_index_page_and_ajax_work(): void
    {
        Quotation::create([
            'quotation_no' => 'SSS00076',
            'date' => '2026-11-23',
            'client_id' => $this->client->id,
            'contractor_name' => $this->client->name,
            'total_rental_amt' => 556.50,
            'total_security_amt' => 0.00,
            'total_weight' => 227.95,
            'gst_rate' => 18.00,
            'gst_amount' => 100.17,
            'grand_total' => 656.67,
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.quotations.index'));
        $response->assertOk();
        $response->assertViewIs('admin.quotations.index');
        $response->assertSee('Shuttering Quotations Register');

        $ajax = $this->actingAs($this->user)->getJson(route('admin.quotations.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);
        $ajax->assertOk();
        $ajax->assertJsonFragment([
            'quotation_no' => 'SSS00076',
            'contractor_name' => 'BUILD-BLUE DESIGN CONSTRUCTION',
        ]);
    }

    public function test_quotation_create_and_store_calculates_rental_security_weight_and_gst(): void
    {
        $createResp = $this->actingAs($this->user)->get(route('admin.quotations.create'));
        $createResp->assertOk();
        $createResp->assertSee('SSS00001');

        $payload = [
            'quotation_no' => 'SSS00076',
            'date' => '2026-11-23',
            'valid_until' => '2026-12-23',
            'client_id' => $this->client->id,
            'contractor_name' => 'BUILD-BLUE DESIGN CONSTRUCTION',
            'godown' => $this->godown->name,
            'gst_rate' => 18,
            'items' => [
                [
                    'item_id' => $this->item->id,
                    'item_code' => 'LDG-915',
                    'item_name' => 'Ledger 915MM',
                    'quantity' => 1,
                    'rate_rpd' => 0.30,
                    'loss_charge' => 0,
                    'days' => 30,
                    'security_amt' => 0,
                    'weight' => 3.20,
                ],
                [
                    'item_name' => 'ACRO SPAN',
                    'quantity' => 2,
                    'rate_rpd' => 4.00,
                    'loss_charge' => 50,
                    'days' => 30,
                    'security_amt' => 100.00,
                    'weight' => 40.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->user)->post(route('admin.quotations.store'), $payload);
        $quotation = Quotation::where('quotation_no', 'SSS00076')->firstOrFail();

        $response->assertRedirect(route('admin.quotations.show', $quotation));

        // Rental = (1*0.30*30) + (2*4.00*30) = 9.00 + 240.00 = 249.00
        // GST @ 18% = 44.82, Grand Total = 293.82
        // Security = 100.00, Total Weight = 3.20 + 80.00 = 83.20
        $this->assertEquals(249.00, (float) $quotation->total_rental_amt);
        $this->assertEquals(44.82, (float) $quotation->gst_amount);
        $this->assertEquals(293.82, (float) $quotation->grand_total);
        $this->assertEquals(100.00, (float) $quotation->total_security_amt);
        $this->assertEquals(83.20, (float) $quotation->total_weight);

        $this->assertDatabaseHas('quotation_items', [
            'quotation_id' => $quotation->id,
            'item_name' => 'Ledger 915MM',
            'rental_amt' => 9.00,
            'total_weight' => 3.20,
        ]);
        $this->assertDatabaseHas('quotation_items', [
            'quotation_id' => $quotation->id,
            'item_name' => 'ACRO SPAN',
            'rental_amt' => 240.00,
            'security_amt' => 100.00,
            'total_weight' => 80.00,
        ]);
    }

    public function test_quotation_show_edit_update_status_and_destroy(): void
    {
        $quotation = Quotation::create([
            'quotation_no' => 'SSS00080',
            'date' => '2026-12-01',
            'contractor_name' => 'Alpha Builders',
            'godown' => $this->godown->name,
            'gst_rate' => 18,
            'status' => 'Pending',
        ]);

        QuotationItem::create([
            'quotation_id' => $quotation->id,
            'item_name' => 'PROP-2*3',
            'quantity' => 5,
            'rate_rpd' => 1.30,
            'loss_charge' => 0,
            'days' => 30,
            'rental_amt' => 195.00,
            'security_amt' => 0,
            'weight' => 21.00,
            'total_weight' => 105.00,
        ]);

        $this->actingAs($this->user)->get(route('admin.quotations.show', $quotation))
            ->assertOk()
            ->assertSee('SSS00080')
            ->assertSee('Alpha Builders');

        $this->actingAs($this->user)->get(route('admin.quotations.edit', $quotation))
            ->assertOk()
            ->assertSee('PROP-2*3');

        $this->actingAs($this->user)->put(route('admin.quotations.update', $quotation), [
            'quotation_no' => 'SSS00080',
            'date' => '2026-12-01',
            'contractor_name' => 'Alpha Builders Pvt Ltd',
            'gst_rate' => 18,
            'items' => [
                [
                    'item_name' => 'PROP-2*3',
                    'quantity' => 10,
                    'rate_rpd' => 1.30,
                    'loss_charge' => 0,
                    'days' => 30,
                    'security_amt' => 0,
                    'weight' => 21.00,
                ],
            ],
        ])->assertRedirect(route('admin.quotations.show', $quotation));

        $quotation->refresh();
        $this->assertEquals('Alpha Builders Pvt Ltd', $quotation->contractor_name);
        $this->assertEquals(390.00, (float) $quotation->total_rental_amt);
        $this->assertEquals(460.20, (float) $quotation->grand_total);

        // Approve -> Cancel -> Restore -> Delete
        $this->actingAs($this->user)->post(route('admin.quotations.approve', $quotation))->assertRedirect();
        $this->assertEquals('Approved', $quotation->fresh()->status);

        $this->actingAs($this->user)->post(route('admin.quotations.cancel', $quotation))->assertRedirect(route('admin.quotations.index'));
        $this->assertEquals('Cancelled', $quotation->fresh()->status);

        $this->actingAs($this->user)->post(route('admin.quotations.activate', $quotation))->assertRedirect();
        $this->assertEquals('Pending', $quotation->fresh()->status);

        $this->actingAs($this->user)->delete(route('admin.quotations.destroy', $quotation))->assertRedirect(route('admin.quotations.index'));
        $this->assertDatabaseMissing('quotations', ['id' => $quotation->id]);
    }

    public function test_quotation_pdf_renders_shuttering_quotation_format_and_paginates(): void
    {
        $quotation = Quotation::create([
            'quotation_no' => 'SSS00076',
            'date' => '2026-11-23',
            'contractor_name' => 'BUILD-BLUE DESIGN CONSTRUCTION',
            'godown' => $this->godown->name,
            'godown_id' => $this->godown->id,
            'total_rental_amt' => 556.50,
            'total_security_amt' => 0.00,
            'total_weight' => 227.95,
            'gst_rate' => 18.00,
            'gst_amount' => 100.17,
            'grand_total' => 656.67,
            'status' => 'Pending',
        ]);

        for ($i = 1; $i <= 22; $i++) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_name' => "STANDARD ITEM {$i} WITH CUPS",
                'quantity' => 1,
                'rate_rpd' => 0.50,
                'loss_charge' => 0,
                'days' => 30,
                'rental_amt' => 15.00,
                'security_amt' => 0,
                'weight' => 5.00,
                'total_weight' => 5.00,
            ]);
        }

        $pdfResponse = $this->actingAs($this->user)->get(route('admin.quotations.pdf', ['quotation' => $quotation, 'stream' => 1]));
        $pdfResponse->assertOk();
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));

        $html = view('admin.pdf.quotation', [
            'quotation' => $quotation->load(['godownModel', 'items']),
            'pages' => [
                ['items' => [['sno' => 1, 'item' => $quotation->items->first(), 'lines' => 1.85]], 'show_footer' => false],
                ['items' => [['sno' => 22, 'item' => $quotation->items->last(), 'lines' => 1.85]], 'show_footer' => true],
            ],
            'termsLines' => Quotation::defaultTermsList(),
        ])->render();

        $this->assertStringContainsString('SUMIT SHUTTERING STORE', $html);
        $this->assertStringContainsString('Shuttering Quotation', $html);
        $this->assertStringContainsString('Name of Contractor', $html);
        $this->assertStringContainsString('SSS00076', $html);
        $this->assertStringContainsString('BUILD-BLUE DESIGN CONSTRUCTION', $html);
        $this->assertStringContainsString('Rate<br>(RPD)', $html);
        $this->assertStringContainsString('TERMS &amp; CONDITIONS:', $html);
        $this->assertStringContainsString('Through its Director (Builder/Developer/Organizer/Owner)', $html);
        $this->assertStringContainsString('Page 1 of 2', $html);
        $this->assertStringContainsString('Page 2 of 2', $html);
    }

    public function test_quotation_validation_requires_contractor_and_items(): void
    {
        $createResp = $this->actingAs($this->user)->get(route('admin.quotations.create'));
        $createResp->assertOk();
        $createResp->assertSee('id="quotationForm" novalidate', false);
        $createResp->assertSee('validateQuotationForm()', false);

        $response = $this->actingAs($this->user)->post(route('admin.quotations.store'), [
            'quotation_no' => '',
            'date' => '',
            'contractor_name' => '',
            'items' => [],
        ]);

        $response->assertSessionHasErrors(['quotation_no', 'date', 'contractor_name', 'items']);

        $rowValidationResponse = $this->actingAs($this->user)->post(route('admin.quotations.store'), [
            'quotation_no' => 'SSS00999',
            'date' => '2026-12-05',
            'valid_until' => '2026-12-01', // before quotation date
            'contractor_name' => 'Test Contractor',
            'gst_rate' => 150, // > 100
            'items' => [
                [
                    'item_name' => '',
                    'quantity' => 0,
                    'rate_rpd' => 5,
                    'days' => 0,
                ],
            ],
        ]);

        $rowValidationResponse->assertSessionHasErrors([
            'valid_until',
            'gst_rate',
            'items.0.item_name',
            'items.0.quantity',
            'items.0.days',
        ]);
    }
}
