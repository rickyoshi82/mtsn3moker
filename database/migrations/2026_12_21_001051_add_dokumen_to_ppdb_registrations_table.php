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
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->string('kk_path')->nullable()->after('foto_path');
            $table->string('akta_lahir_path')->nullable()->after('kk_path');
            $table->string('ktp_ortu_path')->nullable()->after('akta_lahir_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropColumn(['kk_path', 'akta_lahir_path', 'ktp_ortu_path']);
        });
    }
};
