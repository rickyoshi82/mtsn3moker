<?php

namespace App\Routing;

use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionObject;

class SessionTokenUrlGenerator extends UrlGenerator
{
    /**
     * Salin instance UrlGenerator yang sudah dikonfigurasi framework.
     */
    public static function fromUrlGenerator(UrlGenerator $source): self
    {
        $instance = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $reflection = new ReflectionObject($source);

        foreach ($reflection->getProperties() as $property) {
            if ($property->isStatic()) {
                continue;
            }

            if (! $property->isInitialized($source)) {
                continue;
            }

            $property->setValue($instance, $property->getValue($source));
        }

        return $instance;
    }

    /**
     * Sisipkan token sesi ke URL yang dihasilkan route().
     */
    public function route($name, $parameters = [], $absolute = true)
    {
        return $this->prefixToken(parent::route($name, $parameters, $absolute));
    }

    /**
     * Sisipkan token sesi ke URL yang dihasilkan url().
     */
    public function to($path, $extra = [], $secure = null)
    {
        return $this->prefixToken(parent::to($path, $extra, $secure));
    }

    /**
     * Tambahkan "/{token}" setelah host atau di awal path relatif.
     */
    private function prefixToken(string $url): string
    {
        $token = config('session-token.current');

        if (! is_string($token) || $token === '' || $url === '') {
            return $url;
        }

        // Anchor atau query saja bukan URL halaman.
        if (str_starts_with($url, '#') || str_starts_with($url, '?')) {
            return $url;
        }

        $parts = parse_url($url);

        if ($parts === false) {
            return $url;
        }

        // Skema non-http (mailto:, tel:, dsb.) tidak perlu token.
        if (isset($parts['scheme']) && ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return $url;
        }

        if (isset($parts['scheme'], $parts['host'])) {
            if (! $this->isInternalHost($parts['host'])) {
                return $url;
            }

            $path = $parts['path'] ?? '/';

            if ($this->alreadyPrefixed($path, $token)) {
                return $url;
            }

            return $parts['scheme'].'://'.$parts['host']
                .(isset($parts['port']) ? ':'.$parts['port'] : '')
                .'/'.$token.($path === '/' ? '' : $path)
                .(isset($parts['query']) ? '?'.$parts['query'] : '')
                .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
        }

        // URL protocol-relative: //host/path.
        if (str_starts_with($url, '//')) {
            return preg_replace('#^http:#', '', $this->prefixToken('http:'.$url)) ?? $url;
        }

        if ($this->alreadyPrefixed($url, $token)) {
            return $url;
        }

        return '/'.$token.'/'.ltrim($url, '/');
    }

    /**
     * Apakah host merupakan host aplikasi (bukan domain eksternal).
     */
    private function isInternalHost(string $host): bool
    {
        $knownHosts = array_filter([
            $this->request->getHost(),
            parse_url((string) config('app.url'), PHP_URL_HOST),
        ]);

        return in_array(strtolower($host), array_map('strtolower', $knownHosts), true);
    }

    /**
     * Apakah path sudah diawali token sesi (milik sesi mana pun).
     */
    private function alreadyPrefixed(string $path, string $token): bool
    {
        $segment = explode('/', ltrim($path, '/'), 2)[0] ?? '';

        if (Str::isUuid($segment)) {
            return true;
        }

        return preg_match('#^/'.preg_quote($token, '#').'(?:/|$)#i', $path) === 1;
    }
}
