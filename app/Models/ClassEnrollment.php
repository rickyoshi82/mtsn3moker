<?php

namespace App\Models;

use Database\Factories\ClassEnrollmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'classroom_id', 'academic_year_id', 'status'])]
class ClassEnrollment extends Model
{
    /** @use HasFactory<ClassEnrollmentFactory> */
    use HasFactory;

    /**
     * Relasi ke siswa.
     *
     * @return BelongsTo<StudentProfile, ClassEnrollment>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    /**
     * Relasi ke kelas.
     *
     * @return BelongsTo<Classroom, ClassEnrollment>
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    /**
     * Relasi ke tahun ajaran.
     *
     * @return BelongsTo<AcademicYear, ClassEnrollment>
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
}
