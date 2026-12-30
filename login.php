<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Sign In Page (Static Clean Shell)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/login-component.php';

$notice = consume_auth_notice();

$auth_page_title       = 'Sign In - Dameosai';
$auth_page_description = 'Sign in to your unified Dameosai account.';
$auth_robots           = 'noindex, nofollow';
$auth_canonical_url    = auth_base_url('login');
$auth_og_type          = 'website';
$auth_twitter_card     = 'summary';
require __DIR__ . '/assets/php/header.php';

echo auth_render_login_page([
    'notice'      => $notice['message'] ?? '',
    'notice_type' => $notice['type'] ?? 'info',
    'email'       => trim((string) ($_GET['email'] ?? '')),
]);

require __DIR__ . '/assets/php/footer.php';
