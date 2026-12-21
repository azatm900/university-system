<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_requests', function (Blueprint $table) {
            $table->string('certificate_language', 10)
                ->default('both')
                ->after('certificate_type');

            $table->string('english_first_name', 100)->nullable();
            $table->string('english_second_name', 100)->nullable();
            $table->string('english_third_name', 100)->nullable();
            $table->string('english_fourth_name', 100)->nullable();

            $table->string('graduation_certificate_type', 20)
                ->nullable();
        });

        DB::table('certificate_requests')
            ->where('quantity_ar', '>', 0)
            ->where('quantity_en', '=', 0)
            ->update(['certificate_language' => 'ar']);

        DB::table('certificate_requests')
            ->where('quantity_ar', '=', 0)
            ->where('quantity_en', '>', 0)
            ->update(['certificate_language' => 'en']);
    }

    public function down(): void
    {
        Schema::table('certificate_requests', function (Blueprint $table) {
            $table->dropColumn([
                'certificate_language',
                'english_first_name',
                'english_second_name',
                'english_third_name',
                'english_fourth_name',
                'graduation_certificate_type',
            ]);
        });
    }
};