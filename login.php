<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Login Page
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle login POST via centralized auth_login_user() + PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $identifier = trim((string) ($_POST['email'] ?? ($_POST['identifier'] ?? '')));
    $password   = (string) ($_POST['password'] ?? '');
    $res        = auth_login_user($identifier, $password);

    if ($res['ok'] && is_array($res['user'])) {
        $role = strtolower((string) ($res['user']['role'] ?? 'user'));
        $dest = $role === 'admin' ? admin_dashboard_url() : site_base_url();
        header('Location: ' . ($dest !== '' ? $dest : 'login'), true, 303);
        exit;
    }

    auth_flash('error', auth_message($res['code']));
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
