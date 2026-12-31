<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Login Page (RBAC Post-Login Redirect + Logout)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle logout cleanly (revoke DB session + clear cookie + PRG redirect)
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $uid = (string) ($_SESSION['auth_user_id'] ?? ($_SESSION['user_id'] ?? ''));
    if ($uid !== '' && function_exists('auth_db')) {
        try {
            auth_db()->prepare('DELETE FROM user_sessions WHERE user_id = ?')->execute([$uid]);
        } catch (Throwable $e) {
            // Best-effort cleanup
        }
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'] ?: '/',
            'domain'   => $p['domain'] ?? '',
            'secure'   => (bool) $p['secure'],
            'httponly' => (bool) $p['httponly'],
            'samesite' => 'Lax',
        ]);
    }
    $jwtDomain = function_exists('dameos_session_cookie_domain') ? dameos_session_cookie_domain() : '';
    $isHttps   = function_exists('dameos_is_https') ? dameos_is_https() : false;
    foreach (['dameosai_jwt', 'dameosai_jwt_token', 'dameosai_lms_jwt'] as $cName) {
        setcookie($cName, '', [
            'expires'  => time() - 42000,
            'path'     => '/',
            'domain'   => $jwtDomain,
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    @session_destroy();
    header('Location: login', true, 303);
    exit;
}

// Handle login POST via centralized auth_login_user() + RBAC PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $identifier = trim((string) ($_POST['email'] ?? ($_POST['identifier'] ?? '')));
    $password   = (string) ($_POST['password'] ?? '');
    $res        = auth_login_user($identifier, $password);

    if ($res['ok'] && is_array($res['user'])) {
        $role = strtolower((string) ($res['user']['role'] ?? 'user'));
        $dest = function_exists('dameos_rbac_redirect_url_for_role')
            ? dameos_rbac_redirect_url_for_role($role)
            : ($role === 'admin' ? admin_dashboard_url() : site_base_url());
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
