<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    public function test_admin_cannot_create_security_manager(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.users.store'), [
            'name' => 'Security Manager',
            'email' => 'security.manager@example.com',
            'password' => 'Password123',
            'role' => 'security_manager',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', [
            'email' => 'security.manager@example.com',
        ]);
    }

    public function test_admin_cannot_create_security_officer(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.users.store'), [
            'name' => 'Security Officer',
            'email' => 'security.officer@example.com',
            'password' => 'Password123',
            'role' => 'security_officer',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', [
            'email' => 'security.officer@example.com',
        ]);
    }

    public function test_admin_cannot_change_regular_user_to_security_role(): void
    {
        $this->actingAsAdmin();

        $user = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'security_manager',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'student',
        ]);
    }

    public function test_admin_can_update_security_user_details_without_changing_role(): void
    {
        $this->actingAsAdmin();

        $user = User::factory()->create([
            'role' => 'security_manager',
            'is_active' => true,
        ]);

        $this->put(route('admin.users.update', $user), [
            'name' => 'Updated Security Manager',
            'email' => 'updated.security@example.com',
            'role' => 'security_manager',
            'is_active' => true,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Security Manager',
            'email' => 'updated.security@example.com',
            'role' => 'security_manager',
        ]);
    }
}
