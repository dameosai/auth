<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Create Account Page (Static Clean Shell)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/signup-component.php';

$notice = consume_auth_notice();

$auth_page_title       = 'Create Account - Dameosai';
$auth_page_description = 'Create your unified Dameosai account.';
$auth_robots           = 'noindex, nofollow';
$auth_canonical_url    = auth_base_url('signup');
$auth_og_type          = 'website';
$auth_twitter_card     = 'summary';
require __DIR__ . '/assets/php/header.php';

echo auth_render_signup_page([
    'notice'      => $notice['message'] ?? '',
    'notice_type' => $notice['type'] ?? 'info',
]);

require __DIR__ . '/assets/php/footer.php';
