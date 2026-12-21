<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            // Certificate type
            $table->string('certificate_type', 40);

            // Quantities per language
            $table->unsignedInteger('quantity_ar')->default(0);
            $table->unsignedInteger('quantity_en')->default(0);

            // Required attachments
            $table->string('payment_notice_path');
            $table->string('identity_document_path');

            // Request status
            $table->string('status', 30)->default('pending');

            // Student and staff notes
            $table->text('student_notes')->nullable();
            $table->text('staff_notes')->nullable();

            // Processing information
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index('certificate_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_requests');
    }
};