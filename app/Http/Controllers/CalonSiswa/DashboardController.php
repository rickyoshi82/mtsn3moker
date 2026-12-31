<?php

namespace App\Http\Controllers\CalonSiswa;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\PpdbExamAssignment;
use App\Models\User;
use App\Services\PpdbExamService;
use App\Services\PpdbKelulusanService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private PpdbExamService $examService,
        private PpdbKelulusanService $kelulusanService,
    ) {}

    /**
     * Dashboard calon siswa peserta PPDB.
     */
    public function index(): View
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        /** @var User $user */
        $user = auth()->user();
        $registration = $user->ppdbRegistration()
            ->with(['examAssignments' => fn ($query) => $query->with(['exam', 'registration'])->orderBy('dijadwalkan_mulai')])
            ->first();

        $assignments = $registration?->examAssignments ?? collect();

        $assignments->each(function (PpdbExamAssignment $assignment): void {
            $assignment->setAttribute(
                'alasan_tidak_bisa_mengerjakan',
                $this->examService->alasanTidakBisaMengerjakan($assignment)
            );
        });

        $landing = LandingPage::konten();

        return view('calon-siswa.dashboard', [
            'registration' => $registration,
            'assignments' => $assignments,
            'sudahMengerjakanTes' => $assignments->contains(fn (PpdbExamAssignment $assignment): bool => $assignment->status === 'selesai'),
            'pengumumanSudahDiumumkan' => $landing->pengumumanSudahDiumumkan(),
            'pengumumanAt' => $landing->ppdb_pengumuman_kelulusan_pada,
        ]);
    }
}
