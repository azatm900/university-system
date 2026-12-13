<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fee_schedule_id')
                ->constrained('fee_schedules')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('code', 50);
            $table->text('description')->nullable();

            $table->decimal('amount', 12, 2);

            $table->boolean('is_required')->default(true);
            $table->boolean('is_active')->default(true);

            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['fee_schedule_id', 'code'],
                'fee_items_schedule_code_unique'
            );

            $table->index(
                ['fee_schedule_id', 'is_active'],
                'fee_items_schedule_active_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_items');
    }
};
