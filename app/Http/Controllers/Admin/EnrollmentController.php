<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EnrollmentRequest;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    /**
     * Daftar penempatan siswa ke kelas.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status', 'aktif');

        $enrollments = ClassEnrollment::query()
            ->with(['student' => fn ($query) => $query->withTrashed(), 'classroom.academicYear'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->integer('academic_year_id')))
            ->when($request->filled('classroom_id'), fn ($query) => $query->where('classroom_id', $request->integer('classroom_id')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->whereHas('student', function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('academic_year_id')
            ->orderBy('classroom_id')
            ->orderBy('student_id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'academicYears' => AcademicYear::orderByDesc('tanggal_mulai')->get(),
            'classrooms' => Classroom::with('academicYear')->orderBy('nama')->get(),
        ]);
    }

    /**
     * Form penempatan siswa.
     */
    public function create(): View
    {
        $students = StudentProfile::query()
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        $classrooms = Classroom::query()
            ->with('academicYear')
            ->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'aktif')])
            ->where('is_active', true)
            ->orderByDesc('academic_year_id')
            ->orderBy('nama')
            ->get();

        return view('admin.enrollments.create', [
            'students' => $students,
            'classrooms' => $classrooms,
            'academicYears' => AcademicYear::orderByDesc('tanggal_mulai')->get(),
        ]);
    }

    /**
     * Simpan penempatan siswa.
     */
    public function store(EnrollmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $enrollment = ClassEnrollment::create([
            ...$data,
            'status' => 'aktif',
        ]);

        $enrollment->load('student', 'classroom');

        AuditLog::catat('create_enrollment', $enrollment, [
            'siswa' => $enrollment->student?->nama_lengkap,
            'kelas' => $enrollment->classroom?->nama,
        ]);

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Siswa berhasil ditempatkan ke kelas.');
    }

    /**
     * Hapus penempatan siswa.
     */
    public function destroy(ClassEnrollment $enrollment): RedirectResponse
    {
        $enrollment->load('student', 'classroom');

        AuditLog::catat('delete_enrollment', $enrollment, [
            'siswa' => $enrollment->student?->nama_lengkap,
            'kelas' => $enrollment->classroom?->nama,
        ]);

        $enrollment->delete();

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'Penempatan siswa berhasil dihapus.');
    }
}
