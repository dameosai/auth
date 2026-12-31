<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Social Login Redirect Handler
 * Supports all providers in assets/helper/social.php via
 * centralized components/helper/social-oauth.php
 * ============================================================ */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/social.php';

$provider = strtolower(trim((string) ($_GET['provider'] ?? '')));
$action   = strtolower(trim((string) ($_GET['action'] ?? 'login'))) === 'signup' ? 'signup' : 'login';
$returnTo = $action === 'signup' ? 'signup' : 'login';

$catalog = auth_social_providers();
if (
    $provider === ''
    || !isset($catalog[$provider])
    || !function_exists('dameos_oauth_is_supported_provider')
    || !dameos_oauth_is_supported_provider($provider)
) {
    auth_flash('error', auth_message('unsupported_provider'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$creds = auth_social_credentials($provider);
if ($creds['client_id'] === '' || $creds['client_secret'] === '' || $creds['redirect_uri'] === '') {
    if (function_exists('dameos_oauth_log')) {
        dameos_oauth_log('warning', 'provider_not_configured', 'Social login attempted before .env credentials were set.', [
            'provider' => $provider,
            'flow'     => $action,
        ]);
    }
    auth_log('social-login', 'warning', 'provider_not_configured', 'Social login attempted without credentials.', ['provider' => $provider]);
    auth_flash('error', auth_message('provider_not_configured'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$state         = dameos_oauth_issue_state($provider, $action);
$codeChallenge = '';
if ($provider === 'x') {
    $pkce          = dameos_oauth_issue_pkce();
    $codeChallenge = $pkce['challenge'];
}

$authUrl = dameos_oauth_build_auth_url(
    $provider,
    $creds['client_id'],
    $creds['redirect_uri'],
    $state,
    $codeChallenge,
    $creds['tenant']
);

if ($authUrl === '') {
    auth_flash('error', auth_message('oauth_unavailable'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

if (function_exists('dameos_oauth_log')) {
    dameos_oauth_log('info', 'redirect_started', 'Redirecting user to social OAuth provider.', [
        'provider' => $provider,
        'flow'     => $action,
    ]);
}

header('Location: ' . $authUrl, true, 302);
exit;
