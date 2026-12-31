<?php

namespace App\Models;

use Database\Factories\StudentProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'nis',
    'nisn',
    'nik',
    'nama_lengkap',
    'jenis_kelamin',
    'tempat_lahir',
    'tanggal_lahir',
    'agama',
    'alamat',
    'no_hp',
    'nama_ayah',
    'pekerjaan_ayah',
    'nama_ibu',
    'pekerjaan_ibu',
    'no_hp_ortu',
    'status',
    'tanggal_masuk',
    'foto_path',
])]
class StudentProfile extends Model
{
    /** @use HasFactory<StudentProfileFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_masuk' => 'date',
        ];
    }

    /**
     * Relasi ke akun pengguna login siswa.
     *
     * @return BelongsTo<User, StudentProfile>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke riwayat penempatan kelas.
     *
     * @return HasMany<ClassEnrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'student_id');
    }

    /**
     * Relasi ke penempatan kelas aktif saat ini.
     *
     * @return HasOne<ClassEnrollment>
     */
    public function currentEnrollment(): HasOne
    {
        return $this->hasOne(ClassEnrollment::class, 'student_id')
            ->where('status', 'aktif')
            ->latestOfMany();
    }

    /**
     * Relasi ke rombel/kelas yang pernah diikuti.
     *
     * @return BelongsToMany<Classroom>
     */
    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'class_enrollments', 'student_id', 'classroom_id')
            ->withPivot('academic_year_id', 'status')
            ->withTimestamps();
    }

    /**
     * Scope untuk siswa aktif.
     *
     * @param  Builder<StudentProfile>  $query
     * @return Builder<StudentProfile>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }
}
