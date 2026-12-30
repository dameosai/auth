<?php
declare(strict_types=1);

/* ============================================================
 * Reusable Left Showcase Panel (Dameosai Design System)
 * ============================================================ */
if (!function_exists('auth_render_left_panel')) {
    /**
     * @param array<string, string> $opts
     */
    function auth_render_left_panel(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $bgTitle   = $opts['bg_title'] ?? 'SMART LOGIN';
        $bgSub     = $opts['bg_sub'] ?? 'ASSISTANCE';
        $heading   = $opts['heading'] ?? 'Intelligent AI Assistance';
        $subtitle  = $opts['subtitle'] ?? 'Experience smarter conversations with AI-powered responses, personalized insights & seamless productivity across every interaction.';

        ob_start();
        ?>
        <aside class="auth-left-panel" aria-label="Dameosai overview">
            <div class="auth-left-stage" aria-hidden="true">
                <div class="auth-left-wordmark"><?php echo $esc($bgTitle); ?></div>
                <div class="auth-left-subword"><?php echo $esc($bgSub); ?></div>

                <div class="auth-orb-wrap">
                    <div class="auth-orb">
                        <span class="auth-orb-specular"></span>
                        <span class="auth-orb-rim"></span>
                    </div>
                    <div class="auth-orb-horizon"></div>
                    <div class="auth-orb-reflection"></div>
                </div>
            </div>

            <div class="auth-left-copy">
                <h2 class="auth-left-title"><?php echo $esc($heading); ?></h2>
                <p class="auth-left-desc"><?php echo $esc($subtitle); ?></p>
                <p class="auth-left-copyright">&copy; <?php echo date('Y'); ?> DAMEOSAI</p>
            </div>
        </aside>
        <?php
        return (string) ob_get_clean();
    }
}
