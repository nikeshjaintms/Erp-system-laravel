<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_my_profile_with_name_email_phone_and_password_fields(): void
    {
        $user = User::factory()->create([
            'name' => 'Sarah Jenkins',
            'email' => 'sarah@apexerp.com',
            'phone' => '+1 (555) 019-2834',
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->actingAs($user)->get(route('admin.profile'));

        $response->assertOk();
        $response->assertSee('My Profile');
        $response->assertSee('Sarah Jenkins');
        $response->assertSee('sarah@apexerp.com');
        $response->assertSee('+1 (555) 019-2834');
        $response->assertSee('Change Password');
        $response->assertDontSee('ERP System Settings & Configuration');
    }

    public function test_settings_route_redirects_to_my_profile(): void
    {
        $user = User::factory()->create(['status' => UserStatus::ACTIVE]);

        $this->actingAs($user)
            ->get(route('admin.settings'))
            ->assertRedirect(route('admin.profile'));
    }

    public function test_user_can_update_name_email_and_phone_without_changing_password(): void
    {
        $originalHash = Hash::make('OriginalPass@123');
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '9876543210',
            'password' => $originalHash,
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->actingAs($user)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'phone' => '9123456789',
                'current_password' => '',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('9123456789', $user->phone);
        $this->assertTrue(Hash::check('OriginalPass@123', $user->password));
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'email' => 'pwuser@example.com',
            'password' => Hash::make('OldPassword@123'),
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->actingAs($user)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'current_password' => 'OldPassword@123',
                'password' => 'NewPassword@456',
                'password_confirmation' => 'NewPassword@456',
            ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword@456', $user->password));
    }

    public function test_password_update_requires_valid_current_password_and_confirmation(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('OldPassword@123'),
            'status' => UserStatus::ACTIVE,
        ]);

        $wrongCurrent = $this->actingAs($user)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'current_password' => 'WrongPassword',
                'password' => 'NewPassword@456',
                'password_confirmation' => 'NewPassword@456',
            ]);

        $wrongCurrent->assertRedirect(route('admin.profile'));
        $wrongCurrent->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('OldPassword@123', $user->refresh()->password));

        $mismatch = $this->actingAs($user)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'current_password' => 'OldPassword@123',
                'password' => 'NewPassword@456',
                'password_confirmation' => 'Different@789',
            ]);

        $mismatch->assertRedirect(route('admin.profile'));
        $mismatch->assertSessionHasErrors('password');
    }

    public function test_profile_update_validates_unique_email_and_phone(): void
    {
        $other = User::factory()->create([
            'email' => 'taken@example.com',
            'phone' => '9998887776',
            'status' => UserStatus::ACTIVE,
        ]);

        $user = User::factory()->create([
            'email' => 'mine@example.com',
            'phone' => '9112223334',
            'status' => UserStatus::ACTIVE,
        ]);

        $response = $this->actingAs($user)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.update'), [
                'name' => $user->name,
                'email' => $other->email,
                'phone' => $other->phone,
            ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHasErrors(['email', 'phone']);
    }
}
