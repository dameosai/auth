<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Login Form Component
 * ============================================================ */
if (!function_exists('auth_render_login_form')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_login_form(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $action      = (string) ($opts['action'] ?? (function_exists('auth_base_url') ? auth_base_url('login') : 'login'));
        $csrf        = (string) ($opts['csrf_token'] ?? (function_exists('generate_csrf_token') ? generate_csrf_token() : ''));
        $emailValue  = (string) ($opts['email'] ?? '');
        $recaptcha   = (string) ($opts['recaptcha_site_key'] ?? '');
        $forgotUrl   = (string) ($opts['forgot_url'] ?? (function_exists('auth_base_url') ? auth_base_url('forgot-password') : 'forgot-password'));
        $signupUrl   = (string) ($opts['signup_url'] ?? (function_exists('auth_base_url') ? auth_base_url('signup') : 'signup'));
        $submitLabel = (string) ($opts['submit_label'] ?? 'Sign In');

        ob_start();
        ?>
        <?php
        $noticeType = (string) ($opts['notice_type'] ?? 'error');
        $noticeMsg  = (string) ($opts['notice'] ?? ($opts['error'] ?? ''));
        if ($noticeMsg !== '' && function_exists('dameos_render_notice')) {
            echo dameos_render_notice($noticeType, $noticeMsg);
        }
        ?>
        <form id="login-form" method="POST" action="<?php echo $esc($action); ?>" class="space-y-4" novalidate>
            <?php if ($csrf !== ''): ?>
                <input type="hidden" name="csrf_token" value="<?php echo $esc($csrf); ?>">
            <?php endif; ?>

            <div class="space-y-1.5">
                <label for="login-email" class="block text-xs font-semibold text-slate-700">Email or Username</label>
                <input
                    type="text"
                    id="login-email"
                    name="email"
                    value="<?php echo $esc($emailValue); ?>"
                    autocomplete="username"
                    required
                    placeholder="Enter your email or username"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors"
                />
            </div>

            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label for="login-password" class="block text-xs font-semibold text-slate-700">Password</label>
                    <a href="<?php echo $esc($forgotUrl); ?>" class="text-xs font-semibold text-[#0066cc] hover:text-[#0066ff] transition-colors">Forgot password?</a>
                </div>
                <div class="relative">
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        autocomplete="current-password"
                        required
                        placeholder="Enter your password"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors"
                    />
                    <button type="button" class="password-toggle absolute inset-0" style="left:auto;right:0.75rem;" aria-label="Toggle password visibility">
                        <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                    </button>
                </div>
            </div>

            <?php if ($recaptcha !== ''): ?>
                <div class="recaptcha-holder pt-1">
                    <div id="login-recaptcha-box" class="g-recaptcha" data-sitekey="<?php echo $esc($recaptcha); ?>"></div>
                </div>
            <?php endif; ?>

            <button
                type="submit"
                id="submitBtn"
                class="w-full py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer"
            >
                <?php echo $esc($submitLabel); ?>
            </button>

            <p class="text-center text-xs text-slate-500 pt-2">
                Don&apos;t have an account?
                <a href="<?php echo $esc($signupUrl); ?>" class="font-semibold text-[#0066cc] hover:text-[#0066ff] underline">Create one</a>
            </p>
        </form>
        <?php
        return (string) ob_get_clean();
    }
}

require_once __DIR__ . '/left-panel.php';

if (!function_exists('auth_render_login_page')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_login_page(array $opts = []): string
    {
        return auth_render_split_layout(
            auth_render_login_form($opts),
            array_merge([
                'eyebrow'  => 'Welcome Back',
                'heading'  => 'Sign in to continue.',
                'subtitle' => 'Access your Dameosai, LMS, PMS, HRMS, and Support workspaces from one secure account.',
            ], (array) ($opts['left'] ?? []))
        );
    }
}
