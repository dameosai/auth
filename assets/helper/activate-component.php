<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';

/* ============================================================
 * Reusable Account Activation Component (3 States)
 * confirm | active | expired
 * ============================================================ */
if (!function_exists('auth_render_activate_component')) {
    /**
     * @param array<string, string> $opts
     */
    function auth_render_activate_component(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $state     = strtolower(trim($opts['state'] ?? 'confirm'));
        $token     = trim((string) ($opts['token'] ?? ($_GET['token'] ?? '')));
        $loginUrl  = $opts['login_url'] ?? '/login';
        $signupUrl = $opts['signup_url'] ?? '/signup';
        $logoUrl   = $opts['logo_url'] ?? auth_logo_url();
        $action    = $opts['action'] ?? '/activate';

        $views = [
            'confirm' => [
                'badge' => 'info',
                'title' => 'Activate Your Account',
                'desc'  => 'Are you sure you want to activate your Dameosai account and enable access to all workspaces?',
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>',
            ],
            'active' => [
                'badge' => 'success',
                'title' => 'Account Already Activated',
                'desc'  => 'This account is already verified and ready to use. Sign in to continue to your workspace.',
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',
            ],
            'expired' => [
                'badge' => 'danger',
                'title' => 'Activation Link Expired',
                'desc'  => 'This activation link is no longer valid or has expired. Please request a new link or create an account again.',
                'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
            ],
        ];

        $view = $views[$state] ?? $views['confirm'];

        ob_start();
        ?>
        <section class="auth-right-col" aria-label="Account activation">
            <div class="auth-card">
                <div class="auth-card-inner auth-center">
                    <?php echo auth_render_logo(['logo_url' => $logoUrl]); ?>

                    <?php echo auth_render_flash_notice(); ?>

                    <div class="auth-status-icon auth-status-<?php echo $esc($view['badge']); ?>" aria-hidden="true">
                        <?php echo $view['icon']; ?>
                    </div>

                    <header class="auth-card-head">
                        <h1 class="auth-title"><?php echo $esc($view['title']); ?></h1>
                        <p class="auth-subtitle"><?php echo $esc($view['desc']); ?></p>
                    </header>

                    <?php if ($state === 'confirm'): ?>
                        <form method="POST" action="<?php echo $esc($action); ?>" class="auth-form">
                            <input type="hidden" name="token" value="<?php echo $esc($token); ?>" />
                            <button type="submit" class="auth-btn-primary">Activate Account</button>
                            <a href="<?php echo $esc($loginUrl); ?>" class="auth-btn-google">Back to Sign In</a>
                        </form>
                    <?php elseif ($state === 'active'): ?>
                        <div class="auth-form">
                            <a href="<?php echo $esc($loginUrl); ?>" class="auth-btn-primary auth-btn-link">Sign In</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-form">
                            <a href="<?php echo $esc($signupUrl); ?>" class="auth-btn-primary auth-btn-link">Create Account</a>
                            <a href="<?php echo $esc($loginUrl); ?>" class="auth-btn-google">Back to Sign In</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
