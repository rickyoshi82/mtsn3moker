<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ppdb\QuestionRequest;
use App\Models\AuditLog;
use App\Models\PpdbExam;
use App\Models\PpdbQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    /**
     * Tambah soal pada paket tes.
     */
    public function store(QuestionRequest $request, PpdbExam $exam): RedirectResponse
    {
        $data = $request->validated();

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('ppdb-questions', 'public');
        }

        $question = $exam->questions()->create([
            'pertanyaan' => $data['pertanyaan'],
            'gambar_path' => $gambarPath,
            'pilihan' => $data['pilihan'],
            'jawaban_benar' => $data['jawaban_benar'],
            'skor' => $data['skor'],
            'urutan' => $data['urutan'] ?? ($exam->questions()->max('urutan') + 1),
        ]);

        AuditLog::catat('create_ppdb_question', $question, [
            'exam' => $exam->nama,
        ]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $exam)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    /**
     * Perbarui soal.
     */
    public function update(QuestionRequest $request, PpdbQuestion $question): RedirectResponse
    {
        $data = $request->validated();

        $gambarPath = $question->gambar_path;
        if ($request->hasFile('gambar')) {
            if ($question->gambar_path) {
                Storage::disk('public')->delete($question->gambar_path);
            }
            $gambarPath = $request->file('gambar')->store('ppdb-questions', 'public');
        }

        $question->update([
            'pertanyaan' => $data['pertanyaan'],
            'gambar_path' => $gambarPath,
            'pilihan' => $data['pilihan'],
            'jawaban_benar' => $data['jawaban_benar'],
            'skor' => $data['skor'],
            'urutan' => $data['urutan'] ?? $question->urutan,
        ]);

        AuditLog::catat('update_ppdb_question', $question, [
            'exam' => $question->exam?->nama,
        ]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $question->ppdb_exam_id)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Hapus soal.
     */
    public function destroy(PpdbQuestion $question): RedirectResponse
    {
        $examId = $question->ppdb_exam_id;

        if ($question->exam?->assignments()->where('status', '!=', 'terjadwal')->exists()) {
            return redirect()
                ->route('ppdb.manage.exams.edit', $examId)
                ->with('error', 'Soal tidak dapat dihapus karena tes sudah mulai dikerjakan calon siswa.');
        }

        if ($question->gambar_path) {
            Storage::disk('public')->delete($question->gambar_path);
        }

        $question->delete();

        AuditLog::catat('delete_ppdb_question', null, [
            'exam_id' => $examId,
        ]);

        return redirect()
            ->route('ppdb.manage.exams.edit', $examId)
            ->with('success', 'Soal berhasil dihapus.');
    }
}
