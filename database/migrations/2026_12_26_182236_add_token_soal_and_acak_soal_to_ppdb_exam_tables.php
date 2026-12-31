<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ppdb_exams', function (Blueprint $table) {
            $table->boolean('acak_soal')->default(true)->after('nilai_minimal');
        });

        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->string('token_soal', 32)->nullable()->unique()->after('status');
            $table->json('urutan_soal')->nullable()->after('token_soal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->dropUnique(['token_soal']);
            $table->dropColumn(['token_soal', 'urutan_soal']);
        });

        Schema::table('ppdb_exams', function (Blueprint $table) {
            $table->dropColumn('acak_soal');
        });
    }
};
