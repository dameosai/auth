<?php
declare(strict_types=1);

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

        $action      = $opts['action'] ?? 'login';
        $forgotUrl   = $opts['forgot_url'] ?? 'forgot-password';
        $signupUrl   = $opts['signup_url'] ?? 'signup';
        $googleUrl   = $opts['google_url'] ?? 'social-login?provider=google';
        $title       = $opts['title'] ?? 'Welcome Back';
        $subtitle    = $opts['subtitle'] ?? 'Sign in to access your unified workspace';
        $submitLabel = $opts['submit_label'] ?? 'Sign In';

        ob_start();
        ?>
        <section class="auth-right-col" aria-label="Sign in form">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <a href="/" class="auth-brand-badge" aria-label="Dameosai home">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 4h7.2C16.8 4 20 7.1 20 12s-3.2 8-7.8 8H5V4Z" stroke="#0066FF" stroke-width="2.4" stroke-linejoin="round"/>
                            <circle cx="11.5" cy="12" r="2.2" fill="#0066FF"/>
                            <path d="M5 12h4.3" stroke="#0A0A0A" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </a>

                    <header class="auth-card-head">
                        <h1 class="auth-title"><?php echo $esc($title); ?></h1>
                        <p class="auth-subtitle"><?php echo $esc($subtitle); ?></p>
                    </header>

                    <form id="login-form" class="auth-form" method="POST" action="<?php echo $esc($action); ?>" novalidate>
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

                        <div class="auth-divider">
                            <span>Or Continue With</span>
                        </div>

                        <a href="<?php echo $esc($googleUrl); ?>" class="auth-btn-google">
                            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                                <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.4-.4-3.5Z"/>
                                <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7Z"/>
                                <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44Z"/>
                                <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.2-.1-2.4-.4-3.5Z"/>
                            </svg>
                            <span>Google</span>
                        </a>

                        <p class="auth-switch-text">
                            Don&apos;t have an account?
                            <a href="<?php echo $esc($signupUrl); ?>" class="auth-link-accent">Sign up</a>
                        </p>
                    </form>
                </div>
            </div>

            <div class="auth-trust-card">
                <div class="auth-avatar-stack" aria-hidden="true">
                    <span class="auth-avatar auth-avatar-1">D</span>
                    <span class="auth-avatar auth-avatar-2">L</span>
                    <span class="auth-avatar auth-avatar-3">S</span>
                </div>
                <div class="auth-trust-copy">
                    <strong class="auth-trust-title">Unified Ecosystem</strong>
                    <span class="auth-trust-sub">Dameosai &bull; LMS &bull; PMS &bull; HRMS &bull; Support</span>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
