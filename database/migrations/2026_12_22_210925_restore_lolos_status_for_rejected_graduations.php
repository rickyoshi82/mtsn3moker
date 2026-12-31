<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Penolakan verifikasi kelulusan kini berarti calon siswa diminta
     * memperbaiki data daftar ulang, bukan dinyatakan tidak lolos.
     * Kembalikan status kelulusan calon siswa yang sebelumnya ditolak
     * verifikasinya menjadi lolos; alasan penolakan tetap tersimpan.
     */
    public function up(): void
    {
        DB::table('ppdb_registrations')
            ->whereNotNull('kelulusan_ditolak_at')
            ->where('status_kelulusan', 'tidak_lolos')
            ->update(['status_kelulusan' => 'lolos']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('ppdb_registrations')
            ->whereNotNull('kelulusan_ditolak_at')
            ->where('status_kelulusan', 'lolos')
            ->update(['status_kelulusan' => 'tidak_lolos']);
    }
};
