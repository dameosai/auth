<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Recover Password Page (Static Clean Shell)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/forgot-password-component.php';

$notice = consume_auth_notice();
$rawStep = (string) ($_GET['step'] ?? 'lookup');
$step    = in_array($rawStep, ['lookup', 'verify_otp', 'reset'], true) ? $rawStep : 'lookup';

$auth_page_title       = 'Recover Password - Dameosai';
$auth_page_description = 'Reset your Dameosai account password.';
$auth_robots           = 'noindex, nofollow';
$auth_canonical_url    = auth_base_url('forgot-password');
$auth_og_type          = 'website';
$auth_twitter_card     = 'summary';
require __DIR__ . '/assets/php/header.php';

echo auth_render_forgot_password_page([
    'step'        => $step,
    'notice'      => $notice['message'] ?? '',
    'notice_type' => $notice['type'] ?? 'info',
]);

require __DIR__ . '/assets/php/footer.php';
