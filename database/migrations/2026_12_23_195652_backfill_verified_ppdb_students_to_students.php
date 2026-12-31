<?php

use App\Services\PpdbStudentConversionService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Konversi pendaftaran yang sudah diverifikasi kelulusannya menjadi siswa.
     */
    public function up(): void
    {
        app(PpdbStudentConversionService::class)->syncVerified();
    }

    /**
     * Data yang sudah dikonversi tidak dikembalikan otomatis.
     */
    public function down(): void
    {
        //
    }
};
