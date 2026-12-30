<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Account Activation Card Component
 * ============================================================ */
if (!function_exists('auth_render_activate_card')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_activate_card(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $title     = (string) ($opts['title'] ?? 'Account Verification');
        $message   = (string) ($opts['message'] ?? '');
        $icon      = (string) ($opts['icon'] ?? '✓');
        $isSuccess = !empty($opts['success']);
        $loginUrl  = (string) ($opts['login_url'] ?? (function_exists('auth_base_url') ? auth_base_url('login') : 'login'));
        $homeUrl   = (string) ($opts['home_url'] ?? (function_exists('site_base_url') ? site_base_url() : '/'));
        $contactUrl = (string) ($opts['contact_url'] ?? (function_exists('site_base_url') ? site_base_url('contact') : '/contact'));

        $markBg    = $isSuccess ? '#eaf2ff' : '#fff1f2';
        $markColor = $isSuccess ? '#0066ff' : '#be123c';

        ob_start();
        ?>
        <main class="activation-card p-7 sm:p-10 text-center">
            <div
                class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-full text-2xl font-bold"
                style="background:<?php echo $esc($markBg); ?>;color:<?php echo $esc($markColor); ?>;"
                aria-hidden="true"
            >
                <?php echo $esc($icon); ?>
            </div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[.16em] text-[#0066ff]">Account verification</p>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[#0a0a0a]"><?php echo $esc($title); ?></h1>
            <p class="mx-auto mt-4 max-w-md text-sm leading-6 text-slate-600"><?php echo $esc($message); ?></p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <?php if ($isSuccess): ?>
                    <a href="<?php echo $esc($loginUrl); ?>" class="rounded-full bg-[#0066ff] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0052cc]">Sign in</a>
                <?php else: ?>
                    <a href="<?php echo $esc($contactUrl); ?>" class="rounded-full bg-[#0066ff] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0052cc]">Contact support</a>
                <?php endif; ?>
                <a href="<?php echo $esc($homeUrl); ?>" class="rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">Back to home</a>
            </div>
            <p class="mt-8 text-xs text-slate-400">&copy; <?php echo date('Y'); ?> Dameosai</p>
        </main>
        <?php
        return (string) ob_get_clean();
    }
}

require_once __DIR__ . '/left-panel.php';

if (!function_exists('auth_render_activate_page')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_activate_page(array $opts = []): string
    {
        return auth_render_split_layout(
            auth_render_activate_card($opts),
            array_merge([
                'eyebrow'  => 'Verification',
                'heading'  => 'Account activation.',
                'subtitle' => 'Confirming your email keeps your Dameosai account and workspaces protected.',
            ], (array) ($opts['left'] ?? []))
        );
    }
}
