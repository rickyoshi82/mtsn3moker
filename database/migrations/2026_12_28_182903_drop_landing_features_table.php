<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel keunggulan yang sudah digantikan portal berita.
     */
    public function up(): void
    {
        Schema::dropIfExists('landing_features');
    }

    /**
     * Tabel tidak dibuat ulang karena fitur keunggulan sudah dihapus.
     */
    public function down(): void
    {
        //
    }
};
