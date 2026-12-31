<?php

namespace App\Models;

use Database\Factories\SemesterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['academic_year_id', 'nama', 'semester_ke', 'tanggal_mulai', 'tanggal_akhir', 'is_active'])]
class Semester extends Model
{
    /** @use HasFactory<SemesterFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'semester_ke' => 'integer',
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Semester yang sedang aktif.
     */
    public static function current(): ?self
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Scope query untuk semester aktif.
     *
     * @param  Builder<Semester>  $query
     * @return Builder<Semester>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Relasi ke tahun ajaran.
     *
     * @return BelongsTo<AcademicYear, Semester>
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
