<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Account Activation Page
 * States: ?state=confirm | active | expired
 * ============================================================ */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Location: activate?state=active', true, 303);
    exit;
}

$rawState = strtolower(trim((string) ($_GET['state'] ?? 'confirm')));
$state    = in_array($rawState, ['confirm', 'active', 'expired'], true) ? $rawState : 'confirm';

$auth_page_title       = 'Activate Account - Dameosai';
$auth_page_description = 'Confirm and activate your Dameosai account.';
$auth_robots           = 'noindex, nofollow';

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
    <?php echo auth_render_activate_component(['state' => $state]); ?>
</main>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
