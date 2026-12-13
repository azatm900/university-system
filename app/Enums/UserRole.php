<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';

    case RegistrarManager = 'registrar_manager';
    case Registrar = 'registrar';

    case Finance = 'finance';

    case ResultsManager = 'results_manager';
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
     * Roles available through general user management.
     */
    public static function assignableCases(): array
    {
        return [
            self::RegistrarManager,
            self::Registrar,
            self::Finance,
            self::ResultsManager,
            self::Results,
        ];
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
