<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\AssignmentRequest;
use App\Models\AuditLog;
use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Services\PpdbScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Daftar jadwal tes akademik.
     */
    public function index(Request $request, PpdbScheduleService $scheduleService): View
    {
        $assignments = PpdbExamAssignment::query()
            ->with(['registration', 'exam'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->whereHas('registration', function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderBy('dijadwalkan_mulai')
            ->paginate(15)
            ->withQueryString();

        $tanggal = $request->query('tanggal');
        $tanggalTerpilih = $scheduleService->tanggalTerpilih(is_string($tanggal) ? $tanggal : null);

        $terjadwalPerPaket = PpdbExamAssignment::query()
            ->select(['ppdb_exam_id', 'ppdb_registration_id'])
            ->get()
            ->groupBy('ppdb_exam_id')
            ->map(fn ($items): array => $items->pluck('ppdb_registration_id')->map(fn ($id): int => (int) $id)->values()->all())
            ->all();

        return view('ppdb.manage.assignments.index', [
            'assignments' => $assignments,
            'registrations' => PpdbRegistration::query()
                ->terverifikasi()
                ->orderBy('nama_lengkap')
                ->get(),
            'exams' => PpdbExam::query()
                ->terbit()
                ->withCount('questions')
                ->orderBy('nama')
                ->get(),
            'statuses' => PpdbExamAssignment::STATUS_LABELS,
            'kuotaHarian' => $scheduleService->ringkasanKuota($tanggalTerpilih),
            'tanggalTerpilih' => $tanggalTerpilih,
            'maksPerHari' => PpdbScheduleService::MAKS_PER_HARI,
            'terjadwalPerPaket' => $terjadwalPerPaket,
        ]);
    }

    /**
     * Simpan jadwal tes untuk calon siswa.
     */
    public function store(AssignmentRequest $request, PpdbScheduleService $scheduleService): RedirectResponse
    {
        $data = $request->validated();

        $assignments = $scheduleService->buatJadwalBanyak(
            $request->registrationIds(),
            $data['ppdb_exam_id'],
            $data['dijadwalkan_mulai'],
            $data['dijadwalkan_selesai'],
            $request->user()->id,
        );

        foreach ($assignments as $assignment) {
            AuditLog::catat('create_ppdb_assignment', $assignment, [
                'registration_id' => $assignment->ppdb_registration_id,
                'exam_id' => $assignment->ppdb_exam_id,
            ]);
        }

        $jumlah = $assignments->count();
        $pesan = $jumlah === 1
            ? 'Jadwal tes berhasil ditambahkan.'
            : $jumlah.' jadwal tes berhasil ditambahkan.';

        return redirect()
            ->route('ppdb.manage.assignments.index')
            ->with('success', $pesan);
    }

    /**
     * Hapus jadwal tes yang belum dikerjakan.
     */
    public function destroy(PpdbExamAssignment $assignment): RedirectResponse
    {
        if ($assignment->status !== 'terjadwal') {
            return redirect()
                ->route('ppdb.manage.assignments.index')
                ->with('error', 'Jadwal yang sudah berlangsung atau selesai tidak dapat dihapus.');
        }

        $registrationId = $assignment->ppdb_registration_id;
        $assignment->delete();

        AuditLog::catat('delete_ppdb_assignment', null, [
            'registration_id' => $registrationId,
        ]);

        return redirect()
            ->route('ppdb.manage.assignments.index')
            ->with('success', 'Jadwal tes berhasil dihapus.');
    }
}
