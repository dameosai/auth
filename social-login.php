<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai - Social Media OAuth 2.0 Login Entrypoint
 * Delegates core OAuth logic to components/helper/social-oauth.php
 * ============================================================ */
require_once __DIR__ . '/assets/php/helper.php';

$provider = strtolower(trim((string) ($_GET['provider'] ?? '')));
$action   = strtolower(trim((string) ($_GET['action'] ?? 'login')));

// Minor: Validate provider against the centralized whitelist.
if (!dameos_oauth_is_supported_provider($provider)) {
    log_auth_event('Social Sign-in Rejected', ['Provider' => $provider ?: 'missing', 'Reason' => 'Unsupported provider', 'Flow' => $action]);
    $_SESSION['toast_message'] = 'Invalid authentication provider specified.';
    $_SESSION['toast_type']    = 'error';
    header('Location: ' . auth_base_url($action === 'signup' ? 'signup' : 'login'));
    exit;
}

$sp = get_social_provider($provider);
if (!$sp || empty($sp['client_id']) || empty($sp['client_secret'])) {
    log_auth_event('Social Sign-in Unavailable', ['Provider' => $provider, 'Reason' => 'Provider credentials are not configured', 'Flow' => $action]);
    $_SESSION['toast_message'] = ucfirst($provider) . ' sign-in is currently unavailable. Please contact the administrator.';
    $_SESSION['toast_type']    = 'error';
    header('Location: ' . auth_base_url($action === 'signup' ? 'signup' : 'login'));
    exit;
}

if ($action === 'signup' && empty($sp['enabled_signup'])) {
    log_auth_event('Social Sign-up Blocked', ['Provider' => $provider, 'Reason' => 'Provider sign-up is disabled']);
    $_SESSION['toast_message'] = 'Sign-up with ' . ucfirst($provider) . ' is currently unavailable. Please use another sign-up method.';
    $_SESSION['toast_type']    = 'error';
    header('Location: ' . auth_base_url('signup'));
    exit;
}

if ($action === 'login' && empty($sp['enabled_login'])) {
    log_auth_event('Social Sign-in Blocked', ['Provider' => $provider, 'Reason' => 'Provider login is disabled']);
    $_SESSION['toast_message'] = 'Sign-in with ' . ucfirst($provider) . ' is currently unavailable. Please use another sign-in method.';
    $_SESSION['toast_type']    = 'error';
    header('Location: ' . auth_base_url('login'));
    exit;
}

$state        = dameos_oauth_issue_state($provider, $action);
$redirectUri  = dameos_oauth_redirect_uri($provider, $sp['redirect_url'] ?? null);
$authUrl      = dameos_oauth_build_auth_url($provider, (string) $sp['client_id'], $redirectUri, $state);

if ($authUrl !== '') {
    log_auth_event('Social Authorization Redirect Started', [
        'Provider' => $provider,
        'Flow'     => $action,
    ]);
    header('Location: ' . $authUrl);
    exit;
}

log_auth_event('Social Sign-in Failed', ['Provider' => $provider, 'Flow' => $action, 'Reason' => 'Authorization URL could not be constructed']);
$_SESSION['toast_message'] = 'Unable to construct OAuth authorization endpoint.';
$_SESSION['toast_type']    = 'error';
header('Location: ' . auth_base_url($action === 'signup' ? 'signup' : 'login'));
exit;
