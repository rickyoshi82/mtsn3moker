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
            $table->text('alasan_penolakan_kelulusan')->nullable()->after('kelulusan_diverifikasi_at');
            $table->foreignId('kelulusan_ditolak_by')
                ->nullable()
                ->after('alasan_penolakan_kelulusan')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('kelulusan_ditolak_at')->nullable()->after('kelulusan_ditolak_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelulusan_ditolak_by');
            $table->dropColumn(['alasan_penolakan_kelulusan', 'kelulusan_ditolak_at']);
        });
    }
};
