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
        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->dropColumn('urutan_soal');
        });

        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->json('urutan_pilihan')->nullable()->after('token_soal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->dropColumn('urutan_pilihan');
        });

        Schema::table('ppdb_exam_assignments', function (Blueprint $table) {
            $table->json('urutan_soal')->nullable()->after('token_soal');
        });
    }
};
