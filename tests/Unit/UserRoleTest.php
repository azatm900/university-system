<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    public function test_system_has_seven_roles(): void
    {
        $this->assertCount(7, UserRole::cases());

        $this->assertSame([
            'admin',
            'registrar',
            'finance',
            'results',
            'student',
            'security_manager',
            'security_officer',
        ], UserRole::values());
    }

    public function test_only_five_roles_are_assignable_generally(): void
    {
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            UserRole::assignableCases()
        );

        $this->assertSame([
            'admin',
            'registrar',
            'finance',
            'results',
            'student',
        ], $assignableValues);
    }

    public function test_security_roles_are_not_generally_assignable(): void
    {
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            UserRole::assignableCases()
        );

        $this->assertNotContains('security_manager', $assignableValues);
        $this->assertNotContains('security_officer', $assignableValues);
    }

    public function test_every_role_has_a_translation(): void
    {
        foreach (UserRole::cases() as $role) {
            $translation = $role->label();

            $this->assertIsString($translation);
            $this->assertNotSame('', $translation);
            $this->assertNotSame('roles.' . $role->value, $translation);
        }
    }
}
