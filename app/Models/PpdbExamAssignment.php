<?php

namespace App\Models;

use Database\Factories\PpdbExamAssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

#[Fillable([
    'ppdb_registration_id',
    'ppdb_exam_id',
    'dijadwalkan_mulai',
    'dijadwalkan_selesai',
    'status',
    'token_soal',
    'urutan_pilihan',
    'urutan_soal',
    'started_at',
    'finished_at',
    'nilai',
    'jumlah_benar',
    'jumlah_salah',
    'created_by',
])]
class PpdbExamAssignment extends Model
{
    /** @use HasFactory<PpdbExamAssignmentFactory> */
    use HasFactory;

    /**
     * Status pengerjaan tes.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'terjadwal' => 'Terjadwal',
        'berlangsung' => 'Berlangsung',
        'selesai' => 'Selesai',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dijadwalkan_mulai' => 'datetime',
            'dijadwalkan_selesai' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'nilai' => 'float',
            'urutan_pilihan' => 'array',
            'urutan_soal' => 'array',
        ];
    }

    /**
     * Beri token unik untuk pengacakan urutan soal dan pilihan jawaban setiap jadwal tes.
     */
    protected static function booted(): void
    {
        static::creating(function (self $assignment): void {
            if (blank($assignment->token_soal)) {
                do {
                    $token = Str::upper(Str::random(10));
                } while (self::query()->where('token_soal', $token)->exists());

                $assignment->token_soal = $token;
            }
        });
    }

    /**
     * Relasi ke pendaftaran calon siswa.
     *
     * @return BelongsTo<PpdbRegistration, PpdbExamAssignment>
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class, 'ppdb_registration_id');
    }

    /**
     * Relasi ke paket tes.
     *
     * @return BelongsTo<PpdbExam, PpdbExamAssignment>
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(PpdbExam::class, 'ppdb_exam_id');
    }

    /**
     * Relasi ke jawaban calon siswa.
     *
     * @return HasMany<PpdbExamAnswer>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(PpdbExamAnswer::class);
    }

    /**
     * Relasi ke panitia yang menjadwalkan.
     *
     * @return BelongsTo<User, PpdbExamAssignment>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Label status pengerjaan.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Batas akhir pengerjaan: durasi tes atau akhir jadwal, mana yang lebih dahulu.
     */
    public function deadline(): Carbon
    {
        $batasDurasi = $this->started_at && $this->exam
            ? $this->started_at->copy()->addMinutes($this->exam->durasi_menit)
            : $this->dijadwalkan_selesai->copy();

        return $batasDurasi->lessThan($this->dijadwalkan_selesai)
            ? $batasDurasi
            : $this->dijadwalkan_selesai->copy();
    }

    /**
     * Apakah jadwal tes sudah dimulai.
     */
    public function sudahDimulai(): bool
    {
        return now()->greaterThanOrEqualTo($this->dijadwalkan_mulai);
    }

    /**
     * Apakah jadwal tes sudah berakhir.
     */
    public function sudahBerakhir(): bool
    {
        return now()->greaterThan($this->dijadwalkan_selesai);
    }

    /**
     * Apakah calon siswa dapat mulai mengerjakan tes saat ini.
     */
    public function dapatDikerjakan(): bool
    {
        return $this->status !== 'selesai'
            && $this->exam?->isTerbit() === true
            && $this->sudahDimulai()
            && ! $this->sudahBerakhir();
    }

    /**
     * Apakah nilai memenuhi batas minimal kelulusan.
     */
    public function lulus(): bool
    {
        return $this->exam !== null
            && $this->nilai !== null
            && $this->nilai >= $this->exam->nilai_minimal;
    }
}
