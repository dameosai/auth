<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Login Page (RBAC Post-Login Redirect + Logout)
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

$requestedRedirect = trim((string) ($_POST['redirect'] ?? ($_GET['redirect'] ?? ($_SESSION['auth_pending_redirect'] ?? ''))));
if (!empty($_GET['redirect']) && is_string($_GET['redirect'])) {
    $_SESSION['auth_pending_redirect'] = trim($_GET['redirect']);
}

// Handle logout cleanly (revoke DB session + clear cross-subdomain cookies + PRG redirect)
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

// If already signed in on GET (via PHP session OR cross-subdomain JWT cookie), redirect immediately by role
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $existingUser = function_exists('dameos_sso_current_user') ? dameos_sso_current_user() : null;
    $existingUid  = is_array($existingUser) ? (string) ($existingUser['id'] ?? '') : (string) ($_SESSION['auth_user_id'] ?? ($_SESSION['user_id'] ?? ''));
    $existingRole = is_array($existingUser) ? (string) ($existingUser['role'] ?? '') : (string) ($_SESSION['auth_user_role'] ?? ($_SESSION['user_role'] ?? ''));
    if ($existingUid !== '' && $existingRole !== '') {
        unset($_SESSION['auth_pending_redirect']);
        $dest = auth_resolve_post_login_url($existingRole, $requestedRedirect);
        auth_log('login', 'info', 'already_authenticated_redirect', 'Redirecting already-authenticated user.', [
            'user_id' => $existingUid,
            'role'    => strtolower($existingRole),
            'dest'    => $dest,
        ]);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        header('Location: ' . ($dest !== '' ? $dest : site_base_url()), true, 302);
        exit;
    }
}

// Handle login POST via centralized auth_login_user() + RBAC PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $identifier = trim((string) ($_POST['email'] ?? ($_POST['identifier'] ?? '')));
    $password   = (string) ($_POST['password'] ?? '');
    $remember   = !empty($_POST['remember']);
    $ttlSeconds = $remember ? 604800 : 86400;

    auth_log('login', 'info', 'login_post_received', 'Login form POST received.', [
        'has_identifier' => $identifier !== '',
        'has_password'   => $password !== '',
        'remember'       => $remember,
    ]);

    $res = auth_login_user($identifier, $password, $ttlSeconds);

    if ($res['ok'] && is_array($res['user'])) {
        $role = strtolower((string) ($res['user']['role'] ?? 'user'));
        unset($_SESSION['auth_pending_redirect']);
        $dest = auth_resolve_post_login_url($role, $requestedRedirect);
        auth_log('login', 'info', 'login_redirecting', 'Post-login redirect issued.', [
            'user_id' => (string) ($res['user']['id'] ?? ''),
            'role'    => $role,
            'dest'    => $dest,
        ]);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        header('Location: ' . ($dest !== '' ? $dest : site_base_url()), true, 303);
        exit;
    }

    auth_log('login', 'warning', 'login_rejected', 'Login rejected; flashing notice and redirecting to login.', [
        'reason' => (string) ($res['code'] ?? 'invalid_credentials'),
    ]);
    auth_flash('error', auth_message((string) ($res['code'] ?? 'invalid_credentials')));
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Location: /login', true, 303);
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
