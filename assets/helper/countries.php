<?php
declare(strict_types=1);

/* ============================================================
 * Auth Bridge -> Centralized components/components/countries.php
 * ============================================================ */
$liveRoot = '/home/sites/31a/f/ff536b85a5';
$centralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);
require_once $centralRoot . '/components/components/countries.php';

if (!function_exists('auth_get_countries')) {
    function auth_get_countries(): array { return dameos_get_countries(); }
}
if (!function_exists('auth_country_phone_placeholder')) {
    function auth_country_phone_placeholder(string $iso): string { return dameos_country_phone_placeholder($iso); }
}
if (!function_exists('auth_country_phone_max_digits')) {
    function auth_country_phone_max_digits(string $iso): int { return dameos_country_phone_max_digits($iso); }
}
if (!function_exists('auth_country_currencies')) {
    function auth_country_currencies(): array { return dameos_country_currencies(); }
}
if (!function_exists('auth_country_currency')) {
    function auth_country_currency(string $iso): array { return dameos_country_currency($iso); }
}
if (!function_exists('auth_country_regions')) {
    function auth_country_regions(): array { return dameos_country_regions(); }
}
if (!function_exists('auth_country_region')) {
    function auth_country_region(string $iso): string { return dameos_country_region($iso); }
}
if (!function_exists('auth_country_languages')) {
    function auth_country_languages(string $iso): array { return dameos_country_languages($iso); }
}
