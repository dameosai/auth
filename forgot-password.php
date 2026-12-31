<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Forgot Password Page
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle password reset POST via centralized auth_reset_password() + PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $res = auth_reset_password(
        (string) ($_POST['identifier'] ?? ''),
        (string) ($_POST['otp'] ?? ''),
        (string) ($_POST['password'] ?? ''),
        (string) ($_POST['confirm_password'] ?? '')
    );

    auth_flash($res['ok'] ? 'success' : 'error', auth_message($res['code']));
    header('Location: ' . ($res['ok'] ? 'login' : 'forgot-password'), true, 303);
    exit;
}

$auth_meta = [
    'title'       => 'Recover Password - Dameosai',
    'description' => 'Reset your unified Dameosai account password.',
    'keywords'    => 'Dameosai, forgot password, password reset, account recovery',
    'robots'      => 'noindex, nofollow',
    'canonical'   => 'forgot-password',
];

require_once __DIR__ . '/assets/helper/left-panel.php';
require_once __DIR__ . '/assets/helper/forgot-password-component.php';
require __DIR__ . '/assets/php/header.php';
?>
<main class="auth-shell">
    <?php echo auth_render_left_panel([
        'bg_title' => 'RECOVER',
        'bg_sub'   => 'ACCOUNT',
        'heading'  => 'Regain Secure Access',
        'subtitle' => 'Verify your account with a one-time 6-digit code via Email or WhatsApp and set a new password.',
    ]); ?>
    <?php echo auth_render_forgot_password_component(); ?>
</main>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
