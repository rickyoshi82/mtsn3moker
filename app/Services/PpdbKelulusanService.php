<?php

namespace App\Services;

use App\Models\LandingPage;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PpdbKelulusanService
{
    /**
     * Perangkingan akumulasi nilai seluruh tes yang telah diselesaikan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function perangkingan(): array
    {
        $registrations = PpdbRegistration::query()
            ->select([
                'id',
                'nomor_pendaftaran',
                'nama_lengkap',
                'asal_sekolah',
                'peringkat_kelulusan',
                'status_kelulusan',
            ])
            ->withSum(['examAssignments as total_nilai' => fn (Builder $query) => $query->where('status', 'selesai')], 'nilai')
            ->withCount(['examAssignments as jumlah_tes' => fn (Builder $query) => $query->where('status', 'selesai')])
            ->where('status', '!=', 'ditolak')
            ->whereHas('examAssignments', fn (Builder $query) => $query->where('status', 'selesai'))
            ->orderByDesc('total_nilai')
            ->orderBy('nama_lengkap')
            ->get();

        $peringkat = 0;
        $posisi = 0;
        $nilaiSebelumnya = null;

        return $registrations->map(function (PpdbRegistration $registration) use (&$peringkat, &$posisi, &$nilaiSebelumnya): array {
            $posisi++;
            $nilai = (float) ($registration->total_nilai ?? 0);

            if ($nilaiSebelumnya === null || $nilai !== $nilaiSebelumnya) {
                $peringkat = $posisi;
                $nilaiSebelumnya = $nilai;
            }

            return [
                'id' => $registration->id,
                'nomor_pendaftaran' => $registration->nomor_pendaftaran,
                'nama_lengkap' => $registration->nama_lengkap,
                'asal_sekolah' => $registration->asal_sekolah,
                'total_nilai' => $nilai,
                'jumlah_tes' => (int) $registration->jumlah_tes,
                'peringkat' => $peringkat,
                'status_kelulusan' => $registration->status_kelulusan,
                'peringkat_kelulusan' => $registration->peringkat_kelulusan,
            ];
        })->all();
    }

    /**
     * Baris pengaturan PPDB aktif.
     */
    public function landing(): LandingPage
    {
        return LandingPage::query()->first() ?? LandingPage::create(LandingPage::KONTEN_BAWAAN);
    }

    /**
     * Kuota PPDB yang sudah ditetapkan panitia.
     */
    public function kuota(): ?int
    {
        return $this->landing()->ppdb_kuota;
    }

    /**
     * Simpan kuota PPDB.
     */
    public function simpanKuota(int $kuota): void
    {
        $this->landing()->update(['ppdb_kuota' => $kuota]);
    }

    /**
     * Simpan jadwal pengumuman kelulusan.
     */
    public function simpanPengumuman(?string $tanggal): void
    {
        $this->landing()->update([
            'ppdb_pengumuman_kelulusan_pada' => $tanggal,
        ]);
    }

    /**
     * Jadwal pengumuman kelulusan.
     */
    public function pengumumanAt(): ?Carbon
    {
        return $this->landing()->ppdb_pengumuman_kelulusan_pada;
    }

    /**
     * Apakah hasil kelulusan sudah boleh diumumkan.
     */
    public function pengumumanSudahDiumumkan(): bool
    {
        return $this->landing()->pengumumanSudahDiumumkan();
    }

    /**
     * Ringkasan status kelulusan.
     *
     * @return array<string, mixed>
     */
    public function ringkasan(): array
    {
        $landing = $this->landing();
        $jumlah = PpdbRegistration::query()
            ->selectRaw('status_kelulusan, COUNT(*) as jumlah')
            ->whereNotNull('status_kelulusan')
            ->groupBy('status_kelulusan')
            ->pluck('jumlah', 'status_kelulusan');

        return [
            'kuota' => $landing->ppdb_kuota,
            'ditetapkan_at' => $landing->ppdb_kelulusan_ditetapkan_at,
            'pengumuman_at' => $landing->ppdb_pengumuman_kelulusan_pada,
            'sudah_diumumkan' => $landing->pengumumanSudahDiumumkan(),
            'status_ppdb' => $landing->ppdb_status,
            'tanggal_tutup' => $landing->ppdb_tanggal_tutup,
            'lolos' => (int) ($jumlah['lolos'] ?? 0),
            'tidak_lolos' => (int) ($jumlah['tidak_lolos'] ?? 0),
            'peserta' => (int) $jumlah->sum(),
        ];
    }

    /**
     * Apakah kelulusan sudah waktunya ditetapkan secara otomatis.
     */
    public function bolehDitetapkanOtomatis(): bool
    {
        $landing = $this->landing();

        if ($landing->ppdb_kelulusan_ditetapkan_at !== null || $landing->ppdb_kuota === null) {
            return false;
        }

        if (! PpdbExamAssignment::query()->where('status', 'selesai')->exists()) {
            return false;
        }

        if ($this->masihAdaTesBelumSelesai()) {
            return false;
        }

        if ($landing->ppdb_status === 'tutup') {
            return true;
        }

        $tutupPada = $landing->ppdbTutupPada();

        if ($tutupPada !== null && now()->greaterThanOrEqualTo($tutupPada)) {
            return true;
        }

        $pengumumanPada = $landing->ppdb_pengumuman_kelulusan_pada;

        return $pengumumanPada !== null && now()->greaterThanOrEqualTo($pengumumanPada);
    }

    /**
     * Tetapkan kelulusan bila jadwal penutupan/pengumuman sudah tiba, atau
     * hitung ulang bila ada nilai tes baru setelah penetapan sebelumnya.
     */
    public function pastikanKelulusanDitetapkan(): void
    {
        $landing = $this->landing();

        if ($this->bolehDitetapkanOtomatis()) {
            $this->tetapkan();

            return;
        }

        if ($landing->ppdb_kelulusan_ditetapkan_at === null || $landing->ppdb_kuota === null) {
            return;
        }

        if ($this->masihAdaTesBelumSelesai()) {
            return;
        }

        $adaNilaiBaru = PpdbExamAssignment::query()
            ->where('status', 'selesai')
            ->where('finished_at', '>', $landing->ppdb_kelulusan_ditetapkan_at)
            ->exists();

        if ($adaNilaiBaru) {
            $this->tetapkan();
        }
    }

    /**
     * Apakah masih ada jadwal tes yang belum selesai dan belum berakhir.
     */
    private function masihAdaTesBelumSelesai(): bool
    {
        return PpdbExamAssignment::query()
            ->whereIn('status', ['terjadwal', 'berlangsung'])
            ->where('dijadwalkan_selesai', '>=', now())
            ->whereHas('registration', fn (Builder $query) => $query->where('status', '!=', 'ditolak'))
            ->exists();
    }

    /**
     * Tetapkan kelulusan berdasarkan kuota PPDB.
     *
     * @return int Jumlah peserta yang masuk perangkingan.
     */
    public function tetapkan(): int
    {
        $landing = $this->landing();
        $kuota = $landing->ppdb_kuota;

        if ($kuota === null) {
            return 0;
        }

        $ranking = $this->perangkingan();
        $waktu = now();

        DB::transaction(function () use ($ranking, $kuota, $landing, $waktu): void {
            PpdbRegistration::query()->update([
                'peringkat_kelulusan' => null,
                'nilai_akumulasi' => null,
                'status_kelulusan' => null,
                'kelulusan_ditetapkan_at' => null,
            ]);

            foreach ($ranking as $peserta) {
                PpdbRegistration::query()->whereKey($peserta['id'])->update([
                    'peringkat_kelulusan' => $peserta['peringkat'],
                    'nilai_akumulasi' => $peserta['total_nilai'],
                    'status_kelulusan' => $peserta['peringkat'] <= $kuota ? 'lolos' : 'tidak_lolos',
                    'kelulusan_ditetapkan_at' => $waktu,
                ]);
            }

            PpdbRegistration::query()
                ->whereNotIn('id', array_column($ranking, 'id'))
                ->where('status', '!=', 'ditolak')
                ->update([
                    'status_kelulusan' => 'tidak_lolos',
                    'kelulusan_ditetapkan_at' => $waktu,
                ]);

            $landing->update([
                'ppdb_status' => 'tutup',
                'ppdb_kelulusan_ditetapkan_at' => $waktu,
            ]);
        });

        return count($ranking);
    }
}
