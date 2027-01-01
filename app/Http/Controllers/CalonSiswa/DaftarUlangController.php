<?php

namespace App\Http\Controllers\CalonSiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\CalonSiswa\DaftarUlangRequest;
use App\Models\AuditLog;
use App\Models\EmployeeProfile;
use App\Models\LandingPage;
use App\Models\PpdbRegistration;
use App\Services\PpdbKelulusanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DaftarUlangController extends Controller
{
    public function __construct(private readonly PpdbKelulusanService $kelulusanService) {}

    /**
     * Formulir daftar ulang untuk calon siswa yang lolos PPDB.
     */
    public function create(): View|RedirectResponse
    {
        $registration = $this->registrationLolos();

        if ($registration instanceof RedirectResponse) {
            return $registration;
        }

        $landing = LandingPage::konten();

        $kepalaMadrasah = EmployeeProfile::where('jabatan', 'like', '%Kepala Madrasah%')
            ->where('is_active', true)
            ->first();

        return view('calon-siswa.daftar-ulang', [
            'registration' => $registration,
            'landing' => $landing,
            'kepalaMadrasah' => $kepalaMadrasah,
        ]);
    }

    /**
     * Simpan daftar ulang calon siswa.
     */
    public function store(DaftarUlangRequest $request): RedirectResponse
    {
        $registration = $this->registrationLolos();

        if ($registration instanceof RedirectResponse) {
            return $registration;
        }

        $landing = LandingPage::konten();

        if (! $landing->daftarUlangDibuka()) {
            return redirect()
                ->route('calon-siswa.daftar-ulang.create')
                ->with('error', 'Periode daftar ulang sudah ditutup atau belum dibuka.');
        }

        $perbaikanData = $registration->kelulusanSudahDitolak();

        if ($registration->sudahDaftarUlang() && ! $perbaikanData) {
            return redirect()
                ->route('calon-siswa.daftar-ulang.create')
                ->with('error', 'Anda sudah melakukan daftar ulang.');
        }

        $data = $request->safe()->except(['foto', 'kk', 'akta_lahir', 'ktp_ortu']);

        $registration->update([
            ...$data,
            'usia' => PpdbRegistration::hitungUsia(
                isset($data['tanggal_lahir']) ? Carbon::parse($data['tanggal_lahir']) : null,
            ),
            'foto_path' => $request->file('foto')?->store('ppdb/foto', 'public') ?? $registration->foto_path,
            'kk_path' => $request->file('kk')?->store('ppdb/dokumen', 'public') ?? $registration->kk_path,
            'akta_lahir_path' => $request->file('akta_lahir')?->store('ppdb/dokumen', 'public') ?? $registration->akta_lahir_path,
            'ktp_ortu_path' => $request->file('ktp_ortu')?->store('ppdb/dokumen', 'public') ?? $registration->ktp_ortu_path,
            'status' => 'daftar_ulang',
            'daftar_ulang_at' => now(),
            'alasan_penolakan_kelulusan' => null,
            'kelulusan_ditolak_by' => null,
            'kelulusan_ditolak_at' => null,
        ]);

        AuditLog::catat($perbaikanData ? 'ppdb_daftar_ulang_perbaikan' : 'ppdb_daftar_ulang', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
        ]);

        return redirect()
            ->route('calon-siswa.daftar-ulang.create')
            ->with('success', $perbaikanData
                ? 'Perbaikan data berhasil dikirim. Panitia akan memverifikasi ulang data Anda.'
                : 'Daftar ulang berhasil dikirim. Panitia akan memverifikasi data Anda.');
    }

    /**
     * Ambil pendaftaran milik user yang berstatus lolos, atau redirect bila tidak memenuhi syarat.
     */
    private function registrationLolos(): PpdbRegistration|RedirectResponse
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        /** @var PpdbRegistration|null $registration */
        $registration = auth()->user()->ppdbRegistration;

        $landing = LandingPage::konten();

        if (
            $registration === null
            || $registration->status_kelulusan !== 'lolos'
            || ! $landing->pengumumanSudahDiumumkan()
        ) {
            return redirect()
                ->route('calon-siswa.dashboard')
                ->with('error', 'Daftar ulang hanya tersedia bagi calon siswa yang dinyatakan lolos PPDB.');
        }

        return $registration;
    }
}
