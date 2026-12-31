<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RolePermissionRequest;
use App\Models\AuditLog;
use App\Models\RolePermission;
use App\Models\User;
use App\Support\PermissionRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    /**
     * Halaman manajemen hak akses berbasis checklist per role.
     */
    public function index(Request $request): View
    {
        $roles = User::ROLE_LABELS;
        $selectedRole = (string) $request->query('role', 'guru');

        if (! array_key_exists($selectedRole, $roles)) {
            $selectedRole = 'guru';
        }

        $groups = PermissionRegistry::groups();
        $activePermissions = $selectedRole === 'admin'
            ? PermissionRegistry::keys()
            : RolePermission::permissionsFor($selectedRole);

        $roleSummaries = [];

        foreach (array_keys($roles) as $role) {
            $roleSummaries[$role] = count(RolePermission::permissionsFor($role));
        }

        return view('admin.role-permissions.index', [
            'roles' => $roles,
            'selectedRole' => $selectedRole,
            'groups' => $groups,
            'activePermissions' => $activePermissions,
            'roleSummaries' => $roleSummaries,
            'totalPermissions' => count(PermissionRegistry::keys()),
        ]);
    }

    /**
     * Simpan checklist hak akses untuk role terpilih.
     */
    public function update(RolePermissionRequest $request, string $role): RedirectResponse
    {
        $roles = User::ROLE_LABELS;

        abort_unless(array_key_exists($role, $roles), 404);

        if ($role === 'admin') {
            return redirect()
                ->route('admin.role-permissions.index', ['role' => 'admin'])
                ->with('error', 'Role Admin selalu memiliki akses penuh dan tidak dapat dibatasi.');
        }

        $permissions = collect($request->validated('permissions', []))
            ->filter(fn (string $permission): bool => PermissionRegistry::isGrantableTo($permission, $role))
            ->unique()
            ->values()
            ->all();

        RolePermission::saveForRole($role, $permissions);

        AuditLog::catat('update_role_permissions', null, [
            'role' => $role,
            'permissions' => $permissions,
        ]);

        return redirect()
            ->route('admin.role-permissions.index', ['role' => $role])
            ->with('success', 'Hak akses role '.$roles[$role].' berhasil diperbarui.');
    }
}
