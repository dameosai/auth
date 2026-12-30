<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';

/* ============================================================
 * Reusable 3-Bar Forgot-Password Component (Dameosai Design System)
 * Bar 1: Username or Email
 * Bar 2: Channel dropdown (Email / WhatsApp / SMS disabled) + 60s timer + 6-digit OTP boxes
 * Bar 3: New Password & Confirm Password
 * ============================================================ */
if (!function_exists('auth_render_forgot_password_component')) {
    /**
     * @param array<string, string> $opts
     */
    function auth_render_forgot_password_component(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $action   = $opts['action'] ?? 'forgot-password';
        $loginUrl = $opts['login_url'] ?? 'login';
        $logoUrl  = $opts['logo_url'] ?? 'assets/img/logo.png';
        $title    = $opts['title'] ?? 'Recover Password';
        $subtitle = $opts['subtitle'] ?? 'Verify your identity to reset your password';

        ob_start();
        ?>
        <section class="auth-right-col" aria-label="Password recovery form">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <a href="/" class="auth-brand-badge" aria-label="Dameosai home">
                        <img src="<?php echo $esc($logoUrl); ?>" alt="Dameosai" class="auth-logo-img" />
                    </a>

                    <header class="auth-card-head">
                        <h1 class="auth-title"><?php echo $esc($title); ?></h1>
                        <p class="auth-subtitle"><?php echo $esc($subtitle); ?></p>
                    </header>

                    <!-- Visual progress bars (no step numbers/text) -->
                    <div class="auth-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" data-progress-bars>
                        <span class="auth-progress-bar is-active"></span>
                        <span class="auth-progress-bar"></span>
                        <span class="auth-progress-bar"></span>
                    </div>

                    <div id="forgot-error" class="auth-form-error" role="alert" hidden></div>

                    <form id="forgot-form" class="auth-form" method="POST" action="<?php echo $esc($action); ?>" novalidate>
                        <!-- First Panel: Username or Email -->
                        <div class="auth-step" data-forgot-step="0">
                            <div class="auth-field">
                                <label for="forgot-identifier" class="auth-label">Username or Email</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="5" width="18" height="14" rx="3"/>
                                            <path d="m3 7 9 6 9-6"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        id="forgot-identifier"
                                        name="identifier"
                                        class="auth-input"
                                        placeholder="Enter your username or email"
                                        autocomplete="username"
                                        required
                                    />
                                </div>
                            </div>

                            <button type="button" class="auth-btn-primary" data-step-next>Continue</button>
                        </div>

                        <!-- Second Panel: Delivery Channel + 60s Send Code + 6-digit OTP Boxes -->
                        <div class="auth-step" data-forgot-step="1" hidden>
                            <div class="auth-field">
                                <label class="auth-label" for="otp-digit-1">Enter 6-Digit Code</label>
                                <input type="hidden" name="otp" id="forgot-otp-value" data-otp-value value="" />
                                <div class="auth-otp-grid" data-otp-group>
                                    <?php for ($i = 1; $i <= 6; $i++): ?>
                                        <input
                                            type="text"
                                            id="otp-digit-<?php echo $i; ?>"
                                            inputmode="numeric"
                                            maxlength="1"
                                            class="auth-otp-box"
                                            aria-label="Digit <?php echo $i; ?>"
                                            data-otp-digit
                                            required
                                        />
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="auth-field">
                                <label for="forgot-channel" class="auth-label">Send Verification Code Via</label>
                                <div class="auth-channel-row">
                                    <select id="forgot-channel" name="channel" class="auth-select" required>
                                        <option value="email">Email</option>
                                        <option value="whatsapp">WhatsApp</option>
                                        <option value="sms" disabled>SMS (Coming Soon)</option>
                                    </select>
                                    <button type="button" id="forgot-send-code" class="auth-btn-send" data-cooldown-seconds="60">
                                        Send Code
                                    </button>
                                </div>
                            </div>

                            <div class="auth-step-actions">
                                <button type="button" class="auth-btn-secondary" data-step-prev>Back</button>
                                <button type="button" class="auth-btn-primary" data-step-next>Verify Code</button>
                            </div>
                        </div>

                        <!-- Third Panel: New Password & Confirm Password -->
                        <div class="auth-step" data-forgot-step="2" hidden>
                            <div class="auth-field">
                                <label for="forgot-password" class="auth-label">New Password</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="password"
                                        id="forgot-password"
                                        name="password"
                                        class="auth-input auth-input-has-toggle"
                                        placeholder="At least 8 characters"
                                        autocomplete="new-password"
                                        required
                                    />
                                    <button type="button" class="auth-password-toggle" aria-label="Show password" aria-pressed="false" data-password-toggle="forgot-password">
                                        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9"/><path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2"/><path d="m2 2 20 20"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="auth-field">
                                <label for="forgot-confirm" class="auth-label">Confirm Password</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="password"
                                        id="forgot-confirm"
                                        name="confirm_password"
                                        class="auth-input auth-input-has-toggle"
                                        placeholder="Repeat your new password"
                                        autocomplete="new-password"
                                        required
                                    />
                                    <button type="button" class="auth-password-toggle" aria-label="Show password" aria-pressed="false" data-password-toggle="forgot-confirm">
                                        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9"/><path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2"/><path d="m2 2 20 20"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="auth-step-actions">
                                <button type="button" class="auth-btn-secondary" data-step-prev>Back</button>
                                <button type="submit" class="auth-btn-primary">Reset Password</button>
                            </div>
                        </div>

                        <p class="auth-switch-text">
                            Remembered your password?
                            <a href="<?php echo $esc($loginUrl); ?>" class="auth-link-accent">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
