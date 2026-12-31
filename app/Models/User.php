<?php

namespace App\Models;

use App\Support\PermissionRegistry;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Role labels untuk tampilan antarmuka.
     *
     * @var array<string, string>
     */
    public const ROLE_LABELS = [
        'admin' => 'Admin',
        'kepala_madrasah' => 'Kepala Madrasah',
        'guru' => 'Guru',
        'tendik' => 'Tendik',
        'siswa' => 'Siswa',
        'calon_siswa' => 'Calon Siswa',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Apakah user memiliki role tertentu.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Apakah user adalah kepala madrasah.
     */
    public function isKepalaMadrasah(): bool
    {
        return $this->role === 'kepala_madrasah';
    }

    /**
     * Apakah user adalah guru.
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Apakah user adalah tendik.
     */
    public function isTendik(): bool
    {
        return $this->role === 'tendik';
    }

    /**
     * Apakah user adalah siswa.
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Apakah user adalah calon siswa (pendaftar PPDB).
     */
    public function isCalonSiswa(): bool
    {
        return $this->role === 'calon_siswa';
    }

    /**
     * Apakah user ditunjuk sebagai panitia PPDB yang aktif.
     */
    public function isPpdbPanitia(): bool
    {
        return $this->ppdbCommittee()
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Daftar key hak akses efektif milik role user.
     *
     * @return array<int, string>
     */
    public function permissionKeys(): array
    {
        if ($this->isAdmin()) {
            return PermissionRegistry::keys();
        }

        return RolePermission::permissionsFor((string) $this->role);
    }

    /**
     * Apakah user memiliki hak akses fitur tertentu.
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($permission, $this->permissionKeys(), true);
    }

    /**
     * Apakah user boleh mengelola PPDB (admin atau panitia aktif yang
     * memiliki hak akses fitur PPDB).
     */
    public function canManagePpdb(): bool
    {
        return $this->isAdmin() || ($this->hasPermission('ppdb.manage') && $this->isPpdbPanitia());
    }

    /**
     * Label role untuk tampilan.
     */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }

    /**
     * Route redirect setelah login sesuai role.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'kepala_madrasah' => 'kepala-madrasah.dashboard',
            'guru' => 'guru.dashboard',
            'tendik' => 'tendik.dashboard',
            'siswa' => 'siswa.dashboard',
            'calon_siswa' => 'calon-siswa.dashboard',
            default => 'dashboard',
        };
    }

    /**
     * Relasi ke audit log aktivitas user.
     *
     * @return HasMany<AuditLog>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Relasi ke profil pegawai (Guru / Tendik).
     *
     * @return HasOne<EmployeeProfile>
     */
    public function employeeProfile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    /**
     * Relasi ke profil siswa.
     *
     * @return HasOne<StudentProfile>
     */
    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * Relasi ke pendaftaran PPDB milik calon siswa.
     *
     * @return HasOne<PpdbRegistration>
     */
    public function ppdbRegistration(): HasOne
    {
        return $this->hasOne(PpdbRegistration::class);
    }

    /**
     * Relasi ke penunjukan sebagai panitia PPDB.
     *
     * @return HasOne<PpdbCommittee>
     */
    public function ppdbCommittee(): HasOne
    {
        return $this->hasOne(PpdbCommittee::class);
    }
}
