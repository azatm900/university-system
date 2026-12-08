<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Registrar = 'registrar';
    case Finance = 'finance';
    case Results = 'results';
    case Student = 'student';
    case SecurityManager = 'security_manager';
    case SecurityOfficer = 'security_officer';

    public function label(): string
    {
        return __('roles.' . $this->value);
    }

    public static function values(): array
    {
        return array_map(
            static fn (self $case) => $case->value,
            self::cases()
        );
    }

    /**
     * Roles currently available for assignment
     * through the general user management interface.
     */
    public static function assignableCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $case) => !in_array(
                $case,
                [
                    self::SecurityManager,
                    self::SecurityOfficer,
                ],
                true
            )
        ));
    }

    public static function options(): array
    {
        return array_map(
            static fn (self $case) => [
                'value' => $case->value,
                'label' => $case->label(),
            ],
            self::cases()
        );
    }
}
