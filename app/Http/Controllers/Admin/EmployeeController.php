<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EmployeeRequest;
use App\Models\AuditLog;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Daftar guru dan tendik.
     */
    public function index(Request $request): View
    {
        $employees = EmployeeProfile::query()
            ->with('user')
            ->withCount('classroomsAsWali')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nip', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_pegawai', $request->input('jenis')))
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.index', [
            'employees' => $employees,
            'jenisOptions' => [
                'guru' => 'Guru',
                'tendik' => 'Tendik',
            ],
            'statusKepegawaian' => $this->statusKepegawaianLabels(),
        ]);
    }

    /**
     * Form tambah pegawai.
     */
    public function create(): View
    {
        return view('admin.employees.create', [
            'statusKepegawaian' => $this->statusKepegawaianLabels(),
        ]);
    }

    /**
     * Simpan pegawai baru beserta akun login-nya.
     */
    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $employee = DB::transaction(function () use ($data, $request): EmployeeProfile {
            $user = User::create([
                'name' => $this->displayName($data),
                'email' => $data['email'],
                'password' => $request->filled('password') ? $data['password'] : 'password',
                'role' => $data['jenis_pegawai'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            return EmployeeProfile::create([
                ...Arr::except($data, ['email', 'password']),
                'user_id' => $user->id,
                'is_active' => $request->boolean('is_active', true),
            ]);
        });

        AuditLog::catat('create_employee', $employee, [
            'nama' => $employee->nama_gelar,
            'nip' => $employee->nip,
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', "Data pegawai berhasil ditambahkan. Akun login {$employee->user?->email} otomatis dibuat dan dapat dikelola di menu Manajemen Pengguna.");
    }

    /**
     * Form edit pegawai.
     */
    public function edit(EmployeeProfile $employee): View
    {
        $employee->load('user');

        return view('admin.employees.edit', [
            'employee' => $employee,
            'statusKepegawaian' => $this->statusKepegawaianLabels(),
        ]);
    }

    /**
     * Perbarui data pegawai dan akun login-nya.
     */
    public function update(EmployeeRequest $request, EmployeeProfile $employee): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($data, $request, $employee, $isActive): void {
            $user = $employee->user;

            if (! $user) {
                $user = User::create([
                    'name' => $this->displayName($data),
                    'email' => $data['email'],
                    'password' => $request->filled('password') ? $data['password'] : 'password',
                    'role' => $data['jenis_pegawai'],
                    'is_active' => $isActive,
                ]);

                $employee->user()->associate($user);
            } else {
                $user->fill([
                    'name' => $this->displayName($data),
                    'email' => $data['email'],
                    'role' => in_array($user->role, ['guru', 'tendik'], true) ? $data['jenis_pegawai'] : $user->role,
                    'is_active' => $isActive,
                ]);

                if ($request->filled('password')) {
                    $user->password = $data['password'];
                }

                $user->save();
            }

            $employee->update([
                ...Arr::except($data, ['email', 'password']),
                'is_active' => $isActive,
            ]);
        });

        AuditLog::catat('update_employee', $employee, [
            'nama' => $employee->nama_gelar,
            'role' => $data['jenis_pegawai'],
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Arsipkan pegawai dan nonaktifkan akunnya.
     */
    public function destroy(EmployeeProfile $employee): RedirectResponse
    {
        if ($employee->classroomsAsWali()->exists()) {
            return redirect()
                ->route('admin.employees.index')
                ->with('error', 'Pegawai masih menjadi wali kelas. Ganti wali kelas terlebih dahulu sebelum mengarsipkan.');
        }

        DB::transaction(function () use ($employee): void {
            $employee->user?->update(['is_active' => false]);
            $employee->delete();
        });

        AuditLog::catat('delete_employee', $employee, [
            'nama' => $employee->nama_gelar,
            'nip' => $employee->nip,
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data pegawai berhasil diarsipkan.');
    }

    /**
     * Daftar guru dan tendik yang diarsipkan.
     */
    public function archived(Request $request): View
    {
        $employees = EmployeeProfile::onlyTrashed()
            ->with('user')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nip', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('jenis'), fn ($query) => $query->where('jenis_pegawai', $request->input('jenis')))
            ->orderBy('deleted_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.archived', [
            'employees' => $employees,
            'jenisOptions' => [
                'guru' => 'Guru',
                'tendik' => 'Tendik',
            ],
            'statusKepegawaian' => $this->statusKepegawaianLabels(),
        ]);
    }

    /**
     * Pulihkan data pegawai dari arsip.
     */
    public function restore(int $id): RedirectResponse
    {
        $employee = EmployeeProfile::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($employee): void {
            $employee->restore();
            $employee->user?->update(['is_active' => true]);
        });

        AuditLog::catat('restore_employee', $employee, [
            'nama' => $employee->nama_gelar,
            'nip' => $employee->nip,
        ]);

        return redirect()
            ->route('admin.employees.archived')
            ->with('success', 'Data pegawai berhasil dipulihkan.');
    }

    /**
     * Nama lengkap dengan gelar untuk akun login.
     *
     * @param  array<string, mixed>  $data
     */
    private function displayName(array $data): string
    {
        $depan = trim((string) ($data['gelar_depan'] ?? ''));
        $belakang = trim((string) ($data['gelar_belakang'] ?? ''));

        return trim(
            ($depan !== '' ? $depan.' ' : '')
            .$data['nama_lengkap']
            .($belakang !== '' ? ', '.$belakang : '')
        );
    }

    /**
     * Label status kepegawaian.
     *
     * @return array<string, string>
     */
    private function statusKepegawaianLabels(): array
    {
        return [
            'pns' => 'PNS',
            'pppk' => 'PPPK',
            'gtt' => 'GTT',
            'ptt' => 'PTT',
            'honor' => 'Honor',
        ];
    }
}
