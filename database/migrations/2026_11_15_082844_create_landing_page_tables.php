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
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge')->nullable();
            $table->string('hero_judul');
            $table->text('hero_deskripsi')->nullable();
            $table->string('hero_cta_label', 60)->nullable();
            $table->string('hero_cta_url')->nullable();
            $table->string('hero_image_path')->nullable();

            // Tentang madrasah
            $table->string('tentang_judul')->nullable();
            $table->text('tentang_deskripsi')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('tentang_image_path')->nullable();

            // Informasi PPDB
            $table->string('ppdb_judul')->nullable();
            $table->text('ppdb_deskripsi')->nullable();
            $table->string('ppdb_tahun_ajaran', 20)->nullable();
            $table->string('ppdb_status', 10)->default('buka');
            $table->date('ppdb_tanggal_buka')->nullable();
            $table->date('ppdb_tanggal_tutup')->nullable();
            $table->text('ppdb_syarat')->nullable();
            $table->string('ppdb_cta_label', 60)->nullable();

            // Statistik ringkas
            $table->unsignedInteger('stat_siswa')->default(0);
            $table->unsignedInteger('stat_guru')->default(0);
            $table->unsignedInteger('stat_kelas')->default(0);
            $table->unsignedInteger('stat_prestasi')->default(0);

            // Kontak & sosial media
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('maps_url')->nullable();
            $table->text('footer_text')->nullable();

            $table->timestamps();
        });

        Schema::create('landing_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->nullable();
            $table->string('image_path');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_galleries');
        Schema::dropIfExists('landing_pages');
    }
};
