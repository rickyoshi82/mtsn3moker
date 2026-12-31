<?php

namespace App\Models;

use App\Support\PermissionRegistry;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['role', 'permissions'])]
class RolePermission extends Model
{
    /**
     * Primary key berupa string role (bukan id auto-increment).
     */
    protected $primaryKey = 'role';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    /**
     * Daftar permission efektif untuk sebuah role.
     *
     * @return array<int, string>
     */
    public static function permissionsFor(string $role): array
    {
        if ($role === 'admin') {
            return PermissionRegistry::keys();
        }

        $record = static::query()->find($role);

        if ($record !== null) {
            return array_values(array_intersect($record->permissions ?? [], PermissionRegistry::keys()));
        }

        return PermissionRegistry::defaultsForRole($role);
    }

    /**
     * Simpan daftar permission untuk sebuah role.
     *
     * @param  array<int, string>  $permissions
     */
    public static function saveForRole(string $role, array $permissions): self
    {
        return static::query()->updateOrCreate(
            ['role' => $role],
            ['permissions' => array_values(array_unique($permissions))],
        );
    }
}
