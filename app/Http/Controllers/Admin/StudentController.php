<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentRequest;
use App\Models\AuditLog;
use App\Models\ClassEnrollment;
use App\Models\Classroom;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Daftar siswa dengan pencarian dan filter status.
     */
    public function index(Request $request): View
    {
        $students = StudentProfile::query()
            ->with(['user', 'currentEnrollment.classroom.academicYear'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'statuses' => $this->statusLabels(),
        ]);
    }

    /**
     * Form tambah siswa.
     */
    public function create(): View
    {
        $classrooms = Classroom::query()
            ->with('academicYear')
            ->where('is_active', true)
            ->orderByDesc('academic_year_id')
            ->orderBy('nama')
            ->get();

        return view('admin.students.create', [
            'classrooms' => $classrooms,
        ]);
    }

    /**
     * Simpan siswa baru beserta akun login-nya.
     */
    public function store(StudentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $student = DB::transaction(function () use ($data, $request): StudentProfile {
            $user = User::create([
                'name' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => $request->filled('password') ? $data['password'] : 'password',
                'role' => 'siswa',
                'is_active' => $data['status'] === 'aktif',
            ]);

            $student = StudentProfile::create([
                ...Arr::except($data, ['email', 'password', 'classroom_id']),
                'user_id' => $user->id,
            ]);

            if (! empty($data['classroom_id']) && $data['status'] === 'aktif') {
                $classroom = Classroom::find($data['classroom_id']);

                if ($classroom) {
                    ClassEnrollment::create([
                        'student_id' => $student->id,
                        'classroom_id' => $classroom->id,
                        'academic_year_id' => $classroom->academic_year_id,
                        'status' => 'aktif',
                    ]);
                }
            }

            return $student;
        });

        AuditLog::catat('create_student', $student, [
            'nama' => $student->nama_lengkap,
            'nis' => $student->nis,
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Data siswa berhasil ditambahkan. Akun login {$student->user?->email} otomatis dibuat dan dapat dikelola di menu Manajemen Pengguna.");
    }

    /**
     * Form edit siswa.
     */
    public function edit(StudentProfile $student): View
    {
        $student->load(['user', 'currentEnrollment.classroom']);

        return view('admin.students.edit', [
            'student' => $student,
        ]);
    }

    /**
     * Perbarui data siswa dan akun login-nya.
     */
    public function update(StudentRequest $request, StudentProfile $student): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $student): void {
            $user = $student->user;

            if (! $user) {
                $user = User::create([
                    'name' => $data['nama_lengkap'],
                    'email' => $data['email'],
                    'password' => $request->filled('password') ? $data['password'] : 'password',
                    'role' => 'siswa',
                    'is_active' => $data['status'] === 'aktif',
                ]);

                $student->user()->associate($user);
            } else {
                $user->fill([
                    'name' => $data['nama_lengkap'],
                    'email' => $data['email'],
                    'is_active' => $data['status'] === 'aktif',
                ]);

                if ($request->filled('password')) {
                    $user->password = $data['password'];
                }

                $user->save();
            }

            $student->update(Arr::except($data, ['email', 'password', 'classroom_id']));

            if ($data['status'] !== 'aktif') {
                $student->enrollments()->where('status', 'aktif')->update(['status' => 'selesai']);
            }
        });

        AuditLog::catat('update_student', $student, [
            'nama' => $student->nama_lengkap,
            'status' => $student->status,
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Arsipkan (soft delete) siswa dan nonaktifkan akunnya.
     */
    public function destroy(StudentProfile $student): RedirectResponse
    {
        DB::transaction(function () use ($student): void {
            $student->user?->update(['is_active' => false]);
            $student->enrollments()->where('status', 'aktif')->update(['status' => 'selesai']);
            $student->delete();
        });

        AuditLog::catat('delete_student', $student, [
            'nama' => $student->nama_lengkap,
            'nis' => $student->nis,
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diarsipkan.');
    }

    /**
     * Label status siswa.
     *
     * @return array<string, string>
     */
    private function statusLabels(): array
    {
        return [
            'aktif' => 'Aktif',
            'lulus' => 'Lulus',
            'mutasi_keluar' => 'Mutasi Keluar',
            'drop_out' => 'Drop Out',
            'nonaktif' => 'Nonaktif',
        ];
    }
}
