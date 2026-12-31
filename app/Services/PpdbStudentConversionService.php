<?php

namespace App\Services;

use App\Models\PpdbRegistration;
use App\Models\StudentProfile;
use App\Models\User;

class PpdbStudentConversionService
{
    /**
     * Ubah akun calon siswa menjadi siswa dan buat profil siswa dari data daftar ulang.
     */
    public function convert(PpdbRegistration $registration): ?StudentProfile
    {
        $registration->loadMissing('user');
        $user = $registration->user;

        if (! $user instanceof User) {
            return null;
        }

        $profile = StudentProfile::withTrashed()
            ->where('user_id', $user->id)
            ->first();

        $data = [
            'nisn' => $this->availableNisn($registration->nisn, $profile?->id),
            'nik' => $registration->nik,
            'nama_lengkap' => $registration->nama_lengkap,
            'jenis_kelamin' => $registration->jenis_kelamin,
            'tempat_lahir' => $registration->tempat_lahir,
            'tanggal_lahir' => $registration->tanggal_lahir,
            'agama' => $registration->agama ?: 'Islam',
            'alamat' => $registration->alamat,
            'no_hp' => $registration->no_hp,
            'nama_ayah' => $registration->nama_ayah,
            'pekerjaan_ayah' => $registration->pekerjaan_ayah,
            'nama_ibu' => $registration->nama_ibu,
            'pekerjaan_ibu' => $registration->pekerjaan_ibu,
            'no_hp_ortu' => $registration->no_hp_ortu,
            'status' => 'aktif',
            'tanggal_masuk' => $profile?->tanggal_masuk ?? now()->toDateString(),
            'foto_path' => $registration->foto_path ?? $profile?->foto_path,
        ];

        if ($profile !== null) {
            if ($profile->trashed()) {
                $profile->restore();
            }

            $profile->update($data);
        } else {
            $profile = StudentProfile::create([
                ...$data,
                'user_id' => $user->id,
                'nis' => $this->generateNis(),
            ]);
        }

        $user->update([
            'role' => 'siswa',
            'is_active' => true,
        ]);

        return $profile;
    }

    /**
     * Kembalikan akun siswa menjadi calon siswa saat verifikasi dibatalkan.
     */
    public function revert(PpdbRegistration $registration): void
    {
        $registration->loadMissing('user');
        $user = $registration->user;

        if (! $user instanceof User) {
            return;
        }

        $profile = StudentProfile::query()
            ->where('user_id', $user->id)
            ->first();

        $profile?->delete();

        $user->update([
            'role' => 'calon_siswa',
        ]);
    }

    /**
     * Sinkronkan seluruh pendaftaran yang sudah diverifikasi kelulusannya menjadi siswa.
     *
     * @return int Jumlah akun yang dikonversi.
     */
    public function syncVerified(): int
    {
        $dikonversi = 0;

        $registrations = PpdbRegistration::query()
            ->whereNotNull('kelulusan_diverifikasi_at')
            ->where('status_kelulusan', 'lolos')
            ->with('user.studentProfile')
            ->cursor();

        foreach ($registrations as $registration) {
            $user = $registration->user;

            if (! $user instanceof User) {
                continue;
            }

            if ($user->role === 'siswa' && $user->studentProfile !== null) {
                continue;
            }

            $this->convert($registration);
            $dikonversi++;
        }

        return $dikonversi;
    }

    /**
     * NISN disebut hanya jika belum dipakai profil siswa lain.
     */
    private function availableNisn(?string $nisn, ?int $profileId): ?string
    {
        if ($nisn === null) {
            return null;
        }

        $sudahDipakai = StudentProfile::withTrashed()
            ->where('nisn', $nisn)
            ->when($profileId !== null, fn ($query) => $query->whereKeyNot($profileId))
            ->exists();

        return $sudahDipakai ? null : $nisn;
    }

    /**
     * Nomor induk siswa berurutan berdasarkan dua digit tahun masuk.
     */
    private function generateNis(): string
    {
        $prefix = now()->format('y');
        $terakhir = StudentProfile::withTrashed()
            ->where('nis', 'like', $prefix.'%')
            ->orderByDesc('nis')
            ->value('nis');

        $urutan = $terakhir !== null
            ? ((int) substr($terakhir, strlen($prefix))) + 1
            : 1;

        do {
            $nis = $prefix.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
            $urutan++;
        } while (StudentProfile::withTrashed()->where('nis', $nis)->exists());

        return $nis;
    }
}
