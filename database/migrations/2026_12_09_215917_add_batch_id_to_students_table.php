
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('batch_id')
                ->nullable()
                ->after('program_id')
                ->constrained('batches')
                ->restrictOnDelete();

            $table->index(
                ['program_id', 'batch_id'],
                'students_program_batch_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['batch_id']);
            $table->dropIndex('students_program_batch_index');
            $table->dropColumn('batch_id');
        });
    }
};
