<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UsersAndActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Role $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::findOrCreate('Super Admin', 'web');
        Role::findOrCreate('Warehouse Manager', 'web');
        $this->admin = User::factory()->create([
            'name' => 'Admin Operator',
            'email' => 'admin@example.com',
            'status' => 'active',
        ]);
        $this->admin->assignRole($this->adminRole);
    }

    public function test_users_page_displays_users_with_serial_numbers(): void
    {
        User::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.users'));

        $response->assertStatus(200);
        $response->assertSee('S.No');
        $response->assertSee('Users Directory');
        $response->assertSee('Add New User');
        $response->assertSee('Export Users');
    }

    public function test_admin_can_store_new_user_with_role(): void
    {
        $role = Role::findOrCreate('Warehouse Manager', 'web');

        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Jane Operator',
            'email' => 'jane@example.com',
            'phone' => '9999888877',
            'role' => 'Warehouse Manager',
            'status' => 'active',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('users', [
            'name' => 'Jane Operator',
            'email' => 'jane@example.com',
        ]);

        $newUser = User::where('email', 'jane@example.com')->first();
        $this->assertTrue($newUser->hasRole('Warehouse Manager'));
    }

    public function test_admin_can_update_existing_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '9876543210',
            'role' => 'Warehouse Manager',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'status' => 'inactive',
        ]);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_admin_can_export_users_csv(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.export'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
    }

    public function test_user_creation_validates_10_digit_phone_and_role(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Invalid Phone User',
            'email' => 'invalid@example.com',
            'phone' => '12345', // Not 10 digits
            'role' => '', // Missing role
            'status' => 'active',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertSessionHasErrors(['phone', 'role']);
    }

    public function test_activity_log_page_displays_real_logs(): void
    {
        activity()
            ->causedBy($this->admin)
            ->withProperties(['type' => 'issued', 'quantity' => 15])
            ->log('Dispatched items for delivery challan #1001');

        $response = $this->actingAs($this->admin)->get(route('admin.activity-log'));

        $response->assertStatus(200);
        $response->assertSee('Audit Trail Records');
        $response->assertSee('Dispatched items for delivery challan #1001');
        $response->assertSee('Admin Operator');
        $response->assertSee('S.No');
    }

    public function test_admin_can_export_activity_logs_csv(): void
    {
        activity()
            ->causedBy($this->admin)
            ->log('Sample audit log event');

        $response = $this->actingAs($this->admin)->get(route('admin.activity-log.export'));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type') ?? '');
    }
}
