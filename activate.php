<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Account Activation Page
 * States: ?state=confirm | active | expired
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle account activation POST via centralized auth_activate_account() + PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token = trim((string) ($_POST['token'] ?? ($_GET['token'] ?? '')));
    $res   = auth_activate_account($token);
    auth_flash($res['state'] === 'active' ? 'success' : 'error', auth_message($res['code']));
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Location: /activate?state=' . urlencode($res['state']), true, 303);
    exit;
}

$token    = trim((string) ($_GET['token'] ?? ''));
$rawState = strtolower(trim((string) ($_GET['state'] ?? '')));
if (in_array($rawState, ['confirm', 'active', 'expired'], true)) {
    $state = $rawState;
} elseif ($token !== '') {
    $state = auth_inspect_activation_token($token);
} else {
    $state = 'expired';
}

$auth_meta = [
    'title'       => 'Activate Account - Dameosai',
    'description' => 'Confirm and activate your Dameosai account.',
    'keywords'    => 'Dameosai, activate account, email verification',
    'robots'      => 'noindex, nofollow',
    'canonical'   => 'activate',
];

require_once __DIR__ . '/assets/helper/left-panel.php';
require_once __DIR__ . '/assets/helper/activate-component.php';
require __DIR__ . '/assets/php/header.php';
?>
<main class="auth-shell">
    <?php echo auth_render_left_panel([
        'bg_title' => 'VERIFY',
        'bg_sub'   => 'ACCOUNT',
        'heading'  => 'Account Activation',
        'subtitle' => 'Confirming your email keeps your Dameosai account and every connected workspace secure.',
    ]); ?>
    <?php echo auth_render_activate_component(['state' => $state, 'token' => $token]); ?>
</main>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
