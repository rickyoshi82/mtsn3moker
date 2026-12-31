<?php

namespace App\Models;

use Database\Factories\ClassroomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['academic_year_id', 'nama', 'tingkat', 'wali_kelas_id', 'kapasitas', 'is_active'])]
class Classroom extends Model
{
    /** @use HasFactory<ClassroomFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tingkat' => 'integer',
            'kapasitas' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke tahun ajaran.
     *
     * @return BelongsTo<AcademicYear, Classroom>
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Relasi ke wali kelas (pegawai guru).
     *
     * @return BelongsTo<EmployeeProfile, Classroom>
     */
    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(EmployeeProfile::class, 'wali_kelas_id');
    }

    /**
     * Relasi ke penempatan siswa di kelas ini.
     *
     * @return HasMany<ClassEnrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class);
    }

    /**
     * Relasi langsung ke siswa aktif di kelas ini.
     *
     * @return BelongsToMany<StudentProfile>
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(StudentProfile::class, 'class_enrollments', 'classroom_id', 'student_id')
            ->withPivot('academic_year_id', 'status')
            ->withTimestamps();
    }

    /**
     * Scope untuk kelas aktif.
     *
     * @param  Builder<Classroom>  $query
     * @return Builder<Classroom>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
