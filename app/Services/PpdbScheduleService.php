<?php

namespace App\Services;

use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class PpdbScheduleService
{
    /**
     * Jumlah maksimal calon siswa yang dapat mengikuti tes per hari.
     */
    public const MAKS_PER_HARI = 30;

    /**
     * Jumlah hari yang ditampilkan pada ringkasan kuota.
     */
    public const HARI_RINGKASAN = 14;

    /**
     * Jumlah calon siswa unik yang sudah dijadwalkan pada tanggal tertentu.
     */
    public function terpakaiPadaTanggal(Carbon|string $tanggal): int
    {
        [$mulai, $selesai] = $this->rentangHari($tanggal);

        return PpdbExamAssignment::query()
            ->whereBetween('dijadwalkan_mulai', [$mulai, $selesai])
            ->distinct()
            ->count('ppdb_registration_id');
    }

    /**
     * Sisa kuota tes pada tanggal tertentu.
     */
    public function sisaKuota(Carbon|string $tanggal): int
    {
        return max(0, self::MAKS_PER_HARI - $this->terpakaiPadaTanggal($tanggal));
    }

    /**
     * Apakah calon siswa masih dapat dijadwalkan pada tanggal tersebut.
     *
     * Calon siswa yang sudah memiliki jadwal pada hari yang sama tetap
     * diizinkan karena tidak menambah jumlah orang pada hari itu.
     */
    public function masihTersedia(Carbon|string $tanggal, ?int $kecualiRegistrationId = null): bool
    {
        if ($kecualiRegistrationId !== null && $this->sudahTerjadwalPadaTanggal($tanggal, $kecualiRegistrationId)) {
            return true;
        }

        return $this->terpakaiPadaTanggal($tanggal) < self::MAKS_PER_HARI;
    }

    /**
     * Apakah calon siswa sudah memiliki jadwal pada tanggal tertentu.
     */
    public function sudahTerjadwalPadaTanggal(Carbon|string $tanggal, int $registrationId): bool
    {
        [$mulai, $selesai] = $this->rentangHari($tanggal);

        return PpdbExamAssignment::query()
            ->where('ppdb_registration_id', $registrationId)
            ->whereBetween('dijadwalkan_mulai', [$mulai, $selesai])
            ->exists();
    }

    /**
     * Jumlah calon siswa dari pilihan yang belum terhitung pada tanggal tersebut.
     *
     * @param  array<int, int>  $registrationIds
     */
    public function jumlahBaruPadaTanggal(Carbon|string $tanggal, array $registrationIds): int
    {
        $ids = collect($registrationIds)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return 0;
        }

        [$mulai, $selesai] = $this->rentangHari($tanggal);
        $sudahTerhitung = PpdbExamAssignment::query()
            ->whereBetween('dijadwalkan_mulai', [$mulai, $selesai])
            ->whereIn('ppdb_registration_id', $ids->all())
            ->distinct()
            ->pluck('ppdb_registration_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        return $ids->reject(fn (int $id): bool => in_array($id, $sudahTerhitung, true))->count();
    }

    /**
     * Apakah seluruh calon siswa yang dipilih masih muat pada kuota tanggal tersebut.
     *
     * @param  array<int, int>  $registrationIds
     */
    public function masihTersediaUntukBanyak(Carbon|string $tanggal, array $registrationIds): bool
    {
        return $this->terpakaiPadaTanggal($tanggal)
            + $this->jumlahBaruPadaTanggal($tanggal, $registrationIds) <= self::MAKS_PER_HARI;
    }

    /**
     * Ringkasan kuota harian mulai dari tanggal tertentu.
     *
     * Panitia bebas memilih tanggal berapa pun; ringkasan dimulai dari
     * tanggal yang dipilih agar kuota tanggal tersebut tetap terlihat.
     *
     * @return Collection<int, array{tanggal: Carbon, terpakai: int, sisa: int, penuh: bool}>
     */
    public function ringkasanKuota(Carbon|string|null $tanggalMulai = null, int $hari = self::HARI_RINGKASAN): Collection
    {
        $jumlahHari = max(1, $hari);
        $mulai = $tanggalMulai !== null
            ? Carbon::parse($tanggalMulai)->startOfDay()
            : now()->startOfDay();
        $selesai = $mulai->copy()->addDays($jumlahHari - 1)->endOfDay();

        $terpakai = PpdbExamAssignment::query()
            ->whereBetween('dijadwalkan_mulai', [$mulai, $selesai])
            ->selectRaw('DATE(dijadwalkan_mulai) as tanggal, COUNT(DISTINCT ppdb_registration_id) as jumlah')
            ->groupByRaw('DATE(dijadwalkan_mulai)')
            ->pluck('jumlah', 'tanggal');

        return collect(range(0, $jumlahHari - 1))->map(function (int $offset) use ($mulai, $terpakai): array {
            $tanggal = $mulai->copy()->addDays($offset);
            $jumlah = (int) ($terpakai[$tanggal->toDateString()] ?? 0);

            return [
                'tanggal' => $tanggal,
                'terpakai' => $jumlah,
                'sisa' => max(0, self::MAKS_PER_HARI - $jumlah),
                'penuh' => $jumlah >= self::MAKS_PER_HARI,
            ];
        });
    }

    /**
     * Tanggal terdekat yang masih memiliki sisa kuota, dihitung dari tanggal
     * yang dipilih panitia.
     *
     * @return Collection<int, Carbon>
     */
    public function tanggalAlternatif(int $jumlah = 3, Carbon|string|null $sekitar = null): Collection
    {
        return $this->ringkasanKuota($sekitar)
            ->reject(fn (array $hari): bool => $hari['penuh'])
            ->take($jumlah)
            ->pluck('tanggal')
            ->values();
    }

    /**
     * Pesan galat saat kuota tanggal yang dipilih sudah penuh.
     */
    public function pesanKuotaPenuh(Carbon|string $tanggal): string
    {
        $tanggal = Carbon::parse($tanggal);
        $alternatif = $this->tanggalAlternatif(3, $tanggal)
            ->map(fn (Carbon $hari): string => $hari->translatedFormat('d M Y'))
            ->all();

        $pesan = 'Kuota tes tanggal '.$tanggal->translatedFormat('d F Y')
            .' sudah penuh ('.self::MAKS_PER_HARI.'/'.self::MAKS_PER_HARI.' calon siswa).';

        if ($alternatif === []) {
            return $pesan.' Tidak ada tanggal lain yang masih tersedia dalam '.self::HARI_RINGKASAN.' hari setelah tanggal tersebut.';
        }

        return $pesan.' Silakan pilih tanggal lain yang masih tersedia: '.implode(', ', $alternatif).'.';
    }

    /**
     * Pesan galat saat pilihan calon siswa melebihi sisa kuota tanggal.
     */
    public function pesanKuotaTidakCukup(Carbon|string $tanggal, int $jumlahBaru): string
    {
        $tanggal = Carbon::parse($tanggal);
        $sisa = $this->sisaKuota($tanggal);

        if ($sisa === 0) {
            return $this->pesanKuotaPenuh($tanggal);
        }

        $alternatif = $this->tanggalAlternatif(3, $tanggal)
            ->map(fn (Carbon $hari): string => $hari->translatedFormat('d M Y'))
            ->all();

        $pesan = 'Kuota tes tanggal '.$tanggal->translatedFormat('d F Y')
            .' hanya tersisa '.$sisa.' calon siswa, sedangkan Anda memilih '.$jumlahBaru.' calon siswa baru.';

        if ($alternatif === []) {
            return $pesan.' Tidak ada tanggal lain yang masih tersedia dalam '.self::HARI_RINGKASAN.' hari setelah tanggal tersebut.';
        }

        return $pesan.' Silakan kurangi pilihan atau pilih tanggal lain yang masih tersedia: '.implode(', ', $alternatif).'.';
    }

    /**
     * Simpan jadwal satu calon siswa.
     *
     * @param  array{ppdb_registration_id: int|string, ppdb_exam_id: int|string, dijadwalkan_mulai: string, dijadwalkan_selesai: string}  $data
     */
    public function buatJadwal(array $data, ?int $createdBy): PpdbExamAssignment
    {
        return $this->buatJadwalBanyak(
            [(int) $data['ppdb_registration_id']],
            $data['ppdb_exam_id'],
            $data['dijadwalkan_mulai'],
            $data['dijadwalkan_selesai'],
            $createdBy,
        )->firstOrFail();
    }

    /**
     * Simpan jadwal untuk beberapa calon siswa sekaligus dengan penguncian agar
     * kuota harian tidak terlampaui saat beberapa panitia menyimpan bersamaan.
     *
     * @param  array<int, int>  $registrationIds
     * @return Collection<int, PpdbExamAssignment>
     */
    public function buatJadwalBanyak(
        array $registrationIds,
        int|string $ppdbExamId,
        string $dijadwalkanMulai,
        string $dijadwalkanSelesai,
        ?int $createdBy,
    ): Collection {
        $ids = collect($registrationIds)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            throw ValidationException::withMessages([
                'ppdb_registration_ids' => 'Pilih minimal satu calon siswa.',
            ]);
        }

        $tanggal = Carbon::parse($dijadwalkanMulai)->toDateString();

        try {
            return Cache::lock('ppdb-jadwal-'.$tanggal, 10)->block(
                5,
                function () use ($ids, $ppdbExamId, $dijadwalkanMulai, $dijadwalkanSelesai, $createdBy, $tanggal): Collection {
                    $this->pastikanBelumDijadwalkan($ids, (int) $ppdbExamId);

                    if (! $this->masihTersediaUntukBanyak($tanggal, $ids)) {
                        $jumlahBaru = $this->jumlahBaruPadaTanggal($tanggal, $ids);

                        throw ValidationException::withMessages([
                            'dijadwalkan_mulai' => $jumlahBaru <= 0
                                ? $this->pesanKuotaPenuh($tanggal)
                                : $this->pesanKuotaTidakCukup($tanggal, $jumlahBaru),
                        ]);
                    }

                    return DB::transaction(function () use ($ids, $ppdbExamId, $dijadwalkanMulai, $dijadwalkanSelesai, $createdBy): Collection {
                        PpdbExam::query()->whereKey($ppdbExamId)->lockForUpdate()->first();
                        $this->pastikanBelumDijadwalkan($ids, (int) $ppdbExamId);

                        return collect($ids)->map(fn (int $registrationId): PpdbExamAssignment => PpdbExamAssignment::create([
                            'ppdb_registration_id' => $registrationId,
                            'ppdb_exam_id' => (int) $ppdbExamId,
                            'dijadwalkan_mulai' => $dijadwalkanMulai,
                            'dijadwalkan_selesai' => $dijadwalkanSelesai,
                            'status' => 'terjadwal',
                            'created_by' => $createdBy,
                        ]));
                    });
                }
            );
        } catch (LockTimeoutException) {
            throw ValidationException::withMessages([
                'dijadwalkan_mulai' => 'Jadwal sedang diproses oleh pengguna lain. Silakan coba lagi.',
            ]);
        }
    }

    /**
     * Pastikan calon siswa yang dipilih belum dijadwalkan pada paket tes yang sama.
     *
     * @param  array<int, int>  $registrationIds
     */
    private function pastikanBelumDijadwalkan(array $registrationIds, int $ppdbExamId): void
    {
        $bentrok = PpdbRegistration::query()
            ->whereIn('id', $registrationIds)
            ->whereHas('examAssignments', fn ($query) => $query->where('ppdb_exam_id', $ppdbExamId))
            ->orderBy('nama_lengkap')
            ->pluck('nama_lengkap')
            ->all();

        if ($bentrok !== []) {
            throw ValidationException::withMessages([
                'ppdb_exam_id' => 'Calon siswa berikut sudah dijadwalkan untuk paket tes yang sama: '.implode(', ', $bentrok).'.',
            ]);
        }
    }

    /**
     * Tanggal yang dipilih melalui tautan kuota, atau hari ini bila tidak valid.
     */
    public function tanggalTerpilih(?string $tanggal): Carbon
    {
        if (! is_string($tanggal) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) !== 1) {
            return now()->startOfDay();
        }

        try {
            $hasil = Carbon::parse($tanggal)->startOfDay();
        } catch (Throwable) {
            return now()->startOfDay();
        }

        return $hasil->format('Y-m-d') === $tanggal ? $hasil : now()->startOfDay();
    }

    /**
     * Rentang awal dan akhir hari dari sebuah tanggal.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function rentangHari(Carbon|string $tanggal): array
    {
        $mulai = Carbon::parse($tanggal)->startOfDay();

        return [$mulai, $mulai->copy()->endOfDay()];
    }
}
