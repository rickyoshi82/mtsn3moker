<?php

namespace App\Models;

use Database\Factories\PpdbExamFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nama',
    'mata_pelajaran',
    'deskripsi',
    'instruksi',
    'durasi_menit',
    'nilai_minimal',
    'acak_soal',
    'status',
    'created_by',
])]
class PpdbExam extends Model
{
    /** @use HasFactory<PpdbExamFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Status paket tes.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'terbit' => 'Terbit',
        'ditutup' => 'Ditutup',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'durasi_menit' => 'integer',
            'nilai_minimal' => 'integer',
            'acak_soal' => 'boolean',
        ];
    }

    /**
     * Relasi ke guru pembuat paket tes.
     *
     * @return BelongsTo<User, PpdbExam>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke soal-soal tes.
     *
     * @return HasMany<PpdbQuestion>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(PpdbQuestion::class)->orderBy('urutan')->orderBy('id');
    }

    /**
     * Relasi ke jadwal tes calon siswa.
     *
     * @return HasMany<PpdbExamAssignment>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(PpdbExamAssignment::class);
    }

    /**
     * Label status tes.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Total skor seluruh soal.
     */
    public function totalSkor(): int
    {
        return (int) $this->questions()->sum('skor');
    }

    /**
     * Apakah paket tes sudah diterbitkan.
     */
    public function isTerbit(): bool
    {
        return $this->status === 'terbit';
    }

    /**
     * Scope paket tes yang sudah diterbitkan.
     *
     * @param  Builder<PpdbExam>  $query
     * @return Builder<PpdbExam>
     */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', 'terbit');
    }
}
