<?php

namespace App\Http\Controllers\CalonSiswa;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Services\PpdbExamService;
use App\Services\PpdbKelulusanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function __construct(
        private PpdbExamService $examService,
        private PpdbKelulusanService $kelulusanService,
    ) {}

    /**
     * Daftar jadwal tes milik calon siswa.
     */
    public function index(): View
    {
        $registration = $this->registration();

        $assignments = $registration->examAssignments()
            ->with(['exam', 'registration'])
            ->orderBy('dijadwalkan_mulai')
            ->get();

        $assignments->each(function (PpdbExamAssignment $assignment): void {
            $assignment->setAttribute(
                'alasan_tidak_bisa_mengerjakan',
                $this->examService->alasanTidakBisaMengerjakan($assignment)
            );
        });

        return view('calon-siswa.exams.index', compact('registration', 'assignments'));
    }

    /**
     * Detail jadwal dan aturan tes.
     */
    public function show(PpdbExamAssignment $assignment): View|RedirectResponse
    {
        $assignment = $this->resolveAssignment($assignment);
        $assignment->load(['exam.questions', 'registration']);

        if ($assignment->status === 'berlangsung' && now()->greaterThan($assignment->deadline())) {
            $this->examService->finalisasiKedaluwarsa($assignment);

            return redirect()
                ->route('calon-siswa.exams.result', $assignment)
                ->with('error', 'Waktu pengerjaan tes telah habis.');
        }

        return view('calon-siswa.exams.show', [
            'assignment' => $assignment,
            'alasan' => $this->examService->alasanTidakBisaMengerjakan($assignment),
        ]);
    }

    /**
     * Mulai pengerjaan tes.
     */
    public function start(PpdbExamAssignment $assignment): RedirectResponse
    {
        $assignment = $this->resolveAssignment($assignment);

        if ($alasan = $this->examService->mulai($assignment)) {
            return redirect()
                ->route('calon-siswa.exams.show', $assignment)
                ->with('error', $alasan);
        }

        return redirect()->route('calon-siswa.exams.work', $assignment);
    }

    /**
     * Halaman pengerjaan soal.
     */
    public function work(PpdbExamAssignment $assignment): View|RedirectResponse
    {
        $assignment = $this->resolveAssignment($assignment);

        if ($assignment->status !== 'berlangsung') {
            return redirect()->route('calon-siswa.exams.show', $assignment);
        }

        if (now()->greaterThan($assignment->deadline())) {
            $this->examService->finalisasiKedaluwarsa($assignment);

            return redirect()
                ->route('calon-siswa.exams.result', $assignment)
                ->with('error', 'Waktu pengerjaan tes telah habis.');
        }

        $assignment->load(['exam.questions', 'answers']);

        $questions = $this->examService->soalUntukAssignment($assignment);

        return view('calon-siswa.exams.work', [
            'assignment' => $assignment,
            'questions' => $questions,
            'deadline' => $assignment->deadline(),
            'jawabanTersimpan' => $assignment->answers->pluck('jawaban', 'ppdb_question_id'),
        ]);
    }

    /**
     * Simpan sementara satu jawaban agar tidak hilang saat halaman dimuat ulang.
     */
    public function saveAnswer(Request $request, PpdbExamAssignment $assignment): JsonResponse
    {
        $assignment = $this->resolveAssignment($assignment);

        if ($assignment->status !== 'berlangsung') {
            return response()->json(['message' => 'Tes tidak sedang berlangsung.'], 422);
        }

        if (now()->greaterThan($assignment->deadline())) {
            $this->examService->finalisasiKedaluwarsa($assignment);

            return response()->json(['message' => 'Waktu pengerjaan tes telah habis.'], 422);
        }

        $data = $request->validate([
            'ppdb_question_id' => ['required', 'integer'],
            'jawaban' => ['required', 'string', 'in:A,B,C,D'],
        ], [], [
            'ppdb_question_id' => 'Soal',
            'jawaban' => 'Jawaban',
        ]);

        $question = $assignment->exam->questions()->whereKey($data['ppdb_question_id'])->first();

        if (! $question) {
            return response()->json(['message' => 'Soal tidak ditemukan pada paket tes ini.'], 422);
        }

        $this->examService->simpanJawaban($assignment, $question, $data['jawaban']);

        return response()->json(['saved' => true]);
    }

    /**
     * Kumpulkan jawaban dan nilai otomatis.
     */
    public function submit(Request $request, PpdbExamAssignment $assignment): RedirectResponse
    {
        $assignment = $this->resolveAssignment($assignment);

        if ($assignment->status !== 'berlangsung') {
            return redirect()->route('calon-siswa.exams.show', $assignment);
        }

        $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'in:A,B,C,D'],
        ], [], [
            'answers' => 'Jawaban',
        ]);

        if (now()->greaterThan($assignment->deadline()->addMinutes(2))) {
            $this->examService->finalisasiKedaluwarsa($assignment);

            return redirect()
                ->route('calon-siswa.exams.result', $assignment)
                ->with('error', 'Jawaban tidak dapat dikirim karena melewati batas waktu.');
        }

        $this->examService->finalisasi($assignment, $request->input('answers', []));

        return redirect()
            ->route('calon-siswa.exams.result', $assignment)
            ->with('success', 'Jawaban berhasil dikirim dan telah dinilai otomatis.');
    }

    /**
     * Hasil tes calon siswa.
     */
    public function result(PpdbExamAssignment $assignment): View|RedirectResponse
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        $assignment = $this->resolveAssignment($assignment);

        if ($assignment->status !== 'selesai') {
            return redirect()->route('calon-siswa.exams.show', $assignment);
        }

        $assignment->load(['exam', 'answers.question']);

        $posisiSoal = $this->examService->soalUntukAssignment($assignment)->pluck('id')->flip();
        $answers = $assignment->answers
            ->sortBy(fn ($answer): int => $posisiSoal[$answer->ppdb_question_id] ?? PHP_INT_MAX)
            ->values();

        $kunciTampilan = $answers->mapWithKeys(fn ($answer): array => [
            $answer->id => $answer->question
                ? $this->examService->kunciTampilan($assignment, $answer->question)
                : null,
        ]);

        $landing = LandingPage::konten();

        return view('calon-siswa.exams.result', [
            'assignment' => $assignment,
            'answers' => $answers,
            'kunciTampilan' => $kunciTampilan,
            'pengumumanSudahDiumumkan' => $landing->pengumumanSudahDiumumkan(),
            'pengumumanAt' => $landing->ppdb_pengumuman_kelulusan_pada,
        ]);
    }

    /**
     * Pendaftaran PPDB milik pengguna yang sedang login.
     */
    private function registration(): PpdbRegistration
    {
        $registration = auth()->user()?->ppdbRegistration;

        abort_if(! $registration, 403, 'Anda belum memiliki pendaftaran PPDB.');

        return $registration;
    }

    /**
     * Pastikan jadwal tes memang milik calon siswa yang sedang login.
     */
    private function resolveAssignment(PpdbExamAssignment $assignment): PpdbExamAssignment
    {
        $registration = $this->registration();

        abort_if($assignment->ppdb_registration_id !== $registration->id, 403);

        return $assignment;
    }
}
