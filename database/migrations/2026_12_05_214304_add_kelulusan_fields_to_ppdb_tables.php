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
            $table->unsignedInteger('peringkat_kelulusan')->nullable()->after('status');
            $table->decimal('nilai_akumulasi', 8, 2)->nullable()->after('peringkat_kelulusan');
            $table->enum('status_kelulusan', ['lolos', 'tidak_lolos'])
                ->nullable()
                ->after('nilai_akumulasi')
                ->index();
            $table->timestamp('kelulusan_ditetapkan_at')->nullable()->after('status_kelulusan');
        });

        Schema::table('landing_pages', function (Blueprint $table) {
            $table->unsignedInteger('ppdb_kuota')->nullable()->after('ppdb_status');
            $table->timestamp('ppdb_kelulusan_ditetapkan_at')->nullable()->after('ppdb_kuota');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn(['ppdb_kuota', 'ppdb_kelulusan_ditetapkan_at']);
        });

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'peringkat_kelulusan',
                'nilai_akumulasi',
                'status_kelulusan',
                'kelulusan_ditetapkan_at',
            ]);
        });
    }
};
