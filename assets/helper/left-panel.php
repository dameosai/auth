<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Left Showcase Panel Component (Shared by Auth Views)
 * ============================================================ */
if (!function_exists('auth_render_left_panel')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_left_panel(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $siteName = (string) ($opts['site_name'] ?? 'Dameosai');
        $logoUrl  = (string) ($opts['logo_url'] ?? '');
        $homeUrl  = (string) ($opts['home_url'] ?? (function_exists('site_base_url') ? site_base_url() : '/'));
        $eyebrow  = (string) ($opts['eyebrow'] ?? 'Dameosai Account');
        $heading  = (string) ($opts['heading'] ?? 'One account for everything.');
        $subtitle = (string) ($opts['subtitle'] ?? 'Sign in once to access Dameosai, LMS, PMS, HRMS, and Support securely.');

        ob_start();
        ?>
        <aside
            class="hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-center rounded-[24px] p-12 xl:p-16 text-white relative overflow-hidden"
            style="background: radial-gradient(circle at 82% 18%, #0066ff 0%, #073854 44%, #041f2e 100%);"
        >
            <div class="max-w-lg space-y-8 relative z-10">
                <a href="<?php echo $esc($homeUrl); ?>" class="inline-flex items-center gap-3 focus:outline-none">
                    <?php if ($logoUrl !== ''): ?>
                        <img src="<?php echo $esc($logoUrl); ?>" alt="<?php echo $esc($siteName); ?>" class="h-9 sm:h-10 w-auto object-contain" />
                    <?php else: ?>
                        <span class="font-bold tracking-wider text-xl text-white"><?php echo $esc($siteName); ?></span>
                    <?php endif; ?>
                </a>

                <div class="space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-[.16em] text-white/70"><?php echo $esc($eyebrow); ?></p>
                    <h2 class="text-4xl xl:text-5xl font-extrabold tracking-tight uppercase leading-tight"><?php echo $esc($heading); ?></h2>
                    <p class="text-sm xl:text-base text-white/75 leading-relaxed"><?php echo $esc($subtitle); ?></p>
                </div>
            </div>
        </aside>
        <?php
        return (string) ob_get_clean();
    }
}

if (!function_exists('auth_render_split_layout')) {
    /**
     * Wraps the shared left showcase panel and right-side form/card HTML.
     *
     * @param array<string, mixed> $leftOpts
     */
    function auth_render_split_layout(string $rightHtml, array $leftOpts = []): string
    {
        ob_start();
        ?>
        <main class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12 p-3 sm:p-4 lg:p-5 gap-0 bg-white">
            <?php echo auth_render_left_panel($leftOpts); ?>
            <section class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center px-4 py-10 sm:px-8 sm:py-12 lg:px-10">
                <div class="w-full max-w-md mx-auto">
                    <?php echo $rightHtml; ?>
                </div>
            </section>
        </main>
        <?php
        return (string) ob_get_clean();
    }
}
