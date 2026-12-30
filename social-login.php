<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Social Login Entrypoint (Static Placeholder)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    @session_start();
}

$action = strtolower(trim((string) ($_GET['action'] ?? 'login')));
$msg    = function_exists('dameos_error_message')
    ? dameos_error_message('oauth_unavailable')
    : 'Social sign-in is currently unavailable. Please use another method.';

if (function_exists('dameos_flash_set')) {
    dameos_flash_set('info', $msg);
}

log_auth_event('Social Sign-in Static Placeholder', ['flow' => $action]);
header('Location: ' . auth_base_url($action === 'signup' ? 'signup' : 'login'));
exit;
