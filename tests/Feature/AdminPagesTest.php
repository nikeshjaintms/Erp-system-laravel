<?php

namespace Tests\Feature;

use App\Models\BillingInvoice;
use App\Models\ClientIssue;
use App\Models\ClientReceive;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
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
        $this->actingAs($this->admin)->get(route('admin.settings'))->assertOk();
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
        $godown = Godown::factory()->create(['is_active' => true]);
        $item = Item::factory()->create(['current_stock' => 250]);

        WorkOrder::factory()->create(['client_id' => $client->id, 'godown_id' => $godown->id, 'status' => 'Active']);
        ClientIssue::factory()->create(['client_id' => $client->id, 'godown_id' => $godown->id]);
        ClientReceive::factory()->create(['client_id' => $client->id, 'godown_id' => $godown->id]);
        BillingInvoice::factory()->create(['client_id' => $client->id, 'godown_id' => $godown->id, 'net_amt' => 5500.00, 'status' => 'Active']);

        activity()->causedBy($this->admin)->performedOn($item)->log('Dashboard test audit event');

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('5,500.00')
            ->assertSee('Dashboard Metric Client');

        $this->actingAs($this->admin)
            ->get(route('admin.activity-log', ['search' => 'Dashboard test audit event']))
            ->assertOk()
            ->assertSee('Dashboard test audit event');
    }
}
