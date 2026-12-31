<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SessionTokenService
{
    /**
     * Atribut request yang menyimpan token sesi aktif.
     */
    public const ATTRIBUTE = 'session_token';

    /**
     * Pola UUID yang dipakai sebagai batasan parameter route.
     */
    public const UUID_PATTERN = '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}';

    public function __construct(private readonly Request $request) {}

    /**
     * Apakah sesi login berbasis token dapat dipakai.
     */
    public function isEnabled(): bool
    {
        return (bool) config('session-token.enabled');
    }

    /**
     * Token sesi yang sedang dipakai pada request ini.
     */
    public function current(): ?string
    {
        $token = $this->request->attributes->get(self::ATTRIBUTE);

        return is_string($token) && $token !== '' ? $token : null;
    }

    /**
     * Apakah request ini berjalan di dalam sesi bertoken.
     */
    public function isActive(): bool
    {
        return $this->current() !== null;
    }

    /**
     * Buat token UUID baru untuk sesi login.
     */
    public function generate(): string
    {
        return (string) Str::uuid();
    }

    /**
     * URL absolut untuk sebuah token.
     */
    public function url(string $token, string $path = '/'): string
    {
        $root = $this->request->getSchemeAndHttpHost();

        return $root.'/'.$token.'/'.ltrim($path, '/');
    }
}
