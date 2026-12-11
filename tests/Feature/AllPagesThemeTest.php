<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AllPagesThemeTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');
        $adminRole = Role::findOrCreate('Super Admin', 'web');

        $this->user = User::factory()->create();
        $this->user->assignRole($adminRole);
        $this->user->givePermissionTo('manage-inventory');
    }

    public function test_all_pages_render_with_theme_assets(): void
    {
        $routes = [
            // Dashboard
            route('admin.dashboard'),

            // Masters
            route('admin.items.index'),
            route('admin.items.create'),
            route('admin.godowns.index'),
            route('admin.clients.index'),

            // Operations
            route('admin.stock.index'),
            route('admin.quotations.index'),
            route('admin.quotations.create'),
            route('admin.issue-to-client.index'),
            route('admin.issue-to-client.create'),
            route('admin.receive-from-client.index'),
            route('admin.receive-from-client.create'),
            route('admin.work-orders.index'),
            route('admin.work-orders.create'),

            // Finance
            route('admin.billing.index'),
            route('admin.billing.create'),
            route('admin.billing-notes.index'),
            route('admin.billing-notes.create'),
            route('admin.credit-notes.index'),
            route('admin.credit-notes.create'),
            route('admin.debit-notes.index'),
            route('admin.debit-notes.create'),

            // Administration & Profile
            route('admin.users'),
            route('admin.profile'),
            route('admin.roles'),
            route('admin.activity-log'),
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($this->user)->get($url);

            $this->assertEquals(200, $response->getStatusCode(), "Failed asserting that {$url} returns 200 OK");
            // Verify theme CSS and theme switcher toggle are present in layout
            $response->assertSee('admin-theme.css');
            $response->assertSee('admin-theme.js?v=4');
            $response->assertSee('bootstrap.bundle.min.js');
            $response->assertSee('id="themeToggleBtn"', false);
            $response->assertSee('data-bs-theme="light"', false);
        }
    }

    public function test_login_and_module_flash_alerts_include_auto_dismiss_script(): void
    {
        // Logout flashes success message to login page
        $logoutResponse = $this->actingAs($this->user)->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));

        $loginResponse = $this->followingRedirects()->actingAs($this->user)->post(route('logout'));
        $loginResponse->assertOk();
        $loginResponse->assertSee('You have been logged out safely.');
        $loginResponse->assertSee('alert-dismissible');
        $loginResponse->assertSee('admin-theme.js?v=4');
        $loginResponse->assertSee('bootstrap.bundle.min.js');

        // Login validation error alert also uses alert-dismissible + admin-theme.js
        $invalidLogin = $this->from(route('login'))->followingRedirects()->post(route('login.post'), [
            'email' => 'wrong@example.com',
            'password' => 'wrong-password',
        ]);
        $invalidLogin->assertOk();
        $invalidLogin->assertSee('alert-dismissible');
        $invalidLogin->assertSee('admin-theme.js?v=4');

        // Module pages render flash success/error alerts with alert-dismissible + admin-theme.js
        $moduleRoutes = [
            route('admin.dashboard'),
            route('admin.items.index'),
            route('admin.godowns.index'),
            route('admin.clients.index'),
            route('admin.stock.index'),
            route('admin.quotations.index'),
            route('admin.issue-to-client.index'),
            route('admin.receive-from-client.index'),
            route('admin.work-orders.index'),
            route('admin.billing.index'),
            route('admin.users'),
        ];

        foreach ($moduleRoutes as $url) {
            $successResponse = $this->actingAs($this->user)
                ->withSession(['success' => 'Saved successfully.'])
                ->get($url);
            $successResponse->assertOk();
            $successResponse->assertSee('Saved successfully.');
            $successResponse->assertSee('alert-dismissible');
            $successResponse->assertSee('admin-theme.js?v=4');

            $errorResponse = $this->actingAs($this->user)
                ->withSession(['error' => 'Action failed.'])
                ->get($url);
            $errorResponse->assertOk();
            $errorResponse->assertSee('Action failed.');
            $errorResponse->assertSee('alert-dismissible');
            $errorResponse->assertSee('admin-theme.js?v=4');
        }

        // Verify admin-theme.js includes 5-second auto-dismiss logic
        $themeJs = file_get_contents(public_path('admin-assets/js/admin-theme.js'));
        $this->assertNotFalse($themeJs);
        $this->assertStringContainsString('initAutoDismissAlerts', $themeJs);
        $this->assertStringContainsString('.alert.alert-dismissible', $themeJs);
        $this->assertStringContainsString('5000', $themeJs);
    }
}
