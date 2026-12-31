<?php

namespace App\Services;

use App\Models\PpdbExam;
use App\Models\PpdbExamAnswer;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbQuestion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PpdbExamService
{
    /**
     * Alasan jadwal tes belum/sudah tidak dapat dikerjakan.
     */
    public function alasanTidakBisaMengerjakan(PpdbExamAssignment $assignment): ?string
    {
        if (! in_array($assignment->registration->status, ['terverifikasi', 'daftar_ulang'], true)) {
            return 'Pendaftaran Anda belum diverifikasi panitia PPDB.';
        }

        if (! $assignment->exam?->isTerbit()) {
            return 'Paket tes belum diterbitkan oleh panitia.';
        }

        if ($assignment->status === 'selesai') {
            return 'Tes sudah selesai dikerjakan.';
        }

        if (now()->lessThan($assignment->dijadwalkan_mulai)) {
            return 'Tes belum dimulai. Jadwal Anda: '.$assignment->dijadwalkan_mulai->translatedFormat('d F Y, H:i').' WIB.';
        }

        if (now()->greaterThan($assignment->dijadwalkan_selesai)) {
            return 'Jadwal tes sudah berakhir.';
        }

        if ($assignment->exam->questions()->doesntExist()) {
            return 'Paket tes belum memiliki soal.';
        }

        return null;
    }

    /**
     * Mulai pengerjaan tes. Mengembalikan pesan galat bila tidak diizinkan.
     */
    public function mulai(PpdbExamAssignment $assignment): ?string
    {
        if ($assignment->status === 'berlangsung') {
            $this->siapkanUrutanAcak($assignment);

            return null;
        }

        if ($alasan = $this->alasanTidakBisaMengerjakan($assignment)) {
            return $alasan;
        }

        $assignment->update([
            'status' => 'berlangsung',
            'started_at' => now(),
        ]);

        $this->siapkanUrutanAcak($assignment);

        return null;
    }

    /**
     * Daftar soal untuk jadwal tes sesuai urutan nomor dan urutan pilihan
     * jawaban milik calon siswa.
     *
     * @return Collection<int, PpdbQuestion>
     */
    public function soalUntukAssignment(PpdbExamAssignment $assignment): Collection
    {
        $exam = $assignment->exam ?? $assignment->load('exam')->exam;

        if (! $exam) {
            return collect();
        }

        $questions = $exam->questions()->get();

        if (! $exam->acak_soal || $questions->isEmpty()) {
            return $questions;
        }

        $acak = $this->siapkanUrutanAcak($assignment, $questions);
        $urutanPilihan = $acak['pilihan'];
        $urutanSoal = $acak['soal'];

        $soalTampil = $questions->map(function (PpdbQuestion $question) use ($urutanPilihan): PpdbQuestion {
            $soal = clone $question;
            $pilihanAsli = $question->pilihan ?? [];
            $urutan = $urutanPilihan[$question->id]
                ?? $urutanPilihan[(string) $question->id]
                ?? $this->urutanPilihanSoal($question, []);
            $pilihanTampil = [];

            foreach (PpdbQuestion::LABEL_PILIHAN as $posisi => $label) {
                $kunciAsli = $urutan[$posisi] ?? null;

                if ($kunciAsli !== null && array_key_exists($kunciAsli, $pilihanAsli)) {
                    $pilihanTampil[$label] = $pilihanAsli[$kunciAsli];
                }
            }

            $soal->setAttribute('pilihan', $pilihanTampil);

            return $soal;
        })->keyBy('id');

        $terurut = collect($urutanSoal)
            ->map(fn (int $id): ?PpdbQuestion => $soalTampil->get($id))
            ->filter()
            ->values();

        if ($terurut->count() < $soalTampil->count()) {
            $terurut = $terurut
                ->concat($soalTampil->except($terurut->pluck('id')->all())->values())
                ->values();
        }

        return $terurut;
    }

    /**
     * Susun dan simpan urutan soal serta urutan pilihan jawaban acak milik
     * satu jadwal tes.
     *
     * Token soal menjadi benih pengacakan sekaligus membedakan urutan setiap
     * calon siswa. Urutan disimpan agar tetap konsisten saat halaman dimuat
     * ulang, dan kandidat urutan dipilih yang paling sedikit memiliki urutan
     * sama dengan peserta lain.
     *
     * @param  Collection<int, PpdbQuestion>|null  $questions
     * @return array{pilihan: array<int, array<int, string>>, soal: array<int, int>}
     */
    public function siapkanUrutanAcak(PpdbExamAssignment $assignment, ?Collection $questions = null): array
    {
        $exam = $assignment->exam ?? $assignment->load('exam')->exam;

        if (! $exam || ! $exam->acak_soal) {
            return ['pilihan' => [], 'soal' => []];
        }

        $questions ??= $exam->questions()->get();

        if ($questions->isEmpty()) {
            return ['pilihan' => [], 'soal' => []];
        }

        return DB::transaction(function () use ($assignment, $exam, $questions): array {
            PpdbExam::query()->whereKey($exam->id)->lockForUpdate()->first();

            $assignment->refresh();

            $token = filled($assignment->token_soal)
                ? $assignment->token_soal
                : $this->buatTokenSoal();

            $tersimpan = is_array($assignment->urutan_pilihan)
                ? $assignment->urutan_pilihan
                : [];

            $urutanPilihan = [];

            foreach ($questions as $question) {
                $pilihanAsli = array_map('strval', array_keys($question->pilihan ?? []));
                sort($pilihanAsli);

                if ($pilihanAsli === []) {
                    continue;
                }

                $urutanLama = $tersimpan[$question->id] ?? $tersimpan[(string) $question->id] ?? null;
                $urutanLama = is_array($urutanLama) ? array_map('strval', array_values($urutanLama)) : [];
                $valid = [];

                foreach ($urutanLama as $kunci) {
                    if (in_array($kunci, $pilihanAsli, true) && ! in_array($kunci, $valid, true)) {
                        $valid[] = $kunci;
                    }
                }

                if ($urutanLama === [] || $valid === []) {
                    $urutanBaru = $this->acakPilihanUnik($pilihanAsli, $token, $exam->id, $assignment->id, $question->id);
                } elseif (count($valid) === count($pilihanAsli)) {
                    $urutanBaru = $valid;
                } else {
                    $tambahan = array_values(array_diff($pilihanAsli, $valid));
                    $this->acakDenganToken($tambahan, $token.'-'.$question->id.'-tambahan');
                    $urutanBaru = array_merge($valid, $tambahan);
                }

                $urutanPilihan[$question->id] = $urutanBaru;
            }

            $idSoal = $questions->pluck('id')->map(fn ($id): int => (int) $id)->values()->all();
            $tersimpanSoal = is_array($assignment->urutan_soal) ? $assignment->urutan_soal : [];
            $urutanSoal = $this->susunUrutanSoal($idSoal, $tersimpanSoal, $token, $exam->id, $assignment->id);

            if ($assignment->token_soal !== $token
                || $assignment->urutan_pilihan !== $urutanPilihan
                || $assignment->urutan_soal !== $urutanSoal) {
                $assignment->forceFill([
                    'token_soal' => $token,
                    'urutan_pilihan' => $urutanPilihan,
                    'urutan_soal' => $urutanSoal,
                ])->save();
            }

            return ['pilihan' => $urutanPilihan, 'soal' => $urutanSoal];
        });
    }

    /**
     * Susun dan simpan urutan pilihan jawaban acak milik satu jadwal tes.
     *
     * @param  Collection<int, PpdbQuestion>|null  $questions
     * @return array<int, array<int, string>>
     */
    public function siapkanUrutanPilihan(PpdbExamAssignment $assignment, ?Collection $questions = null): array
    {
        return $this->siapkanUrutanAcak($assignment, $questions)['pilihan'];
    }

    /**
     * Huruf kunci jawaban benar sesuai urutan pilihan yang dilihat peserta.
     */
    public function kunciTampilan(PpdbExamAssignment $assignment, PpdbQuestion $question): ?string
    {
        $jawabanBenar = $question->jawaban_benar;

        if (! is_string($jawabanBenar) || $jawabanBenar === '') {
            return null;
        }

        $tersimpan = is_array($assignment->urutan_pilihan) ? $assignment->urutan_pilihan : [];
        $urutan = $this->urutanPilihanSoal($question, $tersimpan);
        $posisi = array_search($jawabanBenar, $urutan, true);

        if ($posisi === false) {
            return $jawabanBenar;
        }

        return PpdbQuestion::LABEL_PILIHAN[$posisi] ?? $jawabanBenar;
    }

    /**
     * Pilih urutan pilihan acak yang meminimalkan posisi sama dengan peserta lain.
     *
     * @param  array<int, string>  $kunciPilihan
     * @return array<int, string>
     */
    private function acakPilihanUnik(array $kunciPilihan, string $token, int $examId, int $assignmentId, int $questionId): array
    {
        if (count($kunciPilihan) <= 1) {
            return $kunciPilihan;
        }

        $urutanLain = PpdbExamAssignment::query()
            ->where('ppdb_exam_id', $examId)
            ->whereKeyNot($assignmentId)
            ->whereNotNull('urutan_pilihan')
            ->get(['urutan_pilihan'])
            ->map(function (PpdbExamAssignment $item) use ($questionId): ?array {
                $semua = is_array($item->urutan_pilihan) ? $item->urutan_pilihan : [];
                $urutan = $semua[$questionId] ?? $semua[(string) $questionId] ?? null;

                return is_array($urutan) ? array_map('strval', array_values($urutan)) : null;
            })
            ->filter()
            ->values()
            ->all();

        $terbaik = $kunciPilihan;
        $skorTerbaik = PHP_INT_MAX;

        for ($percobaan = 0; $percobaan < 200; $percobaan++) {
            $kandidat = $kunciPilihan;
            $this->acakDenganToken($kandidat, $token.'-soal-'.$questionId.'-'.$percobaan);

            $skor = 0;

            foreach ($urutanLain as $urutan) {
                if ($urutan === $kandidat) {
                    $skor += count($kandidat) * max(1, count($urutanLain));
                }

                foreach ($kandidat as $posisi => $kunci) {
                    if (($urutan[$posisi] ?? null) === $kunci) {
                        $skor++;
                    }
                }
            }

            if ($skor < $skorTerbaik) {
                $skorTerbaik = $skor;
                $terbaik = $kandidat;
            }

            if ($skorTerbaik === 0) {
                break;
            }
        }

        return $terbaik;
    }

    /**
     * Pilih urutan soal yang berbeda dari urutan peserta lain.
     *
     * @param  array<int, int>  $idSoal
     * @return array<int, int>
     */
    private function acakSoalUnik(array $idSoal, string $token, int $examId, int $assignmentId): array
    {
        $idSoal = array_map('intval', array_values($idSoal));

        if (count($idSoal) <= 1) {
            return $idSoal;
        }

        $idTerurut = $idSoal;
        sort($idTerurut);

        $urutanLain = PpdbExamAssignment::query()
            ->where('ppdb_exam_id', $examId)
            ->whereKeyNot($assignmentId)
            ->whereNotNull('urutan_soal')
            ->get(['urutan_soal'])
            ->map(function (PpdbExamAssignment $item) use ($idTerurut): ?array {
                $semua = is_array($item->urutan_soal) ? $item->urutan_soal : [];
                $urutan = array_map('intval', array_values($semua));

                if (count($urutan) !== count($idTerurut)) {
                    return null;
                }

                $urutTerurut = $urutan;
                sort($urutTerurut);

                return $urutTerurut === $idTerurut ? $urutan : null;
            })
            ->filter()
            ->values()
            ->all();

        $terbaik = $idSoal;
        $skorTerbaik = PHP_INT_MAX;
        $jumlah = count($idSoal);
        $jumlahLain = count($urutanLain);

        for ($percobaan = 0; $percobaan < 500; $percobaan++) {
            $kandidat = $idSoal;
            $this->acakDenganToken($kandidat, $token.'-urutan-soal-'.$percobaan);

            $skor = 0;

            foreach ($urutanLain as $urutan) {
                if ($urutan === $kandidat) {
                    $skor += $jumlah * max(1, $jumlahLain) * 100;
                }

                foreach ($kandidat as $posisi => $id) {
                    if (($urutan[$posisi] ?? null) === $id) {
                        $skor++;
                    }
                }
            }

            if ($skor < $skorTerbaik) {
                $skorTerbaik = $skor;
                $terbaik = $kandidat;
            }

            if ($skorTerbaik === 0) {
                break;
            }
        }

        return $terbaik;
    }

    /**
     * Gunakan urutan soal tersimpan bila masih sesuai, atau acak ulang.
     *
     * @param  array<int, int>  $idSoal
     * @param  array<int|string, mixed>  $tersimpan
     * @return array<int, int>
     */
    private function susunUrutanSoal(array $idSoal, array $tersimpan, string $token, int $examId, int $assignmentId): array
    {
        $idSoal = array_map('intval', array_values($idSoal));
        $valid = [];

        foreach ($tersimpan as $id) {
            if (! is_numeric($id)) {
                continue;
            }

            $id = (int) $id;

            if (in_array($id, $idSoal, true) && ! in_array($id, $valid, true)) {
                $valid[] = $id;
            }
        }

        if ($valid === []) {
            return $this->acakSoalUnik($idSoal, $token, $examId, $assignmentId);
        }

        if (count($valid) === count($idSoal)) {
            return $valid;
        }

        $tambahan = array_values(array_diff($idSoal, $valid));
        $this->acakDenganToken($tambahan, $token.'-urutan-soal-tambahan');

        return array_values(array_merge($valid, $tambahan));
    }

    /**
     * Urutan pilihan jawaban untuk satu soal berdasarkan data tersimpan.
     *
     * @param  array<int|string, mixed>  $tersimpan
     * @return array<int, string>
     */
    private function urutanPilihanSoal(PpdbQuestion $question, array $tersimpan): array
    {
        $pilihanAsli = array_map('strval', array_keys($question->pilihan ?? []));
        sort($pilihanAsli);

        $urutan = $tersimpan[$question->id] ?? $tersimpan[(string) $question->id] ?? null;

        if (is_array($urutan)) {
            $valid = [];

            foreach (array_map('strval', array_values($urutan)) as $kunci) {
                if (in_array($kunci, $pilihanAsli, true) && ! in_array($kunci, $valid, true)) {
                    $valid[] = $kunci;
                }
            }

            if ($pilihanAsli !== [] && count($valid) === count($pilihanAsli)) {
                return $valid;
            }
        }

        return $pilihanAsli;
    }

    /**
     * Konversi huruf jawaban yang tampil ke peserta menjadi kunci pilihan asli.
     *
     * @param  array<int|string, mixed>  $tersimpan
     */
    private function kunciAsliDariTampilan(PpdbQuestion $question, ?string $jawabanTampilan, array $tersimpan): ?string
    {
        if ($jawabanTampilan === null) {
            return null;
        }

        $posisi = array_search($jawabanTampilan, PpdbQuestion::LABEL_PILIHAN, true);

        if ($posisi === false) {
            return null;
        }

        $urutan = $this->urutanPilihanSoal($question, $tersimpan);

        return $urutan[$posisi] ?? null;
    }

    /**
     * Fisher-Yates deterministik memakai token sebagai benih.
     *
     * @param  array<int, int>  $items
     */
    private function acakDenganToken(array &$items, string $seed): void
    {
        $items = array_values($items);

        for ($i = count($items) - 1; $i > 0; $i--) {
            $hash = hash('sha256', $seed.':'.$i);
            $j = (int) hexdec(substr($hash, 0, 8)) % ($i + 1);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }
    }

    /**
     * Buat token acak unik untuk soal.
     */
    private function buatTokenSoal(): string
    {
        do {
            $token = Str::upper(Str::random(10));
        } while (PpdbExamAssignment::query()->where('token_soal', $token)->exists());

        return $token;
    }

    /**
     * Simpan sementara jawaban calon siswa sebelum tes dikumpulkan.
     */
    public function simpanJawaban(PpdbExamAssignment $assignment, PpdbQuestion $question, string $jawaban): PpdbExamAnswer
    {
        return $assignment->answers()->updateOrCreate(
            ['ppdb_question_id' => $question->id],
            ['jawaban' => strtoupper($jawaban)]
        );
    }

    /**
     * Nilai jawaban lalu tandai tes sebagai selesai.
     *
     * @param  array<int|string, string|null>  $jawaban  Jawaban per ID soal.
     */
    public function finalisasi(PpdbExamAssignment $assignment, array $jawaban): PpdbExamAssignment
    {
        if ($assignment->status === 'selesai') {
            return $assignment;
        }

        return DB::transaction(function () use ($assignment, $jawaban): PpdbExamAssignment {
            $questions = $assignment->exam->questions()->get();
            $urutanTersimpan = is_array($assignment->urutan_pilihan) ? $assignment->urutan_pilihan : [];
            $jumlahBenar = 0;
            $totalSkor = 0;
            $skorDidapat = 0;

            foreach ($questions as $question) {
                /** @var PpdbQuestion $question */
                $pilihan = $jawaban[$question->id] ?? null;
                $pilihan = is_string($pilihan) ? strtoupper($pilihan) : null;
                $kunciAsli = $this->kunciAsliDariTampilan($question, $pilihan, $urutanTersimpan);
                $benar = $kunciAsli !== null && $kunciAsli === $question->jawaban_benar;
                $skor = $benar ? $question->skor : 0;

                $assignment->answers()->updateOrCreate(
                    ['ppdb_question_id' => $question->id],
                    [
                        'jawaban' => $pilihan,
                        'is_benar' => $benar,
                        'skor_didapat' => $skor,
                    ]
                );

                $totalSkor += $question->skor;
                $skorDidapat += $skor;

                if ($benar) {
                    $jumlahBenar++;
                }
            }

            $nilai = $totalSkor > 0 ? round(($skorDidapat / $totalSkor) * 100, 2) : 0;

            $assignment->update([
                'status' => 'selesai',
                'finished_at' => now(),
                'nilai' => $nilai,
                'jumlah_benar' => $jumlahBenar,
                'jumlah_salah' => max(0, $questions->count() - $jumlahBenar),
            ]);

            return $assignment->refresh();
        });
    }

    /**
     * Tutup tes yang melewati batas waktu memakai jawaban yang sudah tersimpan.
     */
    public function finalisasiKedaluwarsa(PpdbExamAssignment $assignment): PpdbExamAssignment
    {
        $jawaban = $assignment->answers()
            ->pluck('jawaban', 'ppdb_question_id')
            ->all();

        return $this->finalisasi($assignment, $jawaban);
    }
}
