<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\ExamRequest;
use App\Models\AuditLog;
use App\Models\PpdbExam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    /**
     * Daftar paket tes akademik.
     */
    public function index(): View
    {
        $exams = PpdbExam::query()
            ->with('creator')
            ->withCount(['questions', 'assignments'])
            ->latest()
            ->paginate(15);

        return view('ppdb.manage.exams.index', compact('exams'));
    }

    /**
     * Form buat paket tes.
     */
    public function create(): View
    {
        return view('ppdb.manage.exams.create');
    }

    /**
     * Simpan paket tes baru.
     */
    public function store(ExamRequest $request): RedirectResponse
    {
        $exam = PpdbExam::create([
            ...$request->validated(),
            'acak_soal' => $request->boolean('acak_soal', true),
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);

        AuditLog::catat('create_ppdb_exam', $exam, ['nama' => $exam->nama]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $exam)
            ->with('success', 'Paket tes berhasil dibuat. Tambahkan soal lalu terbitkan.');
    }

    /**
     * Form edit paket tes beserta soal-soalnya.
     */
    public function edit(PpdbExam $exam): View
    {
        $exam->load(['questions', 'creator']);

        return view('ppdb.manage.exams.edit', [
            'exam' => $exam,
            'jumlahJadwal' => $exam->assignments()->count(),
        ]);
    }

    /**
     * Perbarui paket tes.
     */
    public function update(ExamRequest $request, PpdbExam $exam): RedirectResponse
    {
        $data = $request->validated();

        if ($request->has('acak_soal')) {
            $data['acak_soal'] = $request->boolean('acak_soal');
        }

        $exam->update($data);

        AuditLog::catat('update_ppdb_exam', $exam, ['nama' => $exam->nama]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $exam)
            ->with('success', 'Paket tes berhasil diperbarui.');
    }

    /**
     * Terbitkan paket tes agar dapat dijadwalkan.
     */
    public function publish(Request $request, PpdbExam $exam): RedirectResponse
    {
        if ($exam->questions()->doesntExist()) {
            return redirect()
                ->route('ppdb.manage.exams.edit', $exam)
                ->with('error', 'Tambahkan minimal satu soal sebelum menerbitkan paket tes.');
        }

        $exam->update(['status' => 'terbit']);

        AuditLog::catat('publish_ppdb_exam', $exam, ['nama' => $exam->nama]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $exam)
            ->with('success', 'Paket tes berhasil diterbitkan.');
    }

    /**
     * Tutup paket tes agar tidak dapat dijadwalkan lagi.
     */
    public function close(Request $request, PpdbExam $exam): RedirectResponse
    {
        $exam->update(['status' => 'ditutup']);

        AuditLog::catat('close_ppdb_exam', $exam, ['nama' => $exam->nama]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $exam)
            ->with('success', 'Paket tes ditutup.');
    }

    /**
     * Hapus paket tes yang belum memiliki jadwal.
     */
    public function destroy(Request $request, PpdbExam $exam): RedirectResponse
    {
        if ($exam->assignments()->exists()) {
            return redirect()
                ->route('ppdb.manage.exams.index')
                ->with('error', 'Paket tes yang sudah memiliki jadwal tidak dapat dihapus.');
        }

        $nama = $exam->nama;
        $exam->delete();

        AuditLog::catat('delete_ppdb_exam', null, ['nama' => $nama]);

        return redirect()
            ->route('ppdb.manage.exams.index')
            ->with('success', 'Paket tes berhasil dihapus.');
    }
}
