<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Social OAuth Callback Handler
 * Supports GET callbacks and POST form_post (Apple) for all
 * providers in assets/helper/social.php via social-oauth.php
 * ============================================================ */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/assets/php/helper.php';
require_once __DIR__ . '/assets/helper/social.php';

// Apple uses response_mode=form_post; others use GET query parameters.
$input    = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') ? $_POST : $_GET;
$provider = strtolower(trim((string) ($input['provider'] ?? ($_GET['provider'] ?? ($_SESSION['oauth_provider'] ?? '')))));
$action   = strtolower(trim((string) ($_SESSION['oauth_action'] ?? 'login'))) === 'signup' ? 'signup' : 'login';
$returnTo = $action === 'signup' ? 'signup' : 'login';

$catalog = auth_social_providers();
if (
    $provider === ''
    || !isset($catalog[$provider])
    || !function_exists('dameos_oauth_is_supported_provider')
    || !dameos_oauth_is_supported_provider($provider)
) {
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('unsupported_provider'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

// Provider returned an error (e.g. user cancelled consent)
$oauthError = trim((string) ($input['error'] ?? ''));
if ($oauthError !== '') {
    dameos_oauth_log('warning', 'provider_error', 'Social OAuth provider returned an error.', [
        'provider'   => $provider,
        'error_code' => $oauthError,
    ]);
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('oauth_cancelled'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$state = (string) ($input['state'] ?? '');
$code  = trim((string) ($input['code'] ?? ''));
if (!dameos_oauth_verify_state($provider, $state) || $code === '') {
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('oauth_invalid_state'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$creds = auth_social_credentials($provider);
if ($creds['client_id'] === '' || $creds['client_secret'] === '' || $creds['redirect_uri'] === '') {
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('provider_not_configured'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$codeVerifier = $provider === 'x' ? dameos_oauth_get_pkce_verifier() : '';
$tokenData    = dameos_oauth_exchange_code($provider, $code, $creds, $codeVerifier);
if ($tokenData === null) {
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('oauth_token_failed'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

$profile = dameos_oauth_fetch_profile($provider, $tokenData);
if ($profile === null) {
    dameos_oauth_consume_state();
    auth_flash('error', auth_message('oauth_profile_failed'));
    header('Location: ' . $returnTo, true, 302);
    exit;
}

// Apple optionally sends user JSON only on the first authorization POST.
if ($provider === 'apple' && $profile['name'] === '' && !empty($input['user'])) {
    $appleUser = json_decode((string) $input['user'], true);
    if (is_array($appleUser['name'] ?? null)) {
        $first = trim((string) ($appleUser['name']['firstName'] ?? ''));
        $last  = trim((string) ($appleUser['name']['lastName'] ?? ''));
        $profile['name'] = trim($first . ' ' . $last);
    }
}

dameos_oauth_consume_state();
session_regenerate_id(true);

$_SESSION['social_oauth_result'] = [
    'provider'       => $profile['provider'],
    'provider_id'    => $profile['provider_id'],
    'email'          => $profile['email'],
    'email_verified' => $profile['email_verified'],
    'name'           => $profile['name'],
    'avatar'         => $profile['avatar'],
    'username'       => $profile['username'],
    'flow'           => $action,
    'verified_at'    => gmdate('Y-m-d\TH:i:s\Z'),
];

dameos_oauth_log('info', 'callback_succeeded', 'Social OAuth callback verified and normalized profile stored in session.', [
    'provider'       => $profile['provider'],
    'flow'           => $action,
    'email_verified' => $profile['email_verified'],
]);

auth_log('social-callback', 'info', 'callback_ok', 'Social OAuth callback verified.', ['provider' => $profile['provider'], 'flow' => $action]);
auth_flash('success', auth_message('oauth_ok'));
header('Location: ' . $returnTo, true, 302);
exit;
