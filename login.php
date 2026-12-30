<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Login Page
 * ============================================================ */
// PRG: Redirect POST to GET so Back/Refresh never triggers resubmission warning
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Location: login', true, 303);
    exit;
}

$auth_meta = [
    'title'       => 'Sign In - Dameosai',
    'description' => 'Sign in to access your unified Dameosai workspace.',
    'keywords'    => 'Dameosai, sign in, login, unified account, SSO',
    'robots'      => 'noindex, nofollow',
    'canonical'   => 'login',
];

require_once __DIR__ . '/assets/helper/left-panel.php';
require_once __DIR__ . '/assets/helper/login-component.php';
require __DIR__ . '/assets/php/header.php';
?>
<main class="auth-shell">
    <?php echo auth_render_left_panel(); ?>
    <?php echo auth_render_login_component(); ?>
</main>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
