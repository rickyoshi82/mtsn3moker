<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SemesterRequest;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    /**
     * Simpan semester baru pada tahun ajaran.
     */
    public function store(SemesterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($data, $isActive): void {
            if ($isActive) {
                Semester::query()->update(['is_active' => false]);
                $this->activateYear((int) $data['academic_year_id']);
            }

            Semester::create([
                ...$data,
                'semester_ke' => $data['nama'] === 'Ganjil' ? 1 : 2,
                'is_active' => $isActive,
            ]);
        });

        AuditLog::catat('create_semester', null, [
            'tahun_ajaran_id' => $data['academic_year_id'],
            'nama' => $data['nama'],
        ]);

        return redirect()
            ->route('admin.academic-years.edit', $data['academic_year_id'])
            ->with('success', 'Semester berhasil ditambahkan.');
    }

    /**
     * Perbarui semester.
     */
    public function update(SemesterRequest $request, Semester $semester): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($semester, $data, $isActive): void {
            if ($isActive) {
                Semester::query()->whereKeyNot($semester->id)->update(['is_active' => false]);
                $this->activateYear((int) $data['academic_year_id']);
            }

            $semester->update([
                ...$data,
                'semester_ke' => $data['nama'] === 'Ganjil' ? 1 : 2,
                'is_active' => $isActive,
            ]);
        });

        AuditLog::catat('update_semester', $semester, [
            'nama' => $semester->nama,
        ]);

        return redirect()
            ->route('admin.academic-years.edit', $semester->academic_year_id)
            ->with('success', 'Semester berhasil diperbarui.');
    }

    /**
     * Aktifkan semester (hanya satu yang aktif).
     */
    public function activate(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester): void {
            Semester::query()->update(['is_active' => false]);
            $semester->update(['is_active' => true]);
            $this->activateYear($semester->academic_year_id);
        });

        AuditLog::catat('activate_semester', $semester, [
            'nama' => $semester->nama,
        ]);

        return redirect()
            ->route('admin.academic-years.edit', $semester->academic_year_id)
            ->with('success', 'Semester '.$semester->nama.' berhasil diaktifkan.');
    }

    /**
     * Hapus semester yang tidak aktif.
     */
    public function destroy(Semester $semester): RedirectResponse
    {
        if ($semester->is_active) {
            return redirect()
                ->route('admin.academic-years.edit', $semester->academic_year_id)
                ->with('error', 'Semester aktif tidak dapat dihapus. Aktifkan semester lain terlebih dahulu.');
        }

        $academicYearId = $semester->academic_year_id;
        $nama = $semester->nama;
        $semester->delete();

        AuditLog::catat('delete_semester', null, [
            'tahun_ajaran_id' => $academicYearId,
            'nama' => $nama,
        ]);

        return redirect()
            ->route('admin.academic-years.edit', $academicYearId)
            ->with('success', 'Semester berhasil dihapus.');
    }

    /**
     * Pastikan tahun ajaran induk menjadi satu-satunya yang aktif.
     */
    private function activateYear(int $academicYearId): void
    {
        AcademicYear::query()->update(['is_active' => false]);
        AcademicYear::query()->whereKey($academicYearId)->update(['is_active' => true]);
    }
}
