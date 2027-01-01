<?php

namespace App\Http\Controllers\Ppdb;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\RegistrationRequest;
use App\Models\AuditLog;
use App\Models\PpdbRegistration;
use App\Models\User;
use App\Services\PpdbKelulusanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(private readonly PpdbKelulusanService $kelulusanService) {}

    /**
     * Halaman informasi PPDB.
     */
    public function landing(): View
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        return view('ppdb.landing', [
            'jumlahPendaftar' => PpdbRegistration::query()->count(),
            'jumlahTerverifikasi' => PpdbRegistration::query()->terverifikasi()->count(),
            'liveScores' => $this->kelulusanService->perangkingan(),
            'liveScoreDiperbarui' => now(),
            'pengumumanSudahDiumumkan' => $this->kelulusanService->pengumumanSudahDiumumkan(),
            'pengumumanAt' => $this->kelulusanService->pengumumanAt(),
        ]);
    }

    /**
     * Data perangkingan live score dalam format JSON.
     */
    public function liveScores(): JsonResponse
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        return response()->json([
            'scores' => $this->kelulusanService->perangkingan(),
            'updated_at' => now()->toIso8601String(),
            'sudah_diumumkan' => $this->kelulusanService->pengumumanSudahDiumumkan(),
        ]);
    }

    /**
     * Formulir pendaftaran calon siswa.
     */
    public function create(): View
    {
        return view('ppdb.register');
    }

    /**
     * Simpan pendaftaran calon siswa beserta akun login-nya.
     */
    public function store(RegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'calon_siswa',
                'is_active' => true,
            ]);

            PpdbRegistration::create([
                'user_id' => $user->id,
                'nomor_pendaftaran' => $this->generateNomorPendaftaran(),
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
            ]);

            return $user;
        });

        Auth::login($user);

        AuditLog::catat('ppdb_register', $user, [
            'nomor_pendaftaran' => $user->ppdbRegistration?->nomor_pendaftaran,
        ]);

        return redirect()
            ->route('calon-siswa.dashboard')
            ->with('success', 'Pendaftaran PPDB berhasil dikirim. Menunggu verifikasi panitia.');
    }

    /**
     * Buat nomor pendaftaran unik.
     */
    private function generateNomorPendaftaran(): string
    {
        do {
            $nomor = 'PPDB-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (PpdbRegistration::query()->where('nomor_pendaftaran', $nomor)->exists());

        return $nomor;
    }
}
