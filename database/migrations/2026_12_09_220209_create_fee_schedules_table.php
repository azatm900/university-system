
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('batch_id')
                ->constrained('batches')
                ->restrictOnDelete();

            $table->unsignedInteger('version')->default(1);

            $table->string('title', 150);

            $table->enum('status', [
                'draft',
                'approved',
                'superseded',
            ])->default('draft');

            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['batch_id', 'version'],
                'fee_schedules_batch_version_unique'
            );

            $table->index(
                ['batch_id', 'status'],
                'fee_schedules_batch_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_schedules');
    }
};
