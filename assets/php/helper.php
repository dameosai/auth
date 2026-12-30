<?php
declare(strict_types=1);

/* ============================================================
 * 1. Centralized Root and Component Bootstrap
 * ============================================================ */
$liveRoot = '/home/sites/31a/f/ff536b85a5';
$authCentralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);

$componentsRoot = $authCentralRoot . DIRECTORY_SEPARATOR . 'components';
require_once $componentsRoot . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'db.php';

foreach (['argon2id.php', 'jwt.php', 'smtp.php', 'whatsapp-otp.php', 'error-message.php'] as $moduleFile) {
    $modulePath = $componentsRoot . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . $moduleFile;
    if (is_file($modulePath)) {
        require_once $modulePath;
    }
}

$oauthHelperPath = $componentsRoot . DIRECTORY_SEPARATOR . 'helper' . DIRECTORY_SEPARATOR . 'social-oauth.php';
if (is_file($oauthHelperPath)) {
    require_once $oauthHelperPath;
}

/* ============================================================
 * 2. Environment-Driven Base URLs (No Hardcoded Domains)
 * ============================================================ */
dameos_load_env();

$auth_base_url = rtrim(trim((string) (dameos_env('AUTH_SITE_URL', '') ?? '')), '/');
$site_base_url = rtrim(trim((string) (dameos_env('SITE_URL', '') ?? '')), '/');

if (!function_exists('auth_base_url')) {
    function auth_base_url(string $path = ''): string
    {
        $base = rtrim(trim((string) (dameos_env('AUTH_SITE_URL', '') ?? '')), '/');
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
        $base = rtrim(trim((string) (dameos_env('SITE_URL', '') ?? '')), '/');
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
        $adminBase = rtrim(trim((string) (dameos_env('ADMIN_SITE_URL', '') ?? '')), '/');
        return $adminBase !== '' ? $adminBase . '/dashboard' : site_base_url('admin/dashboard');
    }
}

/* ============================================================
 * 3. Production Security Headers
 * ============================================================ */
if (!headers_sent()) {
    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

/* ============================================================
 * 4. Structured Auth Event Logging (logs/auth.log)
 * ============================================================ */
if (!function_exists('log_auth_event')) {
    /**
     * @param array<string, mixed> $details
     */
    function log_auth_event(string $event, array $details = []): void
    {
        $logDir = dameos_base_path() . DIRECTORY_SEPARATOR . 'logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0750, true);
        }

        // Minor: Strip sensitive fields before writing auth audit logs.
        foreach (['password', 'pass', 'token', 'otp', 'code', 'secret', 'jwt', 'hash'] as $blocked) {
            unset($details[$blocked], $details[ucfirst($blocked)]);
        }

        $entry = [
            'ts'         => gmdate('Y-m-d\TH:i:s\Z'),
            'level'      => strtolower((string) ($details['level'] ?? 'info')),
            'request_id' => dameos_request_id(),
            'component'  => 'auth_helper',
            'event'      => $event,
            'details'    => $details,
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'script'     => $_SERVER['SCRIPT_NAME'] ?? (PHP_SAPI === 'cli' ? 'cli' : 'unknown'),
        ];

        $line = json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL;
        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'auth.log', $line, FILE_APPEND | LOCK_EX);
    }
}

/* ============================================================
 * 5. Legacy App Helpers Compatibility Layer
 * ============================================================ */
$legacyCandidates = [
    $authCentralRoot . DIRECTORY_SEPARATOR . 'public_html' . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'config.php',
    $authCentralRoot . DIRECTORY_SEPARATOR . 'dameosai' . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'config.php',
    $authCentralRoot . DIRECTORY_SEPARATOR . 'DameosAI' . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'config.php',
];
foreach ($legacyCandidates as $legacyDbConfig) {
    if (is_file($legacyDbConfig)) {
        require_once $legacyDbConfig;
        break;
    }
}

if (!isset($pdo)) {
    $pdo = db_auth();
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
        if (function_exists('dameos_flash_consume')) {
            return dameos_flash_consume();
        }
        if (empty($_SESSION['toast_message'])) {
            return null;
        }
        $notice = [
            'type'    => (string) ($_SESSION['toast_type'] ?? 'info'),
            'message' => (string) $_SESSION['toast_message'],
        ];
        unset($_SESSION['toast_message'], $_SESSION['toast_type']);
        return $notice;
    }
}
