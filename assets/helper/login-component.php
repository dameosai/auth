<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';
require_once __DIR__ . '/social.php';

/* ============================================================
 * Reusable Login Form Component (Dameosai Design System)
 * ============================================================ */
if (!function_exists('auth_render_login_component')) {
    /**
     * @param array<string, string> $opts
     */
    function auth_render_login_component(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $action      = $opts['action'] ?? '/login';
        $forgotUrl   = $opts['forgot_url'] ?? '/forgot-password';
        $signupUrl   = $opts['signup_url'] ?? '/signup';
        $googleUrl   = $opts['google_url'] ?? '/social-login?provider=google';
        $title       = $opts['title'] ?? 'Welcome Back';
        $subtitle    = $opts['subtitle'] ?? 'Sign in to access your unified workspace';
        $submitLabel = $opts['submit_label'] ?? 'Sign In';
        $logoUrl     = $opts['logo_url'] ?? auth_logo_url();

        ob_start();
        ?>
        <section class="auth-right-col" aria-label="Sign in form">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <?php echo auth_render_logo(['logo_url' => $logoUrl]); ?>

                    <header class="auth-card-head">
                        <h1 class="auth-title"><?php echo $esc($title); ?></h1>
                        <p class="auth-subtitle"><?php echo $esc($subtitle); ?></p>
                    </header>

                    <?php echo auth_render_flash_notice(); ?>
                    <?php echo auth_render_js_notice('login-error'); ?>

                    <form id="login-form" class="auth-form" method="POST" action="<?php echo $esc($action); ?>" novalidate>
                        <?php $pendingRedir = trim((string) ($opts['redirect'] ?? ($_GET['redirect'] ?? ($_SESSION['auth_pending_redirect'] ?? '')))); ?>
                        <?php if ($pendingRedir !== ''): ?>
                            <input type="hidden" name="redirect" value="<?php echo $esc($pendingRedir); ?>" />
                        <?php endif; ?>
                        <div class="auth-field">
                            <label for="login-email" class="auth-label">Username or Email</label>
                            <div class="auth-input-wrap">
                                <span class="auth-input-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                                        <path d="m3 7 9 6 9-6"/>
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    id="login-email"
                                    name="email"
                                    class="auth-input"
                                    placeholder="Enter your username or email"
                                    autocomplete="username"
                                    required
                                />
                            </div>
                        </div>

                        <div class="auth-field">
                            <label for="login-password" class="auth-label">Password</label>
                            <div class="auth-input-wrap">
                                <span class="auth-input-icon" aria-hidden="true">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="login-password"
                                    name="password"
                                    class="auth-input auth-input-has-toggle"
                                    placeholder="••••••••"
                                    autocomplete="current-password"
                                    required
                                />
                                <button
                                    type="button"
                                    class="auth-password-toggle"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                    data-password-toggle="login-password"
                                >
                                    <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17.9 17.9A10.9 10.9 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9"/>
                                        <path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2"/>
                                        <path d="m2 2 20 20"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="auth-meta-row">
                            <label class="auth-remember">
                                <input type="checkbox" name="remember" value="1" class="auth-checkbox" />
                                <span>Remember me</span>
                            </label>
                            <a href="<?php echo $esc($forgotUrl); ?>" class="auth-link-dark">Forgot Password?</a>
                        </div>

                        <button type="submit" class="auth-btn-primary">
                            <?php echo $esc($submitLabel); ?>
                        </button>

                        <?php
                        $providers = (array) ($opts['social_providers'] ?? ['google']);
                        echo auth_render_social_buttons($providers, ['action' => 'login']);
                        ?>

                        <p class="auth-switch-text">
                            Don&apos;t have an account?
                            <a href="<?php echo $esc($signupUrl); ?>" class="auth-link-accent">Sign up</a>
                        </p>
                    </form>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
