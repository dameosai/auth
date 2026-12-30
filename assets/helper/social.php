<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';

/* ============================================================
 * Reusable Social Media Login Buttons Component
 * Providers: google, facebook, linkedin, instagram, github,
 *            microsoft, apple, x
 * ============================================================ */
if (!function_exists('auth_social_providers')) {
    /**
     * @return array<string, array{label: string, icon: string}>
     */
    function auth_social_providers(): array
    {
        return [
            'google' => [
                'label' => 'Google',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.4-.4-3.5Z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7Z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44Z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.2-.1-2.4-.4-3.5Z"/></svg>',
            ],
            'facebook' => [
                'label' => 'Facebook',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#1877F2" d="M24 12.07C24 5.41 18.63 0 12 0S0 5.41 0 12.07c0 6.02 4.39 11.01 10.13 11.93v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.89v2.25h3.32l-.53 3.49h-2.79V24C19.61 23.08 24 18.09 24 12.07Z"/></svg>',
            ],
            'linkedin' => [
                'label' => 'LinkedIn',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A66C2" d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.59 0 4.26 2.36 4.26 5.44v6.3ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>',
            ],
            'instagram' => [
                'label' => 'Instagram',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#E4405F" d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.43.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23a3.7 3.7 0 0 1-.9 1.38c-.42.42-.82.68-1.38.9-.43.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.38c-.16-.43-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.43-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63a5.9 5.9 0 0 0-2.13 1.38A5.9 5.9 0 0 0 .63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.3.79.72 1.46 1.38 2.13a5.9 5.9 0 0 0 2.13 1.38c.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.9 5.9 0 0 0 2.13-1.38 5.9 5.9 0 0 0 1.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.9 5.9 0 0 0-1.38-2.13A5.9 5.9 0 0 0 19.86.63c-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0Zm0 5.84A6.16 6.16 0 1 0 12 18.16 6.16 6.16 0 0 0 12 5.84ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.41-10.4a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88Z"/></svg>',
            ],
            'github' => [
                'label' => 'GitHub',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A0A0A" d="M12 .5A11.5 11.5 0 0 0 .5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-1.97c-3.2.7-3.87-1.54-3.87-1.54-.52-1.33-1.28-1.69-1.28-1.69-1.04-.71.08-.7.08-.7 1.15.08 1.76 1.19 1.76 1.19 1.03 1.76 2.69 1.25 3.35.96.1-.74.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.68 0-1.25.45-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.04 0 0 .97-.31 3.17 1.18a11 11 0 0 1 5.78 0c2.2-1.49 3.17-1.18 3.17-1.18.62 1.58.23 2.75.11 3.04.74.8 1.18 1.83 1.18 3.08 0 4.41-2.69 5.39-5.25 5.67.41.36.78 1.06.78 2.13v3.16c0 .31.21.67.8.56A11.5 11.5 0 0 0 23.5 12 11.5 11.5 0 0 0 12 .5Z"/></svg>',
            ],
            'microsoft' => [
                'label' => 'Microsoft',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="1" width="10" height="10" fill="#F25022"/><rect x="13" y="1" width="10" height="10" fill="#7FBA00"/><rect x="1" y="13" width="10" height="10" fill="#00A4EF"/><rect x="13" y="13" width="10" height="10" fill="#FFB900"/></svg>',
            ],
            'apple' => [
                'label' => 'Apple',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A0A0A" d="M16.37 12.63c-.03-2.55 2.08-3.78 2.18-3.84-1.19-1.74-3.04-1.98-3.7-2-1.57-.16-3.07.93-3.87.93-.8 0-2.03-.91-3.34-.88-1.72.03-3.31 1-4.19 2.54-1.79 3.1-.46 7.69 1.28 10.21.85 1.23 1.87 2.61 3.2 2.56 1.29-.05 1.77-.83 3.33-.83 1.56 0 1.99.83 3.34.8 1.38-.03 2.25-1.25 3.1-2.49.98-1.43 1.38-2.81 1.4-2.88-.03-.01-2.68-1.03-2.71-4.12ZM13.84 5.26c.71-.86 1.19-2.06 1.06-3.26-1.02.04-2.26.68-2.99 1.54-.66.76-1.23 1.98-1.08 3.15 1.14.09 2.3-.58 3.01-1.43Z"/></svg>',
            ],
            'x' => [
                'label' => 'X',
                'icon'  => '<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A0A0A" d="M18.24 2.25h3.31l-7.23 8.26 8.5 11.24H16.2l-5.2-6.8-5.95 6.8H1.74l7.73-8.84L1.31 2.25h6.79l4.7 6.21 5.44-6.21Zm-1.16 17.52h1.83L7.08 4.13H5.11l11.97 15.64Z"/></svg>',
            ],
        ];
    }
}

if (!function_exists('auth_social_is_configured')) {
    function auth_social_is_configured(string $provider): bool
    {
        return function_exists('dameos_oauth_is_configured')
            ? dameos_oauth_is_configured($provider)
            : false;
    }
}

if (!function_exists('auth_social_configured_providers')) {
    /** @return array<int, string> */
    function auth_social_configured_providers(): array
    {
        return function_exists('dameos_oauth_configured_providers')
            ? dameos_oauth_configured_providers()
            : [];
    }
}

if (!function_exists('auth_social_credentials')) {
    /**
     * @return array{provider: string, client_id: string, client_secret: string, redirect_uri: string, tenant: string}
     */
    function auth_social_credentials(string $provider): array
    {
        if (function_exists('dameos_oauth_get_credentials')) {
            return dameos_oauth_get_credentials($provider);
        }
        return [
            'provider'      => strtolower(trim($provider)),
            'client_id'     => '',
            'client_secret' => '',
            'redirect_uri'  => '',
            'tenant'        => 'common',
        ];
    }
}

if (!function_exists('auth_render_social_button')) {
    /**
     * @param array<string, mixed> $opts
     */
    function auth_render_social_button(string $provider, array $opts = []): string
    {
        $catalog = auth_social_providers();
        $key     = strtolower(trim($provider));
        if (!isset($catalog[$key])) {
            return '';
        }

        $esc   = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        $meta  = $catalog[$key];
        $action = strtolower(trim((string) ($opts['action'] ?? 'login')));
        $url   = (string) ($opts['url'] ?? ('social-login?provider=' . urlencode($key) . ($action === 'signup' ? '&action=signup' : '')));
        $label = (string) ($opts['label'] ?? $meta['label']);
        $iconOnly = !empty($opts['icon_only']);

        $cls = $iconOnly ? 'auth-btn-social auth-btn-social-icon' : 'auth-btn-google auth-btn-social';
        $aria = $iconOnly ? ' aria-label="Continue with ' . $esc($meta['label']) . '"' : '';
        $text = $iconOnly ? '' : '<span>' . $esc($label) . '</span>';

        return '<a href="' . $esc($url) . '" class="' . $cls . '"' . $aria . '>' . $meta['icon'] . $text . '</a>';
    }
}

if (!function_exists('auth_render_social_buttons')) {
    /**
     * @param array<int, string>   $providers
     * @param array<string, mixed> $opts
     */
    function auth_render_social_buttons(
        array $providers = ['google', 'facebook', 'linkedin', 'instagram', 'github'],
        array $opts = []
    ): string {
        $esc         = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        $dividerText = (string) ($opts['divider'] ?? 'Or Continue With');
        $showDivider = !isset($opts['show_divider']) || (bool) $opts['show_divider'];
        $iconOnly    = !empty($opts['icon_only']);

        $buttons = [];
        foreach ($providers as $provider) {
            $html = auth_render_social_button($provider, $opts);
            if ($html !== '') {
                $buttons[] = $html;
            }
        }

        if ($buttons === []) {
            return '';
        }

        $gridClass = $iconOnly ? 'auth-social-icons' : (count($buttons) === 1 ? 'auth-social-single' : 'auth-social-grid');

        ob_start();
        if ($showDivider) {
            echo '<div class="auth-divider"><span>' . $esc($dividerText) . '</span></div>';
        }
        echo '<div class="' . $gridClass . '">' . implode("\n", $buttons) . '</div>';
        return (string) ob_get_clean();
    }
}
