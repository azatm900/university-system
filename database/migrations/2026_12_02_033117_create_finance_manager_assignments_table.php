
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create the shared mutex table.
        Schema::create('finance_manager_mutex', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
        });

        // Insert the permanent lock row.
        DB::table('finance_manager_mutex')->insert([
            'id' => 1,
        ]);

        // Create the Finance Manager assignment table.
        Schema::create('finance_manager_assignments', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('assigned_at');
            $table->timestamps();
        });

        // Enforce a single fixed assignment slot.
        DB::statement(
            'ALTER TABLE finance_manager_assignments
             ADD CONSTRAINT finance_manager_assignments_singleton_check
             CHECK (id = 1)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_manager_assignments');
        Schema::dropIfExists('finance_manager_mutex');
    }
};
