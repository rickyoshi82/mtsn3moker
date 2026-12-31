<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\EmployeeProfile;
use App\Models\PpdbRegistration;
use App\Models\StudentProfile;
use App\Services\PpdbKelulusanService;
use App\Services\PpdbStudentConversionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GraduationVerificationController extends Controller
{
    public function __construct(
        private readonly PpdbKelulusanService $kelulusanService,
        private readonly PpdbStudentConversionService $conversionService,
    ) {}

    /**
     * Daftar calon siswa yang lolos PPDB untuk diverifikasi daftar ulangnya.
     */
    public function index(Request $request): View
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        $registrations = PpdbRegistration::query()
            ->lolos()
            ->with(['user', 'kelulusanVerifier'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                match ($request->input('status')) {
                    'belum_daftar_ulang' => $query->whereNull('daftar_ulang_at'),
                    'menunggu_verifikasi' => $query->whereNotNull('daftar_ulang_at')
                        ->whereNull('kelulusan_diverifikasi_at')
                        ->whereNull('kelulusan_ditolak_at'),
                    'ditolak' => $query->whereNotNull('kelulusan_ditolak_at'),
                    'terverifikasi' => $query->whereNotNull('kelulusan_diverifikasi_at'),
                    default => null,
                };
            })
            ->orderByRaw('CASE WHEN daftar_ulang_at IS NOT NULL AND kelulusan_diverifikasi_at IS NULL AND kelulusan_ditolak_at IS NULL THEN 0 WHEN kelulusan_ditolak_at IS NOT NULL THEN 1 ELSE 2 END')
            ->orderBy('peringkat_kelulusan')
            ->paginate(15)
            ->withQueryString();

        $base = PpdbRegistration::query()->lolos();

        return view('ppdb.manage.graduation-verifications.index', [
            'registrations' => $registrations,
            'kelulusan' => $this->kelulusanService->ringkasan(),
            'summary' => [
                'lolos' => (clone $base)->count(),
                'belum_daftar_ulang' => (clone $base)->whereNull('daftar_ulang_at')->count(),
                'menunggu_verifikasi' => (clone $base)->menungguVerifikasiKelulusan()->count(),
                'ditolak' => (clone $base)->whereNotNull('kelulusan_ditolak_at')->count(),
                'terverifikasi' => (clone $base)->whereNotNull('kelulusan_diverifikasi_at')->count(),
            ],
        ]);
    }

    /**
     * Detail calon siswa lolos beserta data daftar ulangnya.
     */
    public function show(PpdbRegistration $registration): View
    {
        abort_unless($registration->status_kelulusan === 'lolos', 404);

        $registration->load(['user', 'verifier', 'kelulusanVerifier', 'kelulusanRejector', 'examAssignments.exam']);

        return view('ppdb.manage.graduation-verifications.show', [
            'registration' => $registration,
            'daftarUlangInfo' => $this->kelulusanService->landing()->ppdb_daftar_ulang_info,
        ]);
    }

    /**
     * Halaman cetak data calon siswa (desain formulir daftar ulang).
     */
    public function cetak(PpdbRegistration $registration): View
    {
        abort_unless($registration->status_kelulusan === 'lolos', 404);

        $registration->load('user');

        $kepalaMadrasah = EmployeeProfile::where('jabatan', 'like', '%Kepala Madrasah%')
            ->where('is_active', true)
            ->first();

        return view('ppdb.manage.graduation-verifications.cetak', [
            'registration' => $registration,
            'kepalaMadrasah' => $kepalaMadrasah,
            'dicetakOleh' => auth()->user()?->name ?? 'Sistem',
            'dicetakPada' => now()->translatedFormat('d F Y, H:i').' WIB',
        ]);
    }

    /**
     * Verifikasi kelulusan calon siswa yang sudah daftar ulang.
     */
    public function verify(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        if ($registration->status_kelulusan !== 'lolos') {
            return back()->with('error', 'Hanya calon siswa yang berstatus lolos yang dapat diverifikasi kelulusannya.');
        }

        if (! $registration->sudahDaftarUlang()) {
            return back()->with('error', 'Calon siswa belum melakukan daftar ulang.');
        }

        if ($registration->kelulusanSudahDiverifikasi()) {
            return back()->with('error', 'Kelulusan calon siswa ini sudah diverifikasi.');
        }

        if ($registration->kelulusanSudahDitolak()) {
            return back()->with('error', 'Calon siswa sedang diminta memperbaiki data daftar ulang. Kelulusan dapat diverifikasi kembali setelah perbaikan data dikirim.');
        }

        $student = DB::transaction(function () use ($request, $registration): ?StudentProfile {
            $registration->update([
                'kelulusan_diverifikasi_by' => $request->user()->id,
                'kelulusan_diverifikasi_at' => now(),
            ]);

            return $this->conversionService->convert($registration);
        });

        AuditLog::catat('verify_ppdb_graduation', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
            'nis' => $student?->nis,
        ]);

        return redirect()
            ->route('ppdb.manage.graduation-verifications.show', $registration)
            ->with('success', 'Kelulusan berhasil diverifikasi. Calon siswa resmi diterima dan akunnya kini berstatus Siswa.');
    }

    /**
     * Tolak kelulusan calon siswa dengan alasan penolakan.
     */
    public function reject(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'alasan_penolakan_kelulusan' => ['required', 'string', 'max:1000'],
        ], [], [
            'alasan_penolakan_kelulusan' => 'Alasan Penolakan Kelulusan',
        ]);

        if ($registration->status_kelulusan !== 'lolos') {
            return back()->with('error', 'Hanya calon siswa yang berstatus lolos yang dapat ditolak kelulusannya.');
        }

        if (! $registration->sudahDaftarUlang()) {
            return back()->with('error', 'Calon siswa belum melakukan daftar ulang.');
        }

        if ($registration->kelulusanSudahDiverifikasi()) {
            return back()->with('error', 'Kelulusan calon siswa ini sudah diverifikasi sehingga tidak dapat ditolak.');
        }

        if ($registration->kelulusanSudahDitolak()) {
            return back()->with('error', 'Calon siswa sudah ditolak verifikasinya dan sedang diminta memperbaiki data daftar ulang.');
        }

        $registration->update([
            'alasan_penolakan_kelulusan' => $data['alasan_penolakan_kelulusan'],
            'kelulusan_ditolak_by' => $request->user()->id,
            'kelulusan_ditolak_at' => now(),
            'kelulusan_diverifikasi_by' => null,
            'kelulusan_diverifikasi_at' => null,
        ]);

        AuditLog::catat('reject_ppdb_graduation', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
            'alasan' => $data['alasan_penolakan_kelulusan'],
        ]);

        return redirect()
            ->route('ppdb.manage.graduation-verifications.show', $registration)
            ->with('success', 'Verifikasi kelulusan ditolak. Calon siswa tetap berstatus lolos dan diminta memperbaiki data daftar ulang.');
    }

    /**
     * Batalkan verifikasi kelulusan agar dapat diperiksa ulang.
     */
    public function resetVerification(PpdbRegistration $registration): RedirectResponse
    {
        if (! $registration->kelulusanSudahDiverifikasi()) {
            return back()->with('error', 'Kelulusan calon siswa ini belum diverifikasi.');
        }

        DB::transaction(function () use ($registration): void {
            $registration->update([
                'kelulusan_diverifikasi_by' => null,
                'kelulusan_diverifikasi_at' => null,
            ]);

            $this->conversionService->revert($registration);
        });

        AuditLog::catat('reset_ppdb_graduation_verification', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
        ]);

        return redirect()
            ->route('ppdb.manage.graduation-verifications.show', $registration)
            ->with('success', 'Verifikasi kelulusan dibatalkan. Calon siswa kembali berstatus Calon Siswa dan akunnya dapat diperiksa ulang.');
    }
}
