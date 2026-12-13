
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admission_application_email_logs')) {
            Schema::create('admission_application_email_logs', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('admission_application_id');

                $table->string('recipient_email');
                $table->string('email_type');
                $table->string('subject');

                $table->string('status')->default('pending')->index();

                $table->unsignedInteger('attempts')->default(0);
                $table->timestamp('last_attempt_at')->nullable();
                $table->timestamp('sent_at')->nullable();

                $table->text('last_error')->nullable();

                $table->timestamps();

                $table->foreign(
                    'admission_application_id',
                    'admission_email_logs_application_fk'
                )
                    ->references('id')
                    ->on('admission_applications')
                    ->cascadeOnDelete();

                $table->index(
                    ['admission_application_id', 'email_type', 'status'],
                    'admission_email_logs_lookup_index'
                );
            });

            return;
        }

        Schema::table('admission_application_email_logs', function (Blueprint $table) {
            $table->foreign(
                'admission_application_id',
                'admission_email_logs_application_fk'
            )
                ->references('id')
                ->on('admission_applications')
                ->cascadeOnDelete();

            $table->index(
                ['admission_application_id', 'email_type', 'status'],
                'admission_email_logs_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_application_email_logs');
    }
};
