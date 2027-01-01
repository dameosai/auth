<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Sign Up Page
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle signup POST actions: live check_availability (JSON) or full account registration (PRG)
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = strtolower(trim((string) ($_POST['action'] ?? 'register')));

    if ($action === 'check_availability') {
        $field = trim((string) ($_POST['field'] ?? ''));
        $value = trim((string) ($_POST['value'] ?? ''));
        $res   = auth_check_availability($field, $value);

        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        http_response_code($res['ok'] ? 200 : 400);
        echo json_encode($res, JSON_UNESCAPED_SLASHES);
        exit;
    }

    auth_log('signup', 'info', 'signup_post_received', 'Signup form POST received.', [
        'has_username' => trim((string) ($_POST['username'] ?? '')) !== '',
        'has_email'    => trim((string) ($_POST['email'] ?? '')) !== '',
        'has_phone'    => trim((string) ($_POST['phone'] ?? '')) !== '',
    ]);

    $res = auth_register_user([
        'first_name'       => (string) ($_POST['first_name'] ?? ''),
        'last_name'        => (string) ($_POST['last_name'] ?? ''),
        'username'         => (string) ($_POST['username'] ?? ''),
        'email'            => (string) ($_POST['email'] ?? ''),
        'country_iso'      => (string) ($_POST['country_iso'] ?? 'PK'),
        'phone'            => trim(((string) ($_POST['country_code'] ?? '')) . ((string) ($_POST['phone'] ?? ''))),
        'password'         => (string) ($_POST['password'] ?? ''),
        'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
    ]);

    $flashType = $res['ok'] ? (!empty($res['email_sent']) ? 'success' : 'warning') : 'error';
    $flashMsg  = auth_message((string) ($res['code'] ?? 'generic_error'));
    if ($res['ok'] && !empty($res['email_sent']) && !empty($res['masked_email'])) {
        $flashMsg .= ' (' . (string) $res['masked_email'] . ')';
    }

    auth_flash($flashType, $flashMsg);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Location: ' . ($res['ok'] ? '/login' : '/signup'), true, 303);
    exit;
}

$auth_meta = [
    'title'       => 'Create Account - Dameosai',
    'description' => 'Create your unified Dameosai account.',
    'keywords'    => 'Dameosai, sign up, register, create account',
    'robots'      => 'noindex, nofollow',
    'canonical'   => 'signup',
];

require_once __DIR__ . '/assets/helper/left-panel.php';
require_once __DIR__ . '/assets/helper/signup-component.php';
require __DIR__ . '/assets/php/header.php';
?>
<main class="auth-shell">
    <?php echo auth_render_left_panel([
        'bg_title' => 'CREATE',
        'bg_sub'   => 'ACCOUNT',
        'heading'  => 'Start with Dameosai',
        'subtitle' => 'One secure account to access Dameosai, LMS, PMS, HRMS & Support seamlessly.',
    ]); ?>
    <?php echo auth_render_signup_component(); ?>
</main>
<?php
$auth_load_countries = true;
require __DIR__ . '/assets/php/footer.php';
?>
