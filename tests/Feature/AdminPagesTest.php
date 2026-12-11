<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\BillingNote;
use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\ItemGodownStock;
use App\Models\Quotation;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::factory()->create();
        $this->admin->assignRole($role);
    }

    public function test_admin_pages_render_cleanly_with_empty_database(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.dashboard.alias'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.inventory'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.orders'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.customers'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.profile'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.settings'))->assertRedirect(route('admin.profile'));
        $this->actingAs($this->admin)->get(route('admin.roles'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.activity-log'))->assertOk();

        $this->actingAs($this->admin)
            ->get(route('admin.orders.pdf.download', 'SO-2026-0042'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->admin)
            ->get(route('admin.orders.pdf.stream', 'SO-2026-0042'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $export = $this->actingAs($this->admin)->get(route('admin.activity-log.export'));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('Content-Type'));
    }

    public function test_dashboard_metrics_and_activity_log_filters_work_with_live_data(): void
    {
        $client = clients::factory()->create(['name' => 'Dashboard Metric Client']);
        $godown = Godown::factory()->create(['name' => 'Alpha Yard', 'code' => 'ALP-01', 'city' => 'Surat', 'is_active' => true]);
        $item = Item::factory()->create(['name' => 'Low Steel Prop', 'item_code' => 'LSP-001', 'current_stock' => 15, 'reorder_level' => 25, 'is_active' => true]);

        WorkOrder::factory()->create([
            'work_order_no' => 'WO-LIVE-901',
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'status' => 'Completed',
        ]);
        ClientIssue::factory()->create([
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'date' => now()->startOfYear()->addMonths(1)->toDateString(),
            'total_quantity' => 45,
            'status' => 'Dispatched',
        ]);
        ClientIssue::factory()->create([
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'date' => now()->startOfYear()->addMonths(1)->toDateString(),
            'total_quantity' => 999,
            'status' => 'Cancelled',
        ]);
        ClientReceive::factory()->create([
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'date' => now()->startOfYear()->addMonths(2)->toDateString(),
            'total_quantity' => 30,
            'status' => 'Received',
        ]);
        $invoice = BillingInvoice::factory()->create([
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'date' => now()->startOfYear()->addMonths(2)->toDateString(),
            'net_amt' => 5500.00,
            'status' => 'Active',
        ]);
        Quotation::factory()->create([
            'quotation_no' => 'QT-LIVE-77',
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'grand_total' => 12340.00,
            'status' => 'Approved',
        ]);
        BillingNote::factory()->create([
            'billing_invoice_id' => $invoice->id,
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'note_type' => 'Credit Note',
            'net_amt' => 400.00,
            'status' => 'Active',
        ]);

        activity()->causedBy($this->admin)->performedOn($item)->log('Dashboard test audit event');

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('5,500.00')
            ->assertSee('Dashboard Metric Client')
            ->assertSee('WO-LIVE-901')
            ->assertSee('Completed')
            ->assertSee('Alpha Yard')
            ->assertSee('ALP-01')
            ->assertSee('Low Steel Prop')
            ->assertSee('QT-LIVE-77')
            ->assertViewHas('chartData', function (array $chartData) {
                return $chartData['issued'][1] === 45.0
                    && $chartData['returned'][2] === 30.0
                    && $chartData['billing'][2] === 5500.0
                    && $chartData['year_issued_total'] === 45.0
                    && $chartData['year_returned_total'] === 30.0
                    && $chartData['year_billing_total'] === 5500.0;
            })
            ->assertViewHas('godownChartData', function (array $godownChartData) {
                return $godownChartData['mode'] === 'operations'
                    && $godownChartData['has_data'] === true
                    && $godownChartData['values'][0] === 3.0;
            });

        // When godown stock records exist, doughnut chart switches dynamically to stock mode
        ItemGodownStock::create([
            'item_id' => $item->id,
            'godown_id' => $godown->id,
            'current_stock' => 15,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('godownChartData', function (array $godownChartData) {
                return $godownChartData['mode'] === 'stock'
                    && $godownChartData['unit'] === 'PCS'
                    && $godownChartData['values'][0] === 15.0;
            });

        $this->actingAs($this->admin)
            ->get(route('admin.activity-log', ['search' => 'Dashboard test audit event']))
            ->assertOk()
            ->assertSee('Dashboard test audit event');
    }

    public function test_dashboard_year_filter_loads_historical_graph_data(): void
    {
        $client = clients::factory()->create();
        $godown = Godown::factory()->create(['is_active' => true]);

        ClientIssue::factory()->create([
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'date' => '2020-07-15',
            'total_quantity' => 88,
            'status' => 'Dispatched',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard', ['year' => 2020]))
            ->assertOk()
            ->assertSee('Material Dispatch &amp; Return Analytics (2020)', false)
            ->assertViewHas('selectedYear', 2020)
            ->assertViewHas('availableYears', fn (array $years) => in_array(2020, $years, true))
            ->assertViewHas('chartData', function (array $chartData) {
                return $chartData['year'] === 2020
                    && $chartData['issued'][6] === 88.0
                    && $chartData['year_issued_total'] === 88.0;
            });
    }
}
