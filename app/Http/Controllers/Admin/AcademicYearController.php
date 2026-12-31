<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicYearRequest;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AcademicYearController extends Controller
{
    /**
     * Daftar tahun ajaran beserta jumlah semester, kelas, dan siswa.
     */
    public function index(): View
    {
        $academicYears = AcademicYear::query()
            ->withCount(['semesters', 'classrooms', 'enrollments'])
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('admin.academic-years.index', [
            'academicYears' => $academicYears,
        ]);
    }

    /**
     * Form tambah tahun ajaran.
     */
    public function create(): View
    {
        return view('admin.academic-years.create');
    }

    /**
     * Simpan tahun ajaran baru.
     */
    public function store(AcademicYearRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($data, $isActive): void {
            if ($isActive) {
                AcademicYear::query()->update(['is_active' => false]);
                Semester::query()->update(['is_active' => false]);
            }

            AcademicYear::create([
                ...$data,
                'is_active' => $isActive,
            ]);
        });

        AuditLog::catat('create_academic_year', null, [
            'nama' => $data['nama'],
        ]);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Form edit tahun ajaran beserta daftar semester.
     */
    public function edit(AcademicYear $academicYear): View
    {
        $academicYear->load(['semesters' => fn ($query) => $query->orderBy('semester_ke')]);

        return view('admin.academic-years.edit', [
            'academicYear' => $academicYear,
        ]);
    }

    /**
     * Perbarui tahun ajaran.
     */
    public function update(AcademicYearRequest $request, AcademicYear $academicYear): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');
        $wasActive = $academicYear->is_active;

        DB::transaction(function () use ($academicYear, $data, $isActive, $wasActive): void {
            if ($isActive) {
                AcademicYear::query()->whereKeyNot($academicYear->id)->update(['is_active' => false]);
            }

            if ($isActive && ! $wasActive) {
                Semester::query()->update(['is_active' => false]);

                $semester = $academicYear->semesters()->where('nama', 'Ganjil')->first()
                    ?? $academicYear->semesters()->orderBy('semester_ke')->first();

                $semester?->update(['is_active' => true]);
            }

            if (! $isActive && $wasActive) {
                $academicYear->semesters()->update(['is_active' => false]);
            }

            $academicYear->update([
                ...$data,
                'is_active' => $isActive,
            ]);
        });

        AuditLog::catat('update_academic_year', $academicYear, [
            'nama' => $academicYear->nama,
        ]);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Hapus tahun ajaran yang belum memiliki data terkait.
     */
    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        if ($academicYear->is_active) {
            return redirect()
                ->route('admin.academic-years.index')
                ->with('error', 'Tahun ajaran aktif tidak dapat dihapus. Aktifkan tahun ajaran lain terlebih dahulu.');
        }

        if ($academicYear->classrooms()->exists() || $academicYear->enrollments()->exists()) {
            return redirect()
                ->route('admin.academic-years.index')
                ->with('error', 'Tahun ajaran masih memiliki kelas atau penempatan siswa sehingga tidak dapat dihapus.');
        }

        $nama = $academicYear->nama;
        $academicYear->delete();

        AuditLog::catat('delete_academic_year', null, ['nama' => $nama]);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Aktifkan tahun ajaran (hanya satu yang aktif).
     */
    public function activate(AcademicYear $academicYear): RedirectResponse
    {
        DB::transaction(function () use ($academicYear): void {
            AcademicYear::query()->update(['is_active' => false]);
            $academicYear->update(['is_active' => true]);

            Semester::query()->update(['is_active' => false]);

            $semester = $academicYear->semesters()->where('nama', 'Ganjil')->first()
                ?? $academicYear->semesters()->orderBy('semester_ke')->first();

            $semester?->update(['is_active' => true]);
        });

        AuditLog::catat('activate_academic_year', $academicYear, [
            'nama' => $academicYear->nama,
        ]);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran '.$academicYear->nama.' berhasil diaktifkan.');
    }
}
