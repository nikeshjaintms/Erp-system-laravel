<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\ClientIssue;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::findOrCreate('Super Admin', 'web');
        $this->superAdmin = User::factory()->create([
            'email' => 'security-admin@example.com',
            'password' => Hash::make('StrongPass@123'),
            'status' => UserStatus::ACTIVE,
        ]);
        $this->superAdmin->assignRole($role);
    }

    public function test_inactive_and_suspended_users_cannot_login_or_stay_logged_in(): void
    {
        $inactive = User::factory()->inactive()->create([
            'email' => 'inactive@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $suspended = User::factory()->suspended()->create([
            'email' => 'suspended@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->from(route('login'))
            ->post(route('login.post'), [
                'email' => 'inactive@example.com',
                'password' => 'secret123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->from(route('login'))
            ->post(route('login.post'), [
                'email' => 'suspended@example.com',
                'password' => 'secret123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Mid-session deactivation logs the user out cleanly
        $activeUser = User::factory()->create(['status' => UserStatus::ACTIVE]);
        $activeUser->assignRole('Super Admin');
        $activeUser->update(['status' => UserStatus::INACTIVE]);

        $this->actingAs($activeUser)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_unauthenticated_guests_are_redirected_to_login_for_all_admin_routes(): void
    {
        $getRoutes = [
            route('admin.dashboard'),
            route('admin.dashboard.alias'),
            route('admin.inventory'),
            route('admin.items.index'),
            route('admin.items.create'),
            route('admin.godowns.index'),
            route('admin.godowns.create'),
            route('admin.clients.index'),
            route('admin.clients.create'),
            route('admin.stock.index'),
            route('admin.quotations.index'),
            route('admin.quotations.create'),
            route('admin.work-orders.index'),
            route('admin.work-orders.create'),
            route('admin.issue-to-client.index'),
            route('admin.issue-to-client.create'),
            route('admin.receive-from-client.index'),
            route('admin.receive-from-client.create'),
            route('admin.billing.index'),
            route('admin.billing.create'),
            route('admin.billing-notes.index'),
            route('admin.billing-notes.create'),
            route('admin.credit-notes.index'),
            route('admin.credit-notes.create'),
            route('admin.debit-notes.index'),
            route('admin.debit-notes.create'),
            route('admin.users'),
            route('admin.users.export'),
            route('admin.profile'),
            route('admin.settings'),
            route('admin.roles'),
            route('admin.activity-log'),
            route('admin.activity-log.export'),
        ];

        foreach ($getRoutes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_without_permissions_receives_403_on_protected_routes(): void
    {
        Permission::findOrCreate('view-dashboard', 'web');
        $unprivileged = User::factory()->create(['status' => UserStatus::ACTIVE]);

        $routes = [
            route('admin.dashboard'),
            route('admin.items.index'),
            route('admin.godowns.index'),
            route('admin.clients.index'),
            route('admin.stock.index'),
            route('admin.quotations.index'),
            route('admin.work-orders.index'),
            route('admin.issue-to-client.index'),
            route('admin.receive-from-client.index'),
            route('admin.billing.index'),
            route('admin.credit-notes.index'),
            route('admin.debit-notes.index'),
            route('admin.users'),
            route('admin.roles'),
            route('admin.activity-log'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($unprivileged)->get($url)->assertForbidden();
        }
    }

    public function test_invalid_record_ids_return_404_not_500(): void
    {
        $urls = [
            url('/admin/items/999999/edit'),
            url('/admin/godowns/999999/edit'),
            url('/admin/clients/999999/edit'),
            url('/admin/quotations/999999'),
            url('/admin/work-orders/999999'),
            url('/admin/issue-to-client/999999'),
            url('/admin/receive-from-client/999999'),
            url('/admin/billing/999999'),
            url('/admin/billing-notes/999999'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->superAdmin)->get($url)->assertNotFound();
        }
    }

    public function test_sql_injection_and_xss_payloads_in_search_and_inputs_are_safely_handled(): void
    {
        $xssName = '<script>alert("xss")</script> Safe Builders';
        $this->actingAs($this->superAdmin)
            ->post(route('admin.clients.store'), [
                'client_code' => 'CL-XSS-01',
                'name' => $xssName,
                'email' => 'xss@builders.test',
                'phone' => '9876543210',
                'site_address' => '<img src=x onerror=alert(1)>',
            ])
            ->assertRedirect(route('admin.clients.index'));

        $client = clients::where('email', 'xss@builders.test')->firstOrFail();

        $sqliPayload = "' OR '1'='1'; DROP TABLE items; --";

        $this->actingAs($this->superAdmin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.clients.index', ['search' => ['value' => $sqliPayload]]))
            ->assertOk();

        $ajaxSearch = $this->actingAs($this->superAdmin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.clients.index', ['search' => ['value' => 'Safe Builders']]))
            ->assertOk();

        // Output is HTML-escaped in JSON payload (no raw <script> tag)
        $rowHtml = $ajaxSearch->json('data.0.name');
        $this->assertStringNotContainsString('<script>', $rowHtml);
        $this->assertStringContainsString('&lt;script&gt;', $rowHtml);

        $editResp = $this->actingAs($this->superAdmin)->get(route('admin.clients.edit', $client));
        $editResp->assertOk();
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $editResp->getContent());
    }

    public function test_double_submit_and_mid_transaction_rollback_leave_no_partial_data(): void
    {
        $client = clients::factory()->create();
        $godown = Godown::factory()->create();
        $item1 = Item::factory()->create(['current_stock' => 50, 'is_active' => true]);
        $item2 = Item::factory()->create(['current_stock' => 2, 'is_active' => true]);

        // Multi-item issue where 1st item succeeds (qty 10 <= 50) but 2nd item fails (qty 10 > 2)
        // Must roll back the entire transaction including item1 stock & 0 movements created!
        $payload = [
            'issue_no' => 'SHI-ROLLBACK-1',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown' => $godown->name,
            'godown_id' => $godown->id,
            'billing_code' => 'BILL-01',
            'client_ref_no' => 'REF-01',
            'site_address' => 'Test Site',
            'billing_address' => 'Test Billing',
            'transporter_id' => 'TR-01',
            'transporter_name' => 'Test Trans',
            'transporter_gst_no' => '24ABCDE1234F1Z5',
            'eway_bill_no' => 'EWB-01',
            'eway_billing_date' => now()->toDateString(),
            'sending_state' => 'Gujarat',
            'distance_km' => 10,
            'root_permit_no' => 'RP-01',
            'vehicle_number' => 'GJ-01-AA-1111',
            'gate_entry_no' => 'GE-01',
            'truck_in_time' => '10:00',
            'truck_out_time' => '11:00',
            'time_out_dispatch' => '11:00',
            'toll_kanta_name' => 'Kanta',
            'toll_receipt_no' => 'TR-1',
            'total_weight_kg' => 100,
            'driver_name' => 'Driver',
            'driver_mobile_no' => '9876543210',
            'driver_aadhaar_no' => '123456789012',
            'driver_license' => 'DL-1',
            'driver_address' => 'Addr',
            'gr_no' => 'GR-1',
            'gr_date' => now()->toDateString(),
            'gr_to' => 'Site',
            'mt' => '10 MT',
            'valid_upto' => now()->addDays(10)->toDateString(),
            'mode_of_transport' => 'Road',
            'work_order_no' => 'WO-ROLLBACK-1',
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
            'approx_value_of_goods' => 1000,
            'approx_tax_value' => 180,
            'description' => 'Rollback transaction integrity check',
            'approx_taxable_amt' => 1000,
            'cgst_rate' => 9,
            'cgst_amount' => 90,
            'sgst_rate' => 9,
            'sgst_amount' => 90,
            'igst_rate' => 0,
            'igst_amount' => 0,
            'net_amount' => 1180,
            'tax_category' => 'GST 18%',
            'items' => [
                ['item_id' => $item1->id, 'quantity' => 10, 'rate' => 50],
                ['item_id' => $item2->id, 'quantity' => 10, 'rate' => 50], // Fails!
            ],
        ];

        $this->actingAs($this->superAdmin)
            ->from(route('admin.issue-to-client.create'))
            ->post(route('admin.issue-to-client.store'), $payload)
            ->assertRedirect(route('admin.issue-to-client.create'))
            ->assertSessionHasErrors('general');

        $this->assertEquals(50.0, (float) $item1->refresh()->current_stock);
        $this->assertEquals(2.0, (float) $item2->refresh()->current_stock);
        $this->assertDatabaseMissing('client_issues', ['issue_no' => 'SHI-ROLLBACK-1']);
        $this->assertEquals(0, StockMovement::count());

        // Double-submit uniqueness check on existing issue_no / invoice / note
        ClientIssue::factory()->create(['issue_no' => 'SHI-DUP-01']);
        $payload['issue_no'] = 'SHI-DUP-01';
        $payload['items'] = [['item_id' => $item1->id, 'quantity' => 1, 'rate' => 50]];

        $this->actingAs($this->superAdmin)
            ->post(route('admin.issue-to-client.store'), $payload)
            ->assertSessionHasErrors('issue_no');

        $this->assertEquals(1, ClientIssue::where('issue_no', 'SHI-DUP-01')->count());
        $this->assertEquals(0, StockMovement::count());
    }
}
