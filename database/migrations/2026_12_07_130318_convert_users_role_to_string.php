<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const ORIGINAL_ROLES = [
        'admin',
        'registrar',
        'finance',
        'results',
        'student',
    ];

    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement(
                'ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check'
            );

            DB::statement(
                'ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(50) USING role::text'
            );

            DB::statement(
                "ALTER TABLE users ALTER COLUMN role SET DEFAULT 'student'"
            );

            return;
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE users MODIFY role VARCHAR(50) NOT NULL DEFAULT 'student'"
            );

            return;
        }

        throw new RuntimeException(
            "Unsupported database driver: {$driver}"
        );
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        $allowedRoles = implode(
            ', ',
            array_map(
                fn (string $role) => DB::connection()->getPdo()->quote($role),
                self::ORIGINAL_ROLES
            )
        );

        if ($driver === 'pgsql') {
            DB::statement(
                "ALTER TABLE users
                 ADD CONSTRAINT users_role_check
                 CHECK (role IN ({$allowedRoles}))"
            );

            DB::statement(
                "ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(255)"
            );

            DB::statement(
                "ALTER TABLE users ALTER COLUMN role SET DEFAULT 'student'"
            );

            return;
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE users MODIFY role ENUM({$allowedRoles})
                 NOT NULL DEFAULT 'student'"
            );

            return;
        }

        throw new RuntimeException(
            "Unsupported database driver: {$driver}"
        );
    }
};
