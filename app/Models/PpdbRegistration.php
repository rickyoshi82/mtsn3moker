<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\PpdbRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'nomor_pendaftaran',
    'nama_lengkap',
    'nisn',
    'nik',
    'jenis_kelamin',
    'tempat_lahir',
    'tanggal_lahir',
    'usia',
    'agama',
    'alamat',
    'no_hp',
    'asal_sekolah',
    'foto_path',
    'kk_path',
    'akta_lahir_path',
    'ktp_ortu_path',
    'nama_ayah',
    'pekerjaan_ayah',
    'nama_ibu',
    'pekerjaan_ibu',
    'no_hp_ortu',
    'status',
    'catatan_verifikasi',
    'verified_by',
    'verified_at',
    'peringkat_kelulusan',
    'nilai_akumulasi',
    'status_kelulusan',
    'kelulusan_ditetapkan_at',
    'daftar_ulang_at',
    'kelulusan_diverifikasi_by',
    'kelulusan_diverifikasi_at',
    'alasan_penolakan_kelulusan',
    'kelulusan_ditolak_by',
    'kelulusan_ditolak_at',
])]
class PpdbRegistration extends Model
{
    /** @use HasFactory<PpdbRegistrationFactory> */
    use HasFactory;

    /**
     * Status pendaftaran PPDB.
     *
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
        'daftar_ulang' => 'Daftar Ulang',
    ];

    /**
     * Status kelulusan PPDB.
     *
     * @var array<string, string>
     */
    public const KELULUSAN_LABELS = [
        'lolos' => 'Lolos',
        'tidak_lolos' => 'Tidak Lolos',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'usia' => 'integer',
            'verified_at' => 'datetime',
            'peringkat_kelulusan' => 'integer',
            'nilai_akumulasi' => 'float',
            'kelulusan_ditetapkan_at' => 'datetime',
            'daftar_ulang_at' => 'datetime',
            'kelulusan_diverifikasi_at' => 'datetime',
            'kelulusan_ditolak_at' => 'datetime',
        ];
    }

    /**
     * Hitung usia (tahun penuh) berdasarkan tanggal lahir.
     */
    public static function hitungUsia(?CarbonInterface $tanggalLahir): ?int
    {
        if ($tanggalLahir === null) {
            return null;
        }

        return max(0, (int) $tanggalLahir->diffInYears(now()));
    }

    /**
     * URL publik foto calon siswa.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->urlPublik($this->foto_path);
    }

    /**
     * URL publik Kartu Keluarga (KK).
     */
    public function getKkUrlAttribute(): ?string
    {
        return $this->urlPublik($this->kk_path);
    }

    /**
     * URL publik Akta Kelahiran.
     */
    public function getAktaLahirUrlAttribute(): ?string
    {
        return $this->urlPublik($this->akta_lahir_path);
    }

    /**
     * URL publik KTP kedua orang tua.
     */
    public function getKtpOrtuUrlAttribute(): ?string
    {
        return $this->urlPublik($this->ktp_ortu_path);
    }

    /**
     * URL publik berkas yang tersimpan di disk public.
     */
    private function urlPublik(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Relasi ke akun login calon siswa.
     *
     * @return BelongsTo<User, PpdbRegistration>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke panitia yang memverifikasi pendaftaran.
     *
     * @return BelongsTo<User, PpdbRegistration>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Relasi ke panitia yang memverifikasi kelulusan (daftar ulang).
     *
     * @return BelongsTo<User, PpdbRegistration>
     */
    public function kelulusanVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kelulusan_diverifikasi_by');
    }

    /**
     * Relasi ke panitia yang menolak kelulusan calon siswa.
     *
     * @return BelongsTo<User, PpdbRegistration>
     */
    public function kelulusanRejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kelulusan_ditolak_by');
    }

    /**
     * Relasi ke jadwal tes akademik calon siswa.
     *
     * @return HasMany<PpdbExamAssignment>
     */
    public function examAssignments(): HasMany
    {
        return $this->hasMany(PpdbExamAssignment::class);
    }

    /**
     * Label status pendaftaran.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Label status kelulusan PPDB.
     */
    public function getStatusKelulusanLabelAttribute(): ?string
    {
        if ($this->status_kelulusan === null) {
            return null;
        }

        return self::KELULUSAN_LABELS[$this->status_kelulusan] ?? $this->status_kelulusan;
    }

    /**
     * Apakah status kelulusan sudah ditetapkan.
     */
    public function kelulusanSudahDitetapkan(): bool
    {
        return $this->status_kelulusan !== null;
    }

    /**
     * Apakah pendaftaran sudah diverifikasi.
     */
    public function isTerverifikasi(): bool
    {
        return $this->status === 'terverifikasi';
    }

    /**
     * Apakah calon siswa sudah melakukan daftar ulang.
     */
    public function sudahDaftarUlang(): bool
    {
        return $this->daftar_ulang_at !== null;
    }

    /**
     * Apakah kelulusan calon siswa sudah diverifikasi panitia.
     */
    public function kelulusanSudahDiverifikasi(): bool
    {
        return $this->kelulusan_diverifikasi_at !== null;
    }

    /**
     * Apakah kelulusan calon siswa sudah ditolak panitia.
     */
    public function kelulusanSudahDitolak(): bool
    {
        return $this->kelulusan_ditolak_at !== null;
    }

    /**
     * Scope pendaftaran yang sudah diverifikasi.
     *
     * @param  Builder<PpdbRegistration>  $query
     * @return Builder<PpdbRegistration>
     */
    public function scopeTerverifikasi(Builder $query): Builder
    {
        return $query->where('status', 'terverifikasi');
    }

    /**
     * Scope pendaftaran yang menunggu verifikasi.
     *
     * @param  Builder<PpdbRegistration>  $query
     * @return Builder<PpdbRegistration>
     */
    public function scopeMenungguVerifikasi(Builder $query): Builder
    {
        return $query->where('status', 'menunggu_verifikasi');
    }

    /**
     * Scope calon siswa yang dinyatakan lolos PPDB.
     *
     * @param  Builder<PpdbRegistration>  $query
     * @return Builder<PpdbRegistration>
     */
    public function scopeLolos(Builder $query): Builder
    {
        return $query->where('status_kelulusan', 'lolos');
    }

    /**
     * Scope calon siswa lolos yang sudah daftar ulang dan menunggu verifikasi kelulusan.
     *
     * @param  Builder<PpdbRegistration>  $query
     * @return Builder<PpdbRegistration>
     */
    public function scopeMenungguVerifikasiKelulusan(Builder $query): Builder
    {
        return $query->lolos()
            ->whereNotNull('daftar_ulang_at')
            ->whereNull('kelulusan_diverifikasi_at')
            ->whereNull('kelulusan_ditolak_at');
    }
}
