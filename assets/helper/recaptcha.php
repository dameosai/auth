<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';

/* ============================================================
 * Reusable CAPTCHA / reCAPTCHA Helper & Renderer (Auth Portal)
 * Interlinked with: components/helper/recaptcha-oauth.php
 * Supported modes:
 *   - custom
 *   - recaptcha_v2
 *   - recaptcha_v2_invisible
 *   - recaptcha_v3
 *   - recaptcha_enterprise_v2
 *   - recaptcha_enterprise_v2_invisible
 *   - recaptcha_enterprise_v3
 *   - cloudflare_turnstile
 * ============================================================ */

if (!function_exists('auth_captcha_modes')) {
    /** @return array<int, string> */
    function auth_captcha_modes(): array
    {
        return function_exists('dameos_captcha_supported_modes')
            ? dameos_captcha_supported_modes()
            : [
                'custom',
                'recaptcha_v2',
                'recaptcha_v2_invisible',
                'recaptcha_v3',
                'recaptcha_enterprise_v2',
                'recaptcha_enterprise_v2_invisible',
                'recaptcha_enterprise_v3',
                'cloudflare_turnstile',
            ];
    }
}

if (!function_exists('auth_captcha_active_mode')) {
    function auth_captcha_active_mode(): string
    {
        return function_exists('dameos_captcha_active_mode')
            ? dameos_captcha_active_mode()
            : '';
    }
}

if (!function_exists('auth_captcha_credentials')) {
    /**
     * @return array{mode: string, site_key: string, secret_key: string, project_id: string, api_key: string, min_score: float}
     */
    function auth_captcha_credentials(?string $mode = null): array
    {
        if (function_exists('dameos_captcha_get_credentials')) {
            return dameos_captcha_get_credentials($mode);
        }
        return [
            'mode'       => '',
            'site_key'   => '',
            'secret_key' => '',
            'project_id' => '',
            'api_key'    => '',
            'min_score'  => 0.5,
        ];
    }
}

if (!function_exists('auth_captcha_is_enabled')) {
    function auth_captcha_is_enabled(?string $mode = null): bool
    {
        return function_exists('dameos_captcha_is_configured')
            ? dameos_captcha_is_configured($mode)
            : false;
    }
}

if (!function_exists('auth_render_captcha_script')) {
    function auth_render_captcha_script(?string $mode = null): string
    {
        $creds = auth_captcha_credentials($mode);
        $type  = $creds['mode'];
        if ($type === '' || $type === 'custom' || !auth_captcha_is_enabled($type)) {
            return '';
        }

        $key = rawurlencode($creds['site_key']);
        switch ($type) {
            case 'recaptcha_v2':
            case 'recaptcha_v2_invisible':
                return '<script src="https://www.google.com/recaptcha/api.js" async defer></script>';

            case 'recaptcha_v3':
                return '<script src="https://www.google.com/recaptcha/api.js?render=' . $key . '" async defer></script>';

            case 'recaptcha_enterprise_v2':
            case 'recaptcha_enterprise_v2_invisible':
                return '<script src="https://www.google.com/recaptcha/enterprise.js" async defer></script>';

            case 'recaptcha_enterprise_v3':
                return '<script src="https://www.google.com/recaptcha/enterprise.js?render=' . $key . '" async defer></script>';

            case 'cloudflare_turnstile':
                return '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';

            default:
                return '';
        }
    }
}

if (!function_exists('auth_render_captcha_widget')) {
    function auth_render_captcha_widget(?string $mode = null, string $action = 'submit'): string
    {
        $creds = auth_captcha_credentials($mode);
        $type  = $creds['mode'];
        if ($type === '' || !auth_captcha_is_enabled($type)) {
            return '';
        }

        $esc     = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        $siteKey = $esc($creds['site_key']);
        $act     = $esc($action);

        switch ($type) {
            case 'custom':
                if (!function_exists('dameos_captcha_generate_custom')) {
                    return '';
                }
                $challenge = dameos_captcha_generate_custom();
                return '<div class="auth-field auth-captcha-custom" data-captcha-mode="custom">'
                    . '<label for="custom-captcha-answer" class="auth-label">Security Check: ' . $esc($challenge['question']) . '</label>'
                    . '<input type="hidden" name="custom_captcha_token" value="' . $esc($challenge['token']) . '" />'
                    . '<input type="text" id="custom-captcha-answer" name="custom_captcha_answer" class="auth-input" inputmode="numeric" placeholder="Enter answer" autocomplete="off" required />'
                    . '</div>';

            case 'recaptcha_v2':
                return '<div class="auth-captcha-wrap" data-captcha-mode="recaptcha_v2">'
                    . '<div class="g-recaptcha" data-sitekey="' . $siteKey . '"></div>'
                    . '</div>';

            case 'recaptcha_v2_invisible':
                return '<div class="auth-captcha-wrap" data-captcha-mode="recaptcha_v2_invisible">'
                    . '<div class="g-recaptcha" data-sitekey="' . $siteKey . '" data-size="invisible" data-callback="dameosCaptchaOnSubmit"></div>'
                    . '</div>';

            case 'recaptcha_v3':
                return '<input type="hidden" name="g-recaptcha-response" data-captcha-mode="recaptcha_v3" data-sitekey="' . $siteKey . '" data-action="' . $act . '" value="" />';

            case 'recaptcha_enterprise_v2':
                return '<div class="auth-captcha-wrap" data-captcha-mode="recaptcha_enterprise_v2">'
                    . '<div class="g-recaptcha" data-sitekey="' . $siteKey . '" data-action="' . $act . '"></div>'
                    . '</div>';

            case 'recaptcha_enterprise_v2_invisible':
                return '<div class="auth-captcha-wrap" data-captcha-mode="recaptcha_enterprise_v2_invisible">'
                    . '<div class="g-recaptcha" data-sitekey="' . $siteKey . '" data-size="invisible" data-action="' . $act . '" data-callback="dameosCaptchaOnSubmit"></div>'
                    . '</div>';

            case 'recaptcha_enterprise_v3':
                return '<input type="hidden" name="g-recaptcha-response" data-captcha-mode="recaptcha_enterprise_v3" data-sitekey="' . $siteKey . '" data-action="' . $act . '" value="" />';

            case 'cloudflare_turnstile':
                return '<div class="auth-captcha-wrap" data-captcha-mode="cloudflare_turnstile">'
                    . '<div class="cf-turnstile" data-sitekey="' . $siteKey . '" data-theme="light"></div>'
                    . '</div>';

            default:
                return '';
        }
    }
}

if (!function_exists('auth_verify_captcha')) {
    /**
     * @param array<string, mixed> $post
     * @return array{ok: bool, mode: string, message: string, score: float|null}
     */
    function auth_verify_captcha(array $post, string $expectedAction = 'submit', ?string $mode = null): array
    {
        if (function_exists('dameos_captcha_verify')) {
            return dameos_captcha_verify($post, $expectedAction, $mode);
        }
        return [
            'ok'      => false,
            'mode'    => '',
            'message' => 'Security verification module is unavailable.',
            'score'   => null,
        ];
    }
}
