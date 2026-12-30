<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Account Activation Page (Static Clean Shell)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/activate-component.php';

$state = (string) ($_GET['state'] ?? 'invalid');
$views = [
    'activated' => [
        'title'   => 'Account activated',
        'message' => 'Your email has been verified. You can now sign in to your Dameosai account.',
        'icon'    => '✓',
        'success' => true,
    ],
    'already_active' => [
        'title'   => 'Account already active',
        'message' => 'Your account is already verified and ready to use.',
        'icon'    => '✓',
        'success' => true,
    ],
    'invalid' => [
        'title'   => 'Activation link unavailable',
        'message' => 'This verification link is invalid or has expired.',
        'icon'    => '!',
        'success' => false,
    ],
    'error' => [
        'title'   => 'Verification unavailable',
        'message' => function_exists('dameos_error_message') ? dameos_error_message('service_unavailable') : 'This service is temporarily unavailable. Please try again shortly.',
        'icon'    => '!',
        'success' => false,
    ],
];
$page = $views[$state] ?? $views['invalid'];

$auth_page_title       = $page['title'] . ' - Dameosai';
$auth_page_description = 'Dameosai account verification.';
$auth_robots           = 'noindex, nofollow';
$auth_canonical_url    = auth_base_url('activate');
$auth_og_type          = 'website';
$auth_twitter_card     = 'summary';
require __DIR__ . '/assets/php/header.php';

echo auth_render_activate_page($page);

$auth_load_js = false;
require __DIR__ . '/assets/php/footer.php';
