<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Pure Static Frontend Helper
 * Zero DB / .env / backend links (re-link backend later)
 * ============================================================ */

if (!function_exists('auth_base_url')) {
    function auth_base_url(string $path = ''): string
    {
        $clean = ltrim($path, '/');
        return $clean === '' ? '/' : '/' . $clean;
    }
}

if (!function_exists('site_base_url')) {
    function site_base_url(string $path = ''): string
    {
        $clean = ltrim($path, '/');
        return $clean === '' ? '/' : '/' . $clean;
    }
}

if (!function_exists('admin_dashboard_url')) {
    function admin_dashboard_url(): string
    {
        return '/admin/dashboard';
    }
}

if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('consume_auth_notice')) {
    /**
     * @return array{type: string, message: string}|null
     */
    function consume_auth_notice(): ?array
    {
        return null;
    }
}

if (!function_exists('log_auth_event')) {
    /**
     * @param array<string, mixed> $details
     */
    function log_auth_event(string $event, array $details = []): void
    {
        // Static frontend mode: logging disabled until backend is re-linked.
    }
}
