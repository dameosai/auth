<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Multi-Step Signup Form Component
 * ============================================================ */
if (!function_exists('auth_render_signup_form')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_signup_form(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $action      = (string) ($opts['action'] ?? (function_exists('auth_base_url') ? auth_base_url('signup') : 'signup'));
        $csrf        = (string) ($opts['csrf_token'] ?? (function_exists('generate_csrf_token') ? generate_csrf_token() : ''));
        $recaptcha   = (string) ($opts['recaptcha_site_key'] ?? '');
        $loginUrl    = (string) ($opts['login_url'] ?? (function_exists('auth_base_url') ? auth_base_url('login') : 'login'));
        $firstName   = (string) ($opts['first_name'] ?? '');
        $lastName    = (string) ($opts['last_name'] ?? '');
        $username    = (string) ($opts['name'] ?? '');
        $email       = (string) ($opts['email'] ?? '');
        $company     = (string) ($opts['company'] ?? '');
        $isCompany   = !empty($opts['is_company']);

        ob_start();
        ?>
        <?php
        $noticeType = (string) ($opts['notice_type'] ?? 'error');
        $noticeMsg  = (string) ($opts['notice'] ?? ($opts['error'] ?? ''));
        if ($noticeMsg !== '' && function_exists('dameos_render_notice')) {
            echo dameos_render_notice($noticeType, $noticeMsg);
        }
        ?>
        <div class="flex items-center justify-center gap-2 mb-6" aria-hidden="true">
            <span id="indicator-step-1" class="h-1.5 w-8 rounded-full bg-[#062a3e] transition-all"></span>
            <span id="indicator-step-2" class="h-1.5 w-4 rounded-full bg-slate-200 transition-all"></span>
            <span id="indicator-step-3" class="h-1.5 w-4 rounded-full bg-slate-200 transition-all"></span>
        </div>

        <form id="signup-form" method="POST" action="<?php echo $esc($action); ?>" class="space-y-4" novalidate>
            <?php if ($csrf !== ''): ?>
                <input type="hidden" name="csrf_token" value="<?php echo $esc($csrf); ?>">
            <?php endif; ?>

            <!-- Step 1: Name -->
            <div class="signup-step space-y-4">
                <div class="space-y-1.5">
                    <label for="signup-firstname" class="block text-xs font-semibold text-slate-700">First Name</label>
                    <input type="text" id="signup-firstname" name="first_name" value="<?php echo $esc($firstName); ?>" required placeholder="First name" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <div class="space-y-1.5">
                    <label for="signup-lastname" class="block text-xs font-semibold text-slate-700">Last Name</label>
                    <input type="text" id="signup-lastname" name="last_name" value="<?php echo $esc($lastName); ?>" required placeholder="Last name" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <button type="button" onclick="window.goToStep && window.goToStep(2)" class="w-full py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Continue</button>
            </div>

            <!-- Step 2: Account Details -->
            <div class="signup-step hidden space-y-4">
                <div class="space-y-1.5">
                    <label for="signup-name" class="block text-xs font-semibold text-slate-700">Username</label>
                    <input type="text" id="signup-name" name="name" value="<?php echo $esc($username); ?>" required placeholder="Choose a username" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <div class="space-y-1.5">
                    <label for="signup-email" class="block text-xs font-semibold text-slate-700">Email Address</label>
                    <input type="email" id="signup-email" name="email" value="<?php echo $esc($email); ?>" required placeholder="you@example.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer select-none">
                    <input type="checkbox" id="is_company" name="is_company" value="1" <?php echo $isCompany ? 'checked' : ''; ?> class="w-4 h-4 rounded accent-[#062a3e]" />
                    Registering as a company?
                </label>
                <div id="company-name-container" class="space-y-1.5 <?php echo $isCompany ? '' : 'hidden'; ?>">
                    <label for="signup-company" class="block text-xs font-semibold text-slate-700">Company Name</label>
                    <input type="text" id="signup-company" name="company_name" value="<?php echo $esc($company); ?>" placeholder="Company name" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="window.goToStep && window.goToStep(1)" class="w-1/3 py-3 rounded-full border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors cursor-pointer">Back</button>
                    <button type="button" onclick="window.goToStep && window.goToStep(3)" class="w-2/3 py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Continue</button>
                </div>
            </div>

            <!-- Step 3: Password & Verification -->
            <div class="signup-step hidden space-y-4">
                <div class="space-y-1.5">
                    <label for="signup-password" class="block text-xs font-semibold text-slate-700">Password</label>
                    <div class="relative">
                        <input type="password" id="signup-password" name="password" autocomplete="new-password" required placeholder="At least 8 characters" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                        <button type="button" class="password-toggle absolute inset-0" style="left:auto;right:0.75rem;" aria-label="Toggle password visibility"><iconify-icon icon="mdi:eye-outline"></iconify-icon></button>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="signup-confirm" class="block text-xs font-semibold text-slate-700">Confirm Password</label>
                    <div class="relative">
                        <input type="password" id="signup-confirm" name="confirm_password" autocomplete="new-password" required placeholder="Repeat password" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                        <button type="button" class="password-toggle absolute inset-0" style="left:auto;right:0.75rem;" aria-label="Toggle password visibility"><iconify-icon icon="mdi:eye-outline"></iconify-icon></button>
                    </div>
                </div>
                <?php if ($recaptcha !== ''): ?>
                    <div class="recaptcha-holder pt-1">
                        <div id="signup-recaptcha-box" class="g-recaptcha" data-sitekey="<?php echo $esc($recaptcha); ?>"></div>
                    </div>
                <?php endif; ?>
                <div class="flex gap-3">
                    <button type="button" onclick="window.goToStep && window.goToStep(2)" class="w-1/3 py-3 rounded-full border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors cursor-pointer">Back</button>
                    <button type="submit" class="w-2/3 py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Create Account</button>
                </div>
            </div>

            <p class="text-center text-xs text-slate-500 pt-2">
                Already have an account?
                <a href="<?php echo $esc($loginUrl); ?>" class="font-semibold text-[#0066cc] hover:text-[#0066ff] underline">Sign in</a>
            </p>
        </form>
        <?php
        return (string) ob_get_clean();
    }
}

require_once __DIR__ . '/left-panel.php';

if (!function_exists('auth_render_signup_page')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_signup_page(array $opts = []): string
    {
        return auth_render_split_layout(
            auth_render_signup_form($opts),
            array_merge([
                'eyebrow'  => 'Get Started',
                'heading'  => 'Create your account.',
                'subtitle' => 'One unified account for every Dameosai platform, secured with Argon2id and verification.',
            ], (array) ($opts['left'] ?? []))
        );
    }
}
