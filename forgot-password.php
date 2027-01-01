<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Forgot Password Page
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle forgot-password POST actions: send_otp (JSON), verify_otp (JSON), or final password reset (PRG)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = strtolower(trim((string) ($_POST['action'] ?? 'reset_password')));

    if ($action === 'send_otp') {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $channel    = strtolower(trim((string) ($_POST['channel'] ?? 'email')));
        $res        = auth_send_reset_otp($identifier, $channel);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        http_response_code($res['ok'] ? 200 : ($res['code'] === 'otp_cooldown' ? 429 : 400));
        echo json_encode($res, JSON_UNESCAPED_SLASHES);
        exit;
    }

    if ($action === 'verify_otp') {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $otp        = trim((string) ($_POST['otp'] ?? ''));
        $res        = auth_verify_reset_otp($identifier, $otp);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        http_response_code($res['ok'] ? 200 : 400);
        echo json_encode($res, JSON_UNESCAPED_SLASHES);
        exit;
    }

    $res = auth_reset_password(
        (string) ($_POST['identifier'] ?? ''),
        (string) ($_POST['otp'] ?? ''),
        (string) ($_POST['password'] ?? ''),
        (string) ($_POST['confirm_password'] ?? '')
    );

    auth_flash($res['ok'] ? 'success' : 'error', auth_message($res['code']));
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Location: ' . ($res['ok'] ? '/login' : '/forgot-password'), true, 303);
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
