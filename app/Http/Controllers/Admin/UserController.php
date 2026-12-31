<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Daftar seluruh pengguna sistem.
     */
    public function index(): View
    {
        return view('admin.users.index', [
            'roles' => User::ROLE_LABELS,
            'summary' => [
                'total' => User::count(),
                'aktif' => User::where('is_active', true)->count(),
                'nonaktif' => User::where('is_active', false)->count(),
            ],
        ]);
    }

    /**
     * Sumber data server-side untuk tabel pengguna & profil.
     */
    public function datatable(Request $request): JsonResponse
    {
        $query = User::query()
            ->with(['employeeProfile', 'studentProfile'])
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->input('role')))
            ->when($request->input('status') === 'aktif', fn ($query) => $query->where('is_active', true))
            ->when($request->input('status') === 'nonaktif', fn ($query) => $query->where('is_active', false));

        return DataTables::eloquent($query)
            ->editColumn('name', fn (User $user): string => view('admin.users.partials.profile', ['user' => $user])->render())
            ->addColumn('role_label', fn (User $user): string => view('admin.users.partials.role', ['user' => $user])->render())
            ->addColumn('status_label', fn (User $user): string => view('admin.users.partials.status', ['user' => $user])->render())
            ->editColumn('created_at', fn (User $user): string => $user->created_at?->translatedFormat('d M Y') ?? '-')
            ->addColumn('actions', fn (User $user): string => view('admin.users.partials.actions', ['user' => $user])->render())
            ->filterColumn('name', function ($query, string $keyword): void {
                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['name', 'role_label', 'status_label', 'actions'])
            ->toJson();
    }

    /**
     * Form tambah pengguna.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => User::ROLE_LABELS,
        ]);
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $request->filled('password') ? $data['password'] : 'password',
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::catat('create_user', $user, [
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user): View
    {
        $user->loadMissing(['employeeProfile', 'studentProfile']);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => User::ROLE_LABELS,
        ]);
    }

    /**
     * Perbarui data pengguna.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $isActive = $request->boolean('is_active');
        $isSelf = $user->is($request->user());
        $hasLinkedProfile = $user->employeeProfile()->exists() || $user->studentProfile()->exists();

        if ($isSelf) {
            // Cegah admin mengunci akunnya sendiri.
            $isActive = true;
        }

        if ($isSelf || $hasLinkedProfile) {
            // Role akun yang terhubung dengan data pegawai/siswa dikelola dari menu asalnya.
            $data['role'] = $user->role;
        }

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $isActive,
        ]);

        if ($request->filled('password')) {
            $user->password = $data['password'];
        }

        $user->save();

        AuditLog::catat('update_user', $user, [
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->employeeProfile()->exists() || $user->studentProfile()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun ini terhubung dengan data pegawai/siswa. Kelola atau arsipkan datanya melalui menu Guru & Tendik atau Data Siswa.');
        }

        DB::transaction(fn () => $user->delete());

        AuditLog::catat('delete_user', $user, [
            'email' => $user->email,
            'role' => $user->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
