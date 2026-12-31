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
        Schema::create('ppdb_committees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('jabatan', 50)->default('Anggota');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nomor_pendaftaran', 30)->unique();
            $table->string('nama_lengkap');
            $table->string('nisn', 20)->nullable()->index();
            $table->string('nik', 20)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama', 30)->default('Islam');
            $table->text('alamat')->nullable();
            $table->string('no_hp', 25);
            $table->string('asal_sekolah');
            $table->string('nama_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('no_hp_ortu', 25)->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'terverifikasi', 'ditolak'])
                ->default('menunggu_verifikasi')
                ->index();
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ppdb_exams', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('mata_pelajaran', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('instruksi')->nullable();
            $table->unsignedSmallInteger('durasi_menit')->default(60);
            $table->unsignedTinyInteger('nilai_minimal')->default(70);
            $table->enum('status', ['draft', 'terbit', 'ditutup'])->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ppdb_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppdb_exam_id')->constrained('ppdb_exams')->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->json('pilihan');
            $table->char('jawaban_benar', 1);
            $table->unsignedTinyInteger('skor')->default(1);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['ppdb_exam_id', 'urutan']);
        });

        Schema::create('ppdb_exam_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppdb_registration_id')->constrained('ppdb_registrations')->cascadeOnDelete();
            $table->foreignId('ppdb_exam_id')->constrained('ppdb_exams')->cascadeOnDelete();
            $table->dateTime('dijadwalkan_mulai');
            $table->dateTime('dijadwalkan_selesai');
            $table->enum('status', ['terjadwal', 'berlangsung', 'selesai'])->default('terjadwal')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->unsignedSmallInteger('jumlah_benar')->default(0);
            $table->unsignedSmallInteger('jumlah_salah')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['ppdb_registration_id', 'ppdb_exam_id'], 'ppdb_assignment_unique');
        });

        Schema::create('ppdb_exam_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppdb_exam_assignment_id')->constrained('ppdb_exam_assignments')->cascadeOnDelete();
            $table->foreignId('ppdb_question_id')->constrained('ppdb_questions')->cascadeOnDelete();
            $table->char('jawaban', 1)->nullable();
            $table->boolean('is_benar')->default(false);
            $table->unsignedTinyInteger('skor_didapat')->default(0);
            $table->timestamps();

            $table->unique(['ppdb_exam_assignment_id', 'ppdb_question_id'], 'ppdb_answer_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_exam_answers');
        Schema::dropIfExists('ppdb_exam_assignments');
        Schema::dropIfExists('ppdb_questions');
        Schema::dropIfExists('ppdb_exams');
        Schema::dropIfExists('ppdb_registrations');
        Schema::dropIfExists('ppdb_committees');
    }
};
