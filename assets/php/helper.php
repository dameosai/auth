<?php
declare(strict_types=1);

/* ============================================================
 * 1. Live Root & Centralized Components Path
 * ============================================================ */
$liveRoot    = '/home/sites/31a/f/ff536b85a5';
$centralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);
$compRoot    = $centralRoot . DIRECTORY_SEPARATOR . 'components';

$dbModule = $compRoot . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'db.php';
if (is_file($dbModule)) {
    require_once $dbModule;
}

$countriesModule = $compRoot . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'countries.php';
if (is_file($countriesModule)) {
    require_once $countriesModule;
}

$socialOauthModule = $compRoot . DIRECTORY_SEPARATOR . 'helper' . DIRECTORY_SEPARATOR . 'social-oauth.php';
if (is_file($socialOauthModule)) {
    require_once $socialOauthModule;
}

$recaptchaOauthModule = $compRoot . DIRECTORY_SEPARATOR . 'helper' . DIRECTORY_SEPARATOR . 'recaptcha-oauth.php';
if (is_file($recaptchaOauthModule)) {
    require_once $recaptchaOauthModule;
}

$authRecaptchaHelper = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'helper' . DIRECTORY_SEPARATOR . 'recaptcha.php';
if (is_file($authRecaptchaHelper)) {
    require_once $authRecaptchaHelper;
}

/* ============================================================
 * 2. Environment-Driven Auth & Site URLs (No Demo Data)
 * ============================================================ */
if (function_exists('dameos_load_env') && is_file($centralRoot . '/.env')) {
    dameos_load_env();
}

$auth_url = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('AUTH_SITE_URL', '') ?? '')), '/') : '';
$site_url = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('SITE_URL', '') ?? '')), '/') : '';

if (!function_exists('auth_base_url')) {
    function auth_base_url(string $path = ''): string
    {
        $base  = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('AUTH_SITE_URL', '') ?? '')), '/') : '';
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : '/' . $clean;
        }
        return $clean === '' ? $base : $base . '/' . $clean;
    }
}

if (!function_exists('site_base_url')) {
    function site_base_url(string $path = ''): string
    {
        $base  = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('SITE_URL', '') ?? '')), '/') : '';
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : '/' . $clean;
        }
        return $clean === '' ? $base : $base . '/' . $clean;
    }
}

if (!function_exists('admin_dashboard_url')) {
    function admin_dashboard_url(): string
    {
        $adminBase = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('ADMIN_SITE_URL', '') ?? '')), '/') : '';
        return $adminBase !== '' ? $adminBase . '/dashboard' : site_base_url('admin/dashboard');
    }
}

/* ============================================================
 * 3. Centralized Countries Helpers (components/countries.php)
 * ============================================================ */
if (!function_exists('auth_get_countries')) {
    /** @return array<int, array{iso: string, dial: string, name: string}> */
    function auth_get_countries(): array
    {
        return function_exists('dameos_get_countries') ? dameos_get_countries() : [];
    }
}

if (!function_exists('auth_country_phone_placeholder')) {
    function auth_country_phone_placeholder(string $iso): string
    {
        return function_exists('dameos_country_phone_placeholder') ? dameos_country_phone_placeholder($iso) : '';
    }
}

if (!function_exists('auth_country_phone_max_digits')) {
    function auth_country_phone_max_digits(string $iso): int
    {
        return function_exists('dameos_country_phone_max_digits') ? dameos_country_phone_max_digits($iso) : 12;
    }
}

if (!function_exists('auth_country_currencies')) {
    /** @return array<string, array{code: string, name: string, symbol: string}> */
    function auth_country_currencies(): array
    {
        return function_exists('dameos_country_currencies') ? dameos_country_currencies() : [];
    }
}

if (!function_exists('auth_country_currency')) {
    /** @return array{code: string, name: string, symbol: string} */
    function auth_country_currency(string $iso): array
    {
        return function_exists('dameos_country_currency') ? dameos_country_currency($iso) : ['code' => '', 'name' => '', 'symbol' => ''];
    }
}

if (!function_exists('auth_country_regions')) {
    /** @return array<string, string> */
    function auth_country_regions(): array
    {
        return function_exists('dameos_country_regions') ? dameos_country_regions() : [];
    }
}

if (!function_exists('auth_country_region')) {
    function auth_country_region(string $iso): string
    {
        return function_exists('dameos_country_region') ? dameos_country_region($iso) : '';
    }
}

if (!function_exists('auth_country_languages')) {
    /** @return array<int, string> */
    function auth_country_languages(string $iso): array
    {
        return function_exists('dameos_country_languages') ? dameos_country_languages($iso) : [];
    }
}

/* ============================================================
 * 4. Output Escaping Helper
 * ============================================================ */
if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
