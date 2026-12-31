<?php

namespace App\Support;

use App\Models\User;

class PermissionRegistry
{
    /**
     * Seluruh grup permission beserta metadatanya.
     *
     * @return array<string, array<string, array{label: string, description: string, roles: array<int, string>}>>
     */
    public static function groups(): array
    {
        return config('permissions.groups', []);
    }

    /**
     * Daftar seluruh key permission yang tersedia.
     *
     * @return array<int, string>
     */
    public static function keys(): array
    {
        $keys = [];

        foreach (self::groups() as $permissions) {
            $keys = array_merge($keys, array_keys($permissions));
        }

        return $keys;
    }

    /**
     * Metadata satu permission berdasarkan key-nya.
     *
     * @return array{label: string, description: string, roles: array<int, string>}|null
     */
    public static function permission(string $key): ?array
    {
        foreach (self::groups() as $permissions) {
            if (isset($permissions[$key])) {
                return $permissions[$key];
            }
        }

        return null;
    }

    /**
     * Role non-admin yang boleh diberikan sebuah permission.
     *
     * @return array<int, string>
     */
    public static function grantableRoles(string $key): array
    {
        return self::permission($key)['roles'] ?? [];
    }

    /**
     * Apakah role boleh memiliki permission tersebut (di luar admin).
     */
    public static function isGrantableTo(string $key, string $role): bool
    {
        return $role !== 'admin' && in_array($role, self::grantableRoles($key), true);
    }

    /**
     * Permission default untuk sebuah role saat belum dikonfigurasi admin.
     *
     * @return array<int, string>
     */
    public static function defaultsForRole(string $role): array
    {
        if ($role === 'admin') {
            return self::keys();
        }

        return config("permissions.defaults.{$role}", []);
    }

    /**
     * Semua role yang dikenal sistem.
     *
     * @return array<string, string>
     */
    public static function roles(): array
    {
        return User::ROLE_LABELS;
    }
}
