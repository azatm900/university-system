
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_id_card_replacement_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('student_id_card_id')
                ->constrained('student_id_cards')
                ->restrictOnDelete();

            // يمنع وجود أكثر من طلب معلّق للبطاقة نفسها.
            $table->foreignId('pending_card_id')
                ->nullable()
                ->unique()
                ->constrained('student_id_cards')
                ->restrictOnDelete();

            $table->string('reason', 20);
            $table->text('details')->nullable();

            $table->string('status', 20)->default('pending');

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            // البطاقة الجديدة الناتجة عن اعتماد طلب الاستبدال.
            $table->foreignId('new_student_id_card_id')
                ->nullable();

            $table->foreign(
                'new_student_id_card_id',
                'sicrr_new_card_fk'
            )
                ->references('id')
                ->on('student_id_cards')
                ->restrictOnDelete();

            $table->timestamps();

            // فهارس بأسماء مختصرة لتوافق MariaDB وPostgreSQL.
            $table->index(
                ['student_id', 'status'],
                'sicrr_student_status_idx'
            );

            $table->index(
                ['student_id_card_id', 'status'],
                'sicrr_card_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_id_card_replacement_requests');
    }
};
