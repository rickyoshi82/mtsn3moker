<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LandingPage;
use App\Models\PpdbExam;
use App\Models\PpdbRegistration;
use App\Services\PpdbScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Daftar pendaftar PPDB.
     */
    public function index(Request $request): View
    {
        $registrations = PpdbRegistration::query()
            ->with('user')
            ->withCount('examAssignments')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('ppdb.manage.registrations.index', [
            'registrations' => $registrations,
            'statuses' => PpdbRegistration::STATUS_LABELS,
            'summary' => [
                'total' => PpdbRegistration::count(),
                'menunggu' => PpdbRegistration::menungguVerifikasi()->count(),
                'terverifikasi' => PpdbRegistration::terverifikasi()->count(),
            ],
        ]);
    }

    /**
     * Detail pendaftar beserta jadwal tesnya.
     */
    public function show(Request $request, PpdbRegistration $registration, PpdbScheduleService $scheduleService): View
    {
        $registration->load(['user', 'verifier', 'examAssignments.exam']);
        $tanggal = $request->query('tanggal');
        $tanggalTerpilih = $scheduleService->tanggalTerpilih(is_string($tanggal) ? $tanggal : null);

        return view('ppdb.manage.registrations.show', [
            'registration' => $registration,
            'exams' => PpdbExam::query()
                ->terbit()
                ->withCount('questions')
                ->orderBy('nama')
                ->get(),
            'kuotaHarian' => $scheduleService->ringkasanKuota($tanggalTerpilih),
            'tanggalTerpilih' => $tanggalTerpilih,
            'maksPerHari' => PpdbScheduleService::MAKS_PER_HARI,
        ]);
    }

    /**
     * Verifikasi pendaftaran calon siswa.
     */
    public function verify(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        if ($registration->isTerverifikasi() || $registration->status === 'daftar_ulang') {
            return redirect()
                ->route('ppdb.manage.registrations.show', $registration)
                ->with('error', 'Pendaftaran ini sudah diverifikasi.');
        }

        $registration->update([
            'status' => 'terverifikasi',
            'catatan_verifikasi' => null,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        AuditLog::catat('verify_ppdb_registration', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
        ]);

        return redirect()
            ->route('ppdb.manage.registrations.show', $registration)
            ->with('success', 'Pendaftaran berhasil diverifikasi. Calon siswa dapat dijadwalkan tes.');
    }

    /**
     * Tolak pendaftaran calon siswa.
     */
    public function reject(Request $request, PpdbRegistration $registration): RedirectResponse
    {
        if ($registration->examAssignments()->exists()) {
            return redirect()
                ->route('ppdb.manage.registrations.show', $registration)
                ->with('error', 'Pendaftaran tidak dapat ditolak karena calon siswa sudah dijadwalkan tes.');
        }

        $data = $request->validate([
            'catatan_verifikasi' => ['required', 'string', 'max:1000'],
        ], [], [
            'catatan_verifikasi' => 'Catatan Penolakan',
        ]);

        $registration->update([
            'status' => 'ditolak',
            'catatan_verifikasi' => $data['catatan_verifikasi'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        AuditLog::catat('reject_ppdb_registration', $registration, [
            'nomor_pendaftaran' => $registration->nomor_pendaftaran,
            'alasan' => $data['catatan_verifikasi'],
        ]);

        return redirect()
            ->route('ppdb.manage.registrations.show', $registration)
            ->with('success', 'Pendaftaran ditolak dengan catatan.');
    }

    /**
     * Reset semua data PPDB (hapus semua data kecuali yang sudah menjadi siswa).
     */
    public function resetPpdb(Request $request): RedirectResponse|JsonResponse
    {
        // Password verification (required)
        $data = $request->validate([
            'password' => ['required', 'string'],
        ], [], [
            'password' => 'Password',
        ]);

        if (! Hash::check($data['password'], $request->user()->password)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Password admin salah. Verifikasi gagal.'], 403);
            }

            return back()->with('error', 'Password admin salah. Verifikasi gagal.');
        }

        DB::transaction(function () use ($request): void {
            // Hapus semua akun calon siswa (cascade delete their registrations, assignments, answers)
            DB::table('users')
                ->where('role', 'calon_siswa')
                ->delete();

            // Hapus semua registrasi PPDB yang tersisa (dari siswa yang sudah diverifikasi)
            PpdbRegistration::query()->delete();

            // Hapus semua paket tes dan soal (cascade delete questions)
            PpdbExam::query()->forceDelete();

            // Reset status PPDB di landing page
            LandingPage::query()->update([
                'ppdb_status' => 'tutup',
                'ppdb_kelulusan_ditetapkan_at' => null,
                'ppdb_pengumuman_kelulusan_pada' => null,
                'ppdb_daftar_ulang_info' => null,
                'ppdb_daftar_ulang_mulai' => null,
                'ppdb_daftar_ulang_selesai' => null,
            ]);

            AuditLog::catat('reset_ppdb', null, [
                'performed_by' => $request->user()->name,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Semua data PPDB berhasil direset.',
            ]);
        }

        return redirect()
            ->route('ppdb.manage.registrations.index')
            ->with('success', 'Semua data PPDB berhasil direset. Data calon siswa yang sudah menjadi siswa tetap dipertahankan.');
    }
}
