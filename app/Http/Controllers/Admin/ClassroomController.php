<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClassroomRequest;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\EmployeeProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    /**
     * Daftar kelas/rombel.
     */
    public function index(Request $request): View
    {
        $classrooms = Classroom::query()
            ->with(['academicYear', 'waliKelas'])
            ->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'aktif')])
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->integer('academic_year_id')))
            ->when($request->filled('tingkat'), fn ($query) => $query->where('tingkat', $request->integer('tingkat')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));
                $query->where('nama', 'like', "%{$keyword}%");
            })
            ->orderByDesc('academic_year_id')
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.classrooms.index', [
            'classrooms' => $classrooms,
            'academicYears' => AcademicYear::orderByDesc('tanggal_mulai')->get(),
        ]);
    }

    /**
     * Form tambah kelas.
     */
    public function create(): View
    {
        return view('admin.classrooms.create', [
            'academicYears' => AcademicYear::orderByDesc('tanggal_mulai')->get(),
            'gurus' => $this->gurus(),
        ]);
    }

    /**
     * Simpan kelas baru.
     */
    public function store(ClassroomRequest $request): RedirectResponse
    {
        $classroom = Classroom::create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::catat('create_classroom', $classroom, [
            'nama' => $classroom->nama,
        ]);

        return redirect()
            ->route('admin.classrooms.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Form edit kelas.
     */
    public function edit(Classroom $classroom): View
    {
        return view('admin.classrooms.edit', [
            'classroom' => $classroom,
            'academicYears' => AcademicYear::orderByDesc('tanggal_mulai')->get(),
            'gurus' => $this->gurus(),
        ]);
    }

    /**
     * Perbarui kelas.
     */
    public function update(ClassroomRequest $request, Classroom $classroom): RedirectResponse
    {
        $classroom->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLog::catat('update_classroom', $classroom, [
            'nama' => $classroom->nama,
        ]);

        return redirect()
            ->route('admin.classrooms.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Hapus kelas yang belum memiliki penempatan siswa.
     */
    public function destroy(Classroom $classroom): RedirectResponse
    {
        if ($classroom->enrollments()->exists()) {
            return redirect()
                ->route('admin.classrooms.index')
                ->with('error', 'Kelas masih memiliki siswa. Pindahkan atau hapus penempatan siswa terlebih dahulu.');
        }

        $nama = $classroom->nama;
        $classroom->delete();

        AuditLog::catat('delete_classroom', null, ['nama' => $nama]);

        return redirect()
            ->route('admin.classrooms.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    /**
     * Daftar guru aktif untuk pilihan wali kelas.
     *
     * @return Collection<int, EmployeeProfile>
     */
    private function gurus(): Collection
    {
        return EmployeeProfile::query()
            ->guru()
            ->active()
            ->orderBy('nama_lengkap')
            ->get();
    }
}
