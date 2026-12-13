<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_id_cards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            // يمنع إصدار أكثر من بطاقة فعالة للطالب نفسه.
            // يصبح NULL عند انتهاء البطاقة أو إيقافها.
            $table->foreignId('active_student_id')
                ->nullable()
                ->unique()
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semesters')
                ->restrictOnDelete();

            $table->string('token', 64)->unique();

            $table->enum('status', [
                'active',
                'expired',
                'suspended',
            ])->default('active');

            $table->timestamp('issued_at');
            $table->timestamp('expires_at')->nullable();

            $table->string('replacement_reason')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['semester_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_id_cards');
    }
};