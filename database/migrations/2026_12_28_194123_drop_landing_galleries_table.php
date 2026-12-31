<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel galeri yang sudah digantikan portal berita.
     */
    public function up(): void
    {
        Schema::dropIfExists('landing_galleries');
    }

    /**
     * Tabel tidak dibuat ulang karena fitur galeri sudah dihapus.
     */
    public function down(): void
    {
        //
    }
};
