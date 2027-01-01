<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Sign Up Page
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

// Handle signup POST via centralized auth_register_user() + PRG redirect
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $res = auth_register_user([
        'first_name'       => (string) ($_POST['first_name'] ?? ''),
        'last_name'        => (string) ($_POST['last_name'] ?? ''),
        'username'         => (string) ($_POST['username'] ?? ''),
        'email'            => (string) ($_POST['email'] ?? ''),
        'phone'            => trim(((string) ($_POST['country_code'] ?? '')) . ' ' . ((string) ($_POST['phone'] ?? ''))),
        'password'         => (string) ($_POST['password'] ?? ''),
        'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
    ]);

    auth_flash($res['ok'] ? 'success' : 'error', auth_message($res['code']));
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
