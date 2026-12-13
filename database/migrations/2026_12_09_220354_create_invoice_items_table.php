
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->restrictOnDelete();

            $table->foreignId('fee_item_id')
                ->nullable()
                ->constrained('fee_items')
                ->nullOnDelete();

            // نسخة ثابتة من بيانات الرسم وقت إصدار الفاتورة.
            $table->string('item_name', 150);
            $table->string('item_code', 50)->nullable();
            $table->text('description')->nullable();

            $table->decimal('unit_amount', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('total_amount', 12, 2);

            $table->timestamps();

            $table->index('fee_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
