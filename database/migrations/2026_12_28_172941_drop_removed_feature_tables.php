<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel yang tidak lagi dipakai setelah fitur keuangan,
     * laporan, dan profil madrasah & QRIS dihapus.
     */
    public function up(): void
    {
        foreach ([
            'financial_transactions',
            'payments',
            'student_invoices',
            'spp_fee_settings',
            'financial_categories',
            'financial_accounts',
            'madrasah_settings',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    /**
     * Tabel tidak dibuat ulang karena fiturnya sudah dihapus.
     */
    public function down(): void
    {
        //
    }
};
