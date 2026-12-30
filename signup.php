<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Sign Up Page
 * ============================================================ */
// PRG: Redirect POST to GET so Back/Refresh never triggers resubmission warning
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Location: signup', true, 303);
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
