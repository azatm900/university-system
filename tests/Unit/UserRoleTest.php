<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    public function test_system_has_nine_roles(): void
    {
        $this->assertCount(9, UserRole::cases());

        $this->assertSame([
            'admin',
            'registrar_manager',
            'registrar',
            'finance',
            'results_manager',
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
            'registrar_manager',
            'registrar',
            'finance',
            'results_manager',
            'results',
        ], $assignableValues);
    }

    public function test_admin_student_and_security_roles_are_not_generally_assignable(): void
    {
        $assignableValues = array_map(
            static fn (UserRole $role) => $role->value,
            UserRole::assignableCases()
        );

        $this->assertNotContains('admin', $assignableValues);
        $this->assertNotContains('student', $assignableValues);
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
