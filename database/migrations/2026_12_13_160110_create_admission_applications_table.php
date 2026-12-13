
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();

            // بيانات المتقدم الشخصية
            $table->string('full_name');
            $table->string('email');
            $table->string('national_id')->nullable();
            $table->date('date_of_birth');
            $table->string('gender', 20);
            $table->string('phone');
            $table->text('address')->nullable();

            // بيانات الأسرة والعنوان
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_phone')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_phone')->nullable();
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('block')->nullable();
            $table->string('occupation')->nullable();
            $table->date('appointment_date')->nullable();

            // البرنامج المختار من المتقدم
            $table->foreignId('program_id')
                ->constrained()
                ->restrictOnDelete();

            // الدفعة يحددها موظف المسجل عند القبول
            $table->foreignId('batch_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            // مستندات التقديم المرفقة (مسارات الملفات)
            $table->json('documents')->nullable();

            // حالة الطلب
            $table->string('status', 30)->default('pending')->index();

            // قرار موظف المسجل
            $table->foreignId('decided_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('decided_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->index(['program_id', 'status']);
            $table->index(['batch_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_applications');
    }
};
