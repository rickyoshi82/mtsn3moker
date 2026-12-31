<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->enum('status', ['menunggu_verifikasi', 'terverifikasi', 'ditolak', 'daftar_ulang'])
                ->default('menunggu_verifikasi')
                ->change();
            $table->timestamp('daftar_ulang_at')->nullable()->after('kelulusan_ditetapkan_at');
            $table->foreignId('kelulusan_diverifikasi_by')
                ->nullable()
                ->after('daftar_ulang_at')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('kelulusan_diverifikasi_at')->nullable()->after('kelulusan_diverifikasi_by');
        });

        Schema::table('landing_pages', function (Blueprint $table) {
            $table->text('ppdb_daftar_ulang_info')->nullable()->after('ppdb_pengumuman_kelulusan_pada');
            $table->date('ppdb_daftar_ulang_mulai')->nullable()->after('ppdb_daftar_ulang_info');
            $table->date('ppdb_daftar_ulang_selesai')->nullable()->after('ppdb_daftar_ulang_mulai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn([
                'ppdb_daftar_ulang_info',
                'ppdb_daftar_ulang_mulai',
                'ppdb_daftar_ulang_selesai',
            ]);
        });

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelulusan_diverifikasi_by');
            $table->dropColumn(['daftar_ulang_at', 'kelulusan_diverifikasi_at']);
        });

        // Kembalikan nilai 'daftar_ulang' ke 'terverifikasi' sebelum mengecilkan enum.
        DB::table('ppdb_registrations')
            ->where('status', 'daftar_ulang')
            ->update(['status' => 'terverifikasi']);

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->enum('status', ['menunggu_verifikasi', 'terverifikasi', 'ditolak'])
                ->default('menunggu_verifikasi')
                ->change();
        });
    }
};
