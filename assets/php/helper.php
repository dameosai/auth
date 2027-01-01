<?php
declare(strict_types=1);

/* ============================================================
 * 1. Live Root & Centralized Config Hub (components/db/config.php)
 *    Loads db.php, .env, all components/* & helper/* modules.
 * ============================================================ */
if (!defined('DAMEOS_PORTAL')) {
    define('DAMEOS_PORTAL', 'auth');
}

$liveRoot    = '/home/sites/31a/f/ff536b85a5';
$centralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);
$centralCfg  = $centralRoot . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'config.php';

if (is_file($centralCfg)) {
    require_once $centralCfg;
}

$authRecaptchaHelper = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'helper' . DIRECTORY_SEPARATOR . 'recaptcha.php';
if (is_file($authRecaptchaHelper)) {
    require_once $authRecaptchaHelper;
}

/* ============================================================
 * 2. Environment-Driven Auth & Site URLs + DB Settings (No Demo Data)
 * ============================================================ */
$auth_settings = function_exists('dameos_load_site_settings') ? dameos_load_site_settings() : [];
$auth_urls     = function_exists('dameos_portal_urls') ? dameos_portal_urls() : [];
$auth_url      = rtrim((string) ($auth_urls['auth'] ?? ''), '/');
$site_url      = rtrim((string) ($auth_urls['site'] ?? ''), '/');

if (!function_exists('auth_base_url')) {
    function auth_base_url(string $path = ''): string
    {
        $base  = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('AUTH_SITE_URL', '') ?? '')), '/') : '';
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : '/' . $clean;
        }
        return $clean === '' ? $base : $base . '/' . $clean;
    }
}

if (!function_exists('site_base_url')) {
    function site_base_url(string $path = ''): string
    {
        $base  = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('SITE_URL', '') ?? '')), '/') : '';
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : '/' . $clean;
        }
        return $clean === '' ? $base : $base . '/' . $clean;
    }
}

if (!function_exists('admin_dashboard_url')) {
    function admin_dashboard_url(): string
    {
        $adminBase = function_exists('dameos_env') ? rtrim(trim((string) (dameos_env('ADMIN_SITE_URL', '') ?? '')), '/') : '';
        return $adminBase !== '' ? $adminBase . '/index' : site_base_url();
    }
}

if (!function_exists('auth_resolve_post_login_url')) {
    /**
     * Authoritative RBAC-aware post-login redirect resolver:
     *   - user        -> always SITE_URL (from .env), or safe dameosai.com/policies path
     *   - admin/super -> full access to ALL *.dameosai.com portals (honors ?redirect=, else ADMIN_SITE_URL/index)
     *   - custom role -> checks role_portal_permissions configured in Admin Panel
     */
    function auth_resolve_post_login_url(string $role, string $requestedRedirect = ''): string
    {
        $r        = strtolower(trim($role));
        $siteUrl  = site_base_url();
        $siteUrl  = $siteUrl !== '' ? rtrim($siteUrl, '/') . '/' : '/';
        $req      = trim($requestedRedirect);

        if ($req !== '' && filter_var($req, FILTER_VALIDATE_URL)) {
            $parts  = parse_url($req);
            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            $host   = strtolower((string) ($parts['host'] ?? ''));
            $isOwnDomain = ($scheme === 'https' || $scheme === 'http')
                && ($host === 'dameosai.com' || str_ends_with($host, '.dameosai.com'));

            if ($isOwnDomain) {
                $portalByHost = match ($host) {
                    'admin.dameosai.com'    => 'central',
                    'lms.dameosai.com'      => 'lms',
                    'hrms.dameosai.com'     => 'hrms',
                    'pms.dameosai.com'      => 'pms',
                    'support.dameosai.com'  => 'support',
                    'policies.dameosai.com' => 'policies',
                    'auth.dameosai.com'     => '',
                    default                 => 'dameosai',
                };

                if ($portalByHost !== '') {
                    if ($r === 'admin' || $r === 'super-admin') {
                        return $req;
                    }
                    if ($r === 'user') {
                        if ($portalByHost === 'dameosai' || $portalByHost === 'policies') {
                            return $req;
                        }
                    } elseif (
                        $portalByHost === 'dameosai'
                        || $portalByHost === 'policies'
                        || (function_exists('dameos_rbac_can_access_portal') && dameos_rbac_can_access_portal($r, $portalByHost))
                    ) {
                        return $req;
                    }
                }
            }
        }

        if ($r === 'user') {
            return $siteUrl;
        }
        if ($r === 'admin' || $r === 'super-admin') {
            return admin_dashboard_url();
        }
        if (function_exists('dameos_rbac_redirect_url_for_role')) {
            $rbacDest = dameos_rbac_redirect_url_for_role($r);
            if ($rbacDest !== '') {
                return $rbacDest;
            }
        }
        return $siteUrl;
    }
}

/* ============================================================
 * 3. Centralized Countries Helpers (components/countries.php)
 * ============================================================ */
if (!function_exists('auth_get_countries')) {
    /** @return array<int, array{iso: string, dial: string, name: string}> */
    function auth_get_countries(): array
    {
        return function_exists('dameos_get_countries') ? dameos_get_countries() : [];
    }
}

if (!function_exists('auth_country_phone_placeholder')) {
    function auth_country_phone_placeholder(string $iso): string
    {
        return function_exists('dameos_country_phone_placeholder') ? dameos_country_phone_placeholder($iso) : '';
    }
}

if (!function_exists('auth_country_phone_max_digits')) {
    function auth_country_phone_max_digits(string $iso): int
    {
        return function_exists('dameos_country_phone_max_digits') ? dameos_country_phone_max_digits($iso) : 12;
    }
}

if (!function_exists('auth_country_currencies')) {
    /** @return array<string, array{code: string, name: string, symbol: string}> */
    function auth_country_currencies(): array
    {
        return function_exists('dameos_country_currencies') ? dameos_country_currencies() : [];
    }
}

if (!function_exists('auth_country_currency')) {
    /** @return array{code: string, name: string, symbol: string} */
    function auth_country_currency(string $iso): array
    {
        return function_exists('dameos_country_currency') ? dameos_country_currency($iso) : ['code' => '', 'name' => '', 'symbol' => ''];
    }
}

if (!function_exists('auth_country_regions')) {
    /** @return array<string, string> */
    function auth_country_regions(): array
    {
        return function_exists('dameos_country_regions') ? dameos_country_regions() : [];
    }
}

if (!function_exists('auth_country_region')) {
    function auth_country_region(string $iso): string
    {
        return function_exists('dameos_country_region') ? dameos_country_region($iso) : '';
    }
}

if (!function_exists('auth_country_languages')) {
    /** @return array<int, string> */
    function auth_country_languages(string $iso): array
    {
        return function_exists('dameos_country_languages') ? dameos_country_languages($iso) : [];
    }
}

/* ============================================================
 * 4. Output Escaping & Centralized Notices (error-message.php)
 * ============================================================ */
if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('auth_log')) {
    /**
     * Writes structured per-file logs to logs/auth-{file}.log
     * (e.g. auth-login.log, auth-signup.log, auth-social-login.log).
     *
     * @param array<string, mixed> $context
     */
    function auth_log(string $file, string $level, string $event, string $message, array $context = []): void
    {
        if (function_exists('dameos_write_log')) {
            dameos_write_log('auth-' . $file, $level, $event, $message, $context);
        }
    }
}

/* ============================================================
 * 4b. Auth DB Action Wrappers (Calls components/db/helper.php)
 * ============================================================ */
if (!function_exists('auth_login_user')) {
    /** @return array{ok: bool, code: string, user: array<string, mixed>|null} */
    function auth_login_user(string $identifier, string $password, int $ttlSeconds = 86400): array
    {
        if (!function_exists('dameos_auth_verify_login')) {
            auth_log('login', 'error', 'auth_helper_missing', 'dameos_auth_verify_login is unavailable (central components not loaded).');
            return ['ok' => false, 'code' => 'service_unavailable', 'user' => null];
        }
        $res = dameos_auth_verify_login($identifier, $password);
        if ($res['ok'] && is_array($res['user']) && function_exists('dameos_auth_create_session')) {
            dameos_auth_create_session($res['user'], max(300, $ttlSeconds));
        }
        return $res;
    }
}

if (!function_exists('auth_send_reset_otp')) {
    /** @return array{ok: bool, code: string, message: string, cooldown: int, masked_target: string} */
    function auth_send_reset_otp(string $identifier, string $channel = 'email'): array
    {
        if (!function_exists('dameos_auth_send_reset_otp')) {
            auth_log('forgot-password', 'error', 'otp_helper_missing', 'dameos_auth_send_reset_otp is unavailable.');
            return [
                'ok'            => false,
                'code'          => 'service_unavailable',
                'message'       => auth_message('service_unavailable'),
                'cooldown'      => 0,
                'masked_target' => '',
            ];
        }
        return dameos_auth_send_reset_otp($identifier, $channel);
    }
}

if (!function_exists('auth_verify_reset_otp')) {
    /** @return array{ok: bool, code: string, message: string} */
    function auth_verify_reset_otp(string $identifier, string $otp): array
    {
        if (!function_exists('dameos_auth_verify_reset_otp')) {
            auth_log('forgot-password', 'error', 'otp_helper_missing', 'dameos_auth_verify_reset_otp is unavailable.');
            return ['ok' => false, 'code' => 'service_unavailable', 'message' => auth_message('service_unavailable')];
        }
        return dameos_auth_verify_reset_otp($identifier, $otp);
    }
}

if (!function_exists('auth_register_user')) {
    /**
     * @param array<string, string> $data
     * @return array{ok: bool, code: string, user_id: string, activation_token: string, email_sent?: bool, masked_email?: string}
     */
    function auth_register_user(array $data): array
    {
        return function_exists('dameos_auth_register_user')
            ? dameos_auth_register_user($data)
            : ['ok' => false, 'code' => 'service_unavailable', 'user_id' => '', 'activation_token' => '', 'email_sent' => false, 'masked_email' => ''];
    }
}

if (!function_exists('auth_check_availability')) {
    /**
     * @return array{ok: bool, valid: bool, available: bool, message: string}
     */
    function auth_check_availability(string $field, string $value): array
    {
        if (!function_exists('dameos_auth_check_availability')) {
            return ['ok' => false, 'valid' => false, 'available' => false, 'message' => auth_message('service_unavailable')];
        }
        return dameos_auth_check_availability($field, $value);
    }
}

if (!function_exists('auth_reset_password')) {
    /** @return array{ok: bool, code: string} */
    function auth_reset_password(string $identifier, string $otp, string $newPassword, string $confirmPassword): array
    {
        return function_exists('dameos_auth_reset_password')
            ? dameos_auth_reset_password($identifier, $otp, $newPassword, $confirmPassword)
            : ['ok' => false, 'code' => 'service_unavailable'];
    }
}

if (!function_exists('auth_activate_account')) {
    /** @return array{state: string, code: string} */
    function auth_activate_account(string $token): array
    {
        return function_exists('dameos_auth_activate_account')
            ? dameos_auth_activate_account($token)
            : ['state' => 'expired', 'code' => 'service_unavailable'];
    }
}

if (!function_exists('auth_inspect_activation_token')) {
    function auth_inspect_activation_token(string $token): string
    {
        return function_exists('dameos_auth_inspect_activation_token')
            ? dameos_auth_inspect_activation_token($token)
            : 'expired';
    }
}

if (!function_exists('auth_message')) {
    function auth_message(string $key, string $fallback = ''): string
    {
        return function_exists('dameos_error_message')
            ? dameos_error_message($key, $fallback)
            : $fallback;
    }
}

if (!function_exists('auth_flash')) {
    function auth_flash(string $type, string $message): void
    {
        if (function_exists('dameos_flash_set')) {
            dameos_flash_set($type, $message);
        }
    }
}

if (!function_exists('auth_render_notice')) {
    function auth_render_notice(string $type, string $message): string
    {
        return function_exists('dameos_render_notice')
            ? dameos_render_notice($type, $message)
            : '';
    }
}

if (!function_exists('auth_render_flash_notice')) {
    /**
     * Renders any session flash notice (or catalog-mapped query error/success)
     * strictly through components/components/error-message.php.
     */
    function auth_render_flash_notice(): string
    {
        if (function_exists('dameos_render_flash_notice')) {
            $html = dameos_render_flash_notice();
            if ($html !== '') {
                return $html;
            }
        }

        // Minor: Map known redirect query keys via centralized catalog only.
        $errKey = strtolower(trim((string) ($_GET['error'] ?? '')));
        if ($errKey !== '' && function_exists('dameos_message_catalog')) {
            $catalog = dameos_message_catalog();
            if (isset($catalog[$errKey])) {
                return auth_render_notice('error', $catalog[$errKey]);
            }
        }

        $okKey = strtolower(trim((string) ($_GET['oauth'] ?? '')));
        if ($okKey === 'ok') {
            return auth_render_notice('success', auth_message('oauth_ok'));
        }

        return '';
    }
}

if (!function_exists('auth_render_js_notice')) {
    /**
     * Hidden client-side validation container using the exact shared
     * dameos-notice styling from components/components/error-message.php.
     */
    function auth_render_js_notice(string $id, string $type = 'error'): string
    {
        $safeType = in_array(strtolower(trim($type)), ['error', 'success', 'warning', 'info'], true)
            ? strtolower(trim($type))
            : 'error';
        $role = $safeType === 'error' ? 'alert' : 'status';
        $styles = [
            'error'   => 'border-color:#fecaca;background:#fef2f2;color:#991b1b;',
            'success' => 'border-color:#bbf7d0;background:#f0fdf4;color:#166534;',
            'warning' => 'border-color:#fde68a;background:#fffbeb;color:#92400e;',
            'info'    => 'border-color:#bfdbfe;background:#eff6ff;color:#1e40af;',
        ];

        return sprintf(
            '<div id="%s" class="dameos-notice dameos-notice-%s" role="%s" aria-live="polite" style="display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border:1px solid;border-radius:12px;font-size:13px;line-height:1.45;margin-bottom:16px;%s" hidden></div>',
            h($id),
            $safeType,
            $role,
            $styles[$safeType]
        );
    }
}

/* ============================================================
 * 5. Dynamic Branding, Logo, Favicon & SEO/Social Metadata
 * ============================================================ */
if (!function_exists('auth_site_name')) {
    function auth_site_name(): string
    {
        $name = function_exists('dameos_env') ? trim((string) (dameos_env('SITE_NAME', '') ?? '')) : '';
        return $name !== '' ? $name : 'Dameosai';
    }
}

if (!function_exists('auth_asset_url')) {
    /**
     * Resolves a local asset under auth/ with filemtime cache-busting.
     */
    function auth_asset_url(string $relativePath): string
    {
        $clean    = ltrim($relativePath, '/');
        $diskPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
        $url      = $clean;
        if (is_file($diskPath)) {
            $ver = (int) @filemtime($diskPath);
            if ($ver > 0) {
                $url .= '?v=' . $ver;
            }
        }
        return $url;
    }
}

if (!function_exists('auth_logo_url')) {
    /**
     * Resolves the brand logo URL strictly from DB settings (`logo_path`),
     * then optional .env override, then local assets/img/logo.* file.
     */
    function auth_logo_url(): string
    {
        global $auth_settings;
        $dbLogo = is_array($auth_settings) ? trim((string) ($auth_settings['logo_path'] ?? '')) : '';
        if ($dbLogo !== '') {
            return preg_match('#^https?://#i', $dbLogo) === 1 ? $dbLogo : site_base_url($dbLogo);
        }

        if (function_exists('dameos_env')) {
            foreach (['AUTH_LOGO_URL', 'SITE_LOGO_URL'] as $envKey) {
                $override = trim((string) (dameos_env($envKey, '') ?? ''));
                if ($override !== '') {
                    return $override;
                }
            }
        }

        $authRoot = dirname(__DIR__, 2);
        foreach (['assets/img/logo.png', 'assets/img/logo.svg', 'assets/img/logo.webp'] as $candidate) {
            if (is_file($authRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $candidate))) {
                return auth_asset_url($candidate);
            }
        }

        return '';
    }
}

if (!function_exists('auth_favicon_url')) {
    /**
     * Resolves the favicon URL strictly from DB settings (`favicon_path`),
     * then optional .env override, then local assets/img/favicon.*, or logo.
     */
    function auth_favicon_url(): string
    {
        global $auth_settings;
        $dbFavicon = is_array($auth_settings) ? trim((string) ($auth_settings['favicon_path'] ?? '')) : '';
        if ($dbFavicon !== '') {
            return preg_match('#^https?://#i', $dbFavicon) === 1 ? $dbFavicon : site_base_url($dbFavicon);
        }

        if (function_exists('dameos_env')) {
            foreach (['AUTH_FAVICON_URL', 'SITE_FAVICON_URL'] as $envKey) {
                $override = trim((string) (dameos_env($envKey, '') ?? ''));
                if ($override !== '') {
                    return $override;
                }
            }
        }

        $authRoot = dirname(__DIR__, 2);
        foreach (['assets/img/favicon.png', 'assets/img/favicon.ico', 'assets/img/favicon.svg', 'favicon.ico'] as $candidate) {
            if (is_file($authRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $candidate))) {
                return auth_asset_url($candidate);
            }
        }

        return auth_logo_url();
    }
}

if (!function_exists('auth_absolute_url')) {
    /**
     * Converts a relative asset or page path to an absolute URL when AUTH_SITE_URL is set.
     */
    function auth_absolute_url(string $path): string
    {
        $trimmed = trim($path);
        if ($trimmed === '' || preg_match('#^https?://#i', $trimmed) === 1) {
            return $trimmed;
        }
        return auth_base_url($trimmed);
    }
}

if (!function_exists('auth_render_logo')) {
    /**
     * Renders the unified brand logo link used across all 4 auth pages.
     *
     * @param array<string, string> $opts
     */
    function auth_render_logo(array $opts = []): string
    {
        $siteName = auth_site_name();
        $logoUrl  = isset($opts['logo_url']) && trim($opts['logo_url']) !== ''
            ? trim($opts['logo_url'])
            : auth_logo_url();
        $homeUrl  = isset($opts['home_url']) && trim($opts['home_url']) !== ''
            ? trim($opts['home_url'])
            : site_base_url();
        $alt      = isset($opts['alt']) && trim($opts['alt']) !== ''
            ? trim($opts['alt'])
            : $siteName;
        $imgClass = isset($opts['class']) && trim($opts['class']) !== ''
            ? trim($opts['class'])
            : 'auth-logo-img';

        if ($logoUrl === '') {
            return '<a href="' . h($homeUrl) . '" class="auth-brand-badge" aria-label="' . h($siteName . ' home') . '">'
                . '<span class="auth-brand-text">' . h($siteName) . '</span>'
                . '</a>';
        }

        return '<a href="' . h($homeUrl) . '" class="auth-brand-badge" aria-label="' . h($siteName . ' home') . '">'
            . '<img src="' . h($logoUrl) . '" alt="' . h($alt) . '" class="' . h($imgClass) . '" decoding="async" />'
            . '</a>';
    }
}

if (!function_exists('auth_page_meta')) {
    /**
     * Builds normalized SEO, robots, favicon, Open Graph, and Twitter/X metadata.
     *
     * @param array<string, mixed> $overrides
     * @return array<string, string>
     */
    function auth_page_meta(array $overrides = []): array
    {
        $siteName    = auth_site_name();
        $title       = trim((string) ($overrides['title'] ?? ($siteName . ' Account')));
        $description = trim((string) ($overrides['description'] ?? ('Secure authentication portal for ' . $siteName . ' workspaces.')));
        $keywordsRaw = $overrides['keywords'] ?? ($overrides['tags'] ?? '');
        $keywords    = is_array($keywordsRaw)
            ? implode(', ', array_filter(array_map('trim', array_map('strval', $keywordsRaw))))
            : trim((string) $keywordsRaw);

        $robots      = trim((string) ($overrides['robots'] ?? 'noindex, nofollow'));
        $author      = trim((string) ($overrides['author'] ?? $siteName));
        $themeColor  = trim((string) ($overrides['theme_color'] ?? '#0066FF'));
        $locale      = trim((string) ($overrides['og_locale'] ?? 'en_US'));
        $favicon     = trim((string) ($overrides['favicon'] ?? auth_favicon_url()));
        $image       = trim((string) ($overrides['image'] ?? ($overrides['og_image'] ?? auth_logo_url())));
        $imageAbs    = auth_absolute_url($image);

        $canonicalInput = trim((string) ($overrides['canonical'] ?? ''));
        $canonical      = $canonicalInput !== '' ? auth_absolute_url($canonicalInput) : '';

        $ogTitle       = trim((string) ($overrides['og_title'] ?? $title));
        $ogDescription = trim((string) ($overrides['og_description'] ?? $description));
        $ogType        = trim((string) ($overrides['og_type'] ?? 'website'));
        $ogUrl         = trim((string) ($overrides['og_url'] ?? $canonical));
        $ogSiteName    = trim((string) ($overrides['og_site_name'] ?? $siteName));

        $twitterCard  = trim((string) ($overrides['twitter_card'] ?? 'summary_large_image'));
        $twitterTitle = trim((string) ($overrides['twitter_title'] ?? $ogTitle));
        $twitterDesc  = trim((string) ($overrides['twitter_description'] ?? $ogDescription));
        $twitterImage = auth_absolute_url(trim((string) ($overrides['twitter_image'] ?? $image)));
        $twitterSite  = trim((string) ($overrides['twitter_site'] ?? (function_exists('dameos_env') ? (string) (dameos_env('TWITTER_HANDLE', '') ?? '') : '')));

        return [
            'title'               => $title,
            'description'         => $description,
            'keywords'            => $keywords,
            'robots'              => $robots,
            'author'              => $author,
            'theme_color'         => $themeColor,
            'canonical'           => $canonical,
            'favicon'             => $favicon,
            'og_type'             => $ogType,
            'og_site_name'        => $ogSiteName,
            'og_title'            => $ogTitle,
            'og_description'      => $ogDescription,
            'og_image'            => $imageAbs,
            'og_url'              => $ogUrl,
            'og_locale'           => $locale,
            'twitter_card'        => $twitterCard,
            'twitter_title'       => $twitterTitle,
            'twitter_description' => $twitterDesc,
            'twitter_image'       => $twitterImage,
            'twitter_site'        => $twitterSite,
        ];
    }
}

if (!function_exists('auth_render_meta_tags')) {
    /**
     * Renders production-grade HTML <title>, SEO, robots, favicon, Open Graph, and Twitter/X tags.
     *
     * @param array<string, string> $meta
     */
    function auth_render_meta_tags(array $meta): string
    {
        $lines = [];

        // Main document metadata
        $lines[] = '<title>' . h($meta['title']) . '</title>';
        $lines[] = '<meta name="title" content="' . h($meta['title']) . '" />';
        $lines[] = '<meta name="description" content="' . h($meta['description']) . '" />';
        if ($meta['keywords'] !== '') {
            $lines[] = '<meta name="keywords" content="' . h($meta['keywords']) . '" />';
        }
        $lines[] = '<meta name="author" content="' . h($meta['author']) . '" />';
        $lines[] = '<meta name="robots" content="' . h($meta['robots']) . '" />';
        $lines[] = '<meta name="googlebot" content="' . h($meta['robots']) . '" />';
        $lines[] = '<meta name="theme-color" content="' . h($meta['theme_color']) . '" />';
        $lines[] = '<meta name="referrer" content="strict-origin-when-cross-origin" />';

        // Canonical URL
        if ($meta['canonical'] !== '') {
            $lines[] = '<link rel="canonical" href="' . h($meta['canonical']) . '" />';
        }

        // Favicon & touch icon
        if ($meta['favicon'] !== '') {
            $ext  = strtolower(pathinfo((string) parse_url($meta['favicon'], PHP_URL_PATH), PATHINFO_EXTENSION));
            $mime = $ext === 'svg' ? 'image/svg+xml' : ($ext === 'ico' ? 'image/x-icon' : 'image/png');
            $lines[] = '<link rel="icon" type="' . h($mime) . '" href="' . h($meta['favicon']) . '" />';
            $lines[] = '<link rel="shortcut icon" type="' . h($mime) . '" href="' . h($meta['favicon']) . '" />';
            $lines[] = '<link rel="apple-touch-icon" href="' . h($meta['favicon']) . '" />';
        }

        // Open Graph (Facebook, LinkedIn, WhatsApp, Discord)
        $lines[] = '<meta property="og:type" content="' . h($meta['og_type']) . '" />';
        $lines[] = '<meta property="og:site_name" content="' . h($meta['og_site_name']) . '" />';
        $lines[] = '<meta property="og:title" content="' . h($meta['og_title']) . '" />';
        $lines[] = '<meta property="og:description" content="' . h($meta['og_description']) . '" />';
        $lines[] = '<meta property="og:locale" content="' . h($meta['og_locale']) . '" />';
        if ($meta['og_url'] !== '') {
            $lines[] = '<meta property="og:url" content="' . h($meta['og_url']) . '" />';
        }
        if ($meta['og_image'] !== '') {
            $lines[] = '<meta property="og:image" content="' . h($meta['og_image']) . '" />';
            $lines[] = '<meta property="og:image:alt" content="' . h($meta['og_title']) . '" />';
        }

        // Twitter / X Card
        $lines[] = '<meta name="twitter:card" content="' . h($meta['twitter_card']) . '" />';
        $lines[] = '<meta name="twitter:title" content="' . h($meta['twitter_title']) . '" />';
        $lines[] = '<meta name="twitter:description" content="' . h($meta['twitter_description']) . '" />';
        if ($meta['twitter_image'] !== '') {
            $lines[] = '<meta name="twitter:image" content="' . h($meta['twitter_image']) . '" />';
        }
        if ($meta['twitter_site'] !== '') {
            $lines[] = '<meta name="twitter:site" content="' . h($meta['twitter_site']) . '" />';
        }

        return implode("\n    ", $lines) . "\n";
    }
}
