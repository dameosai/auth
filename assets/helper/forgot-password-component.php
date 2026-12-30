<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Forgot-Password OTP Component
 * ============================================================ */
if (!function_exists('auth_render_otp_boxes')) {
    function auth_render_otp_boxes(string $fieldName = 'otp'): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        ob_start();
        ?>
        <input type="hidden" name="<?php echo $esc($fieldName); ?>" value="" data-otp-value />
        <div class="grid grid-cols-6 gap-2" data-otp-group>
            <?php for ($i = 0; $i < 6; $i++): ?>
                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    aria-label="OTP digit <?php echo $i + 1; ?>"
                    data-otp-digit
                    class="w-11 sm:w-12 h-12 mx-auto text-center text-lg font-bold rounded-xl border border-slate-200 bg-[#f3f4f6] text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors"
                />
            <?php endfor; ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

if (!function_exists('auth_render_forgot_password_form')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_forgot_password_form(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $step       = (string) ($opts['step'] ?? 'lookup');
        $action     = (string) ($opts['action'] ?? (function_exists('auth_base_url') ? auth_base_url('forgot-password') : 'forgot-password'));
        $csrf       = (string) ($opts['csrf_token'] ?? (function_exists('generate_csrf_token') ? generate_csrf_token() : ''));
        $cooldown   = max(0, (int) ($opts['cooldown'] ?? 0));
        $loginUrl   = (string) ($opts['login_url'] ?? (function_exists('auth_base_url') ? auth_base_url('login') : 'login'));
        $identifier = (string) ($opts['identifier'] ?? '');

        ob_start();
        ?>
        <?php
        $noticeType = (string) ($opts['notice_type'] ?? 'error');
        $noticeMsg  = (string) ($opts['notice'] ?? ($opts['error'] ?? ''));
        if ($noticeMsg !== '' && function_exists('dameos_render_notice')) {
            echo dameos_render_notice($noticeType, $noticeMsg);
        }
        ?>
        <form method="POST" action="<?php echo $esc($action); ?>" class="space-y-4" novalidate>
            <?php if ($csrf !== ''): ?>
                <input type="hidden" name="csrf_token" value="<?php echo $esc($csrf); ?>">
            <?php endif; ?>

            <?php if ($step === 'verify_otp'): ?>
                <input type="hidden" name="action" value="verify_otp">
                <div class="space-y-2 text-center">
                    <p class="text-xs text-slate-600">Enter the 6-digit verification code sent to you.</p>
                    <?php echo auth_render_otp_boxes('otp'); ?>
                </div>
                <button type="submit" class="w-full py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Verify Code</button>
                <div class="text-center pt-1">
                    <button
                        type="submit"
                        name="resend"
                        value="1"
                        id="resend-otp-btn"
                        data-cooldown="<?php echo $cooldown; ?>"
                        <?php echo $cooldown > 0 ? 'disabled' : ''; ?>
                        class="px-4 py-2 rounded-full text-xs font-semibold border transition-colors border-[#0066cc] text-[#0066cc] bg-white hover:bg-[#eff6ff] cursor-pointer"
                    >
                        <?php echo $cooldown > 0 ? 'Send OTP (' . $cooldown . 's)' : 'Send OTP'; ?>
                    </button>
                </div>
            <?php elseif ($step === 'reset'): ?>
                <input type="hidden" name="action" value="reset_password">
                <div class="space-y-1.5">
                    <label for="new-password" class="block text-xs font-semibold text-slate-700">New Password</label>
                    <input type="password" id="new-password" name="password" autocomplete="new-password" required placeholder="At least 8 characters" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <div class="space-y-1.5">
                    <label for="confirm-new-password" class="block text-xs font-semibold text-slate-700">Confirm Password</label>
                    <input type="password" id="confirm-new-password" name="confirm_password" autocomplete="new-password" required placeholder="Repeat new password" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <button type="submit" class="w-full py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Update Password</button>
            <?php else: ?>
                <input type="hidden" name="action" value="lookup">
                <div class="space-y-1.5">
                    <label for="recovery-identifier" class="block text-xs font-semibold text-slate-700">Email or Username</label>
                    <input type="text" id="recovery-identifier" name="identifier" value="<?php echo $esc($identifier); ?>" required placeholder="Enter your email or username" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-[#f3f4f6] text-sm text-[#0a0a0a] focus:outline-none focus:bg-white focus:border-[#0066ff] focus:ring-2 focus:ring-[#0066ff]/15 transition-colors" />
                </div>
                <button type="submit" class="w-full py-3 rounded-full bg-[#0066ff] hover:bg-[#0052cc] text-white text-sm font-semibold transition-colors cursor-pointer">Continue</button>
            <?php endif; ?>

            <p class="text-center text-xs text-slate-500 pt-2">
                <a href="<?php echo $esc($loginUrl); ?>" class="font-semibold text-[#0066cc] hover:text-[#0066ff] underline">Back to Sign In</a>
            </p>
        </form>
        <?php
        return (string) ob_get_clean();
    }
}

require_once __DIR__ . '/left-panel.php';

if (!function_exists('auth_render_forgot_password_page')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_forgot_password_page(array $opts = []): string
    {
        return auth_render_split_layout(
            auth_render_forgot_password_form($opts),
            array_merge([
                'eyebrow'  => 'Account Recovery',
                'heading'  => 'Reset your password.',
                'subtitle' => 'Verify your identity with a one-time 6-digit code and regain access safely.',
            ], (array) ($opts['left'] ?? []))
        );
    }
}
