<?php

namespace App\Http\Controllers\CalonSiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\UpdateRegistrationRequest;
use App\Models\AuditLog;
use App\Models\PpdbRegistration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Form edit data pendaftaran yang ditolak.
     */
    public function edit(): View
    {
        /** @var User $user */
        $user = auth()->user();
        $registration = $user->ppdbRegistration;

        abort_if($registration === null, 404, 'Data pendaftaran tidak ditemukan.');
        abort_if($registration->status !== 'ditolak', 403, 'Hanya pendaftaran yang ditolak yang dapat diperbaiki.');

        return view('calon-siswa.registration.edit', [
            'registration' => $registration,
        ]);
    }

    /**
     * Update data pendaftaran yang ditolak dan kirim ulang untuk verifikasi.
     */
    public function update(UpdateRegistrationRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $registration = $user->ppdbRegistration;

        abort_if($registration === null, 404, 'Data pendaftaran tidak ditemukan.');
        abort_if($registration->status !== 'ditolak', 403, 'Hanya pendaftaran yang ditolak yang dapat diperbaiki.');

        $data = $request->validated();

        DB::transaction(function () use ($registration, $data, $user): void {
            // Update user email jika berubah
            if (isset($data['email']) && $data['email'] !== $user->email) {
                $user->update(['email' => $data['email']]);
            }

            // Update registration data dan reset status ke menunggu verifikasi
            $registration->update([
                'nama_lengkap' => $data['nama_lengkap'],
                'nisn' => $data['nisn'] ?? null,
                'nik' => $data['nik'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'usia' => PpdbRegistration::hitungUsia(
                    isset($data['tanggal_lahir']) ? Carbon::parse($data['tanggal_lahir']) : null,
                ),
                'agama' => $data['agama'],
                'alamat' => $data['alamat'] ?? null,
                'no_hp' => $data['no_hp'],
                'asal_sekolah' => $data['asal_sekolah'],
                'nama_ayah' => $data['nama_ayah'] ?? null,
                'pekerjaan_ayah' => $data['pekerjaan_ayah'] ?? null,
                'nama_ibu' => $data['nama_ibu'] ?? null,
                'pekerjaan_ibu' => $data['pekerjaan_ibu'] ?? null,
                'no_hp_ortu' => $data['no_hp_ortu'] ?? null,
                'status' => 'menunggu_verifikasi',
                'catatan_verifikasi' => null,
                'verified_by' => null,
                'verified_at' => null,
            ]);

            $user->update(['name' => $data['nama_lengkap']]);
        });

        AuditLog::catat('ppdb_registration_resubmit', $user, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
        ]);

        return redirect()
            ->route('calon-siswa.dashboard')
            ->with('success', 'Data pendaftaran berhasil diperbaiki dan dikirim ulang untuk verifikasi.');
    }
}
