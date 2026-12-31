<?php

namespace App\Models;

use Database\Factories\EmployeeProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'nip',
    'nik',
    'nama_lengkap',
    'gelar_depan',
    'gelar_belakang',
    'jenis_kelamin',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_pegawai',
    'status_kepegawaian',
    'jabatan',
    'no_hp',
    'alamat',
    'foto_path',
    'is_active',
])]
class EmployeeProfile extends Model
{
    /** @use HasFactory<EmployeeProfileFactory> */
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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Nama lengkap beserta gelar.
     */
    public function getNamaGelarAttribute(): string
    {
        $depan = $this->gelar_depan ? trim($this->gelar_depan).' ' : '';
        $belakang = $this->gelar_belakang ? ', '.trim($this->gelar_belakang) : '';

        return $depan.$this->nama_lengkap.$belakang;
    }

    /**
     * Relasi ke akun user login.
     *
     * @return BelongsTo<User, EmployeeProfile>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kelas yang diampu sebagai wali kelas.
     *
     * @return HasMany<Classroom>
     */
    public function classroomsAsWali(): HasMany
    {
        return $this->hasMany(Classroom::class, 'wali_kelas_id');
    }

    /**
     * Scope pegawai guru.
     *
     * @param  Builder<EmployeeProfile>  $query
     * @return Builder<EmployeeProfile>
     */
    public function scopeGuru(Builder $query): Builder
    {
        return $query->where('jenis_pegawai', 'guru');
    }

    /**
     * Scope pegawai tendik.
     *
     * @param  Builder<EmployeeProfile>  $query
     * @return Builder<EmployeeProfile>
     */
    public function scopeTendik(Builder $query): Builder
    {
        return $query->where('jenis_pegawai', 'tendik');
    }

    /**
     * Scope pegawai aktif.
     *
     * @param  Builder<EmployeeProfile>  $query
     * @return Builder<EmployeeProfile>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
