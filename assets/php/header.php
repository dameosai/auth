<?php

declare(strict_types=1);

$auth_page_title       = isset($auth_page_title) ? (string) $auth_page_title : 'Dameosai';
$auth_page_description = isset($auth_page_description) ? (string) $auth_page_description : 'Dameosai Authentication';
$auth_robots           = isset($auth_robots) && $auth_robots !== '' ? (string) $auth_robots : 'noindex, nofollow';
$auth_favicon          = isset($auth_favicon) ? (string) $auth_favicon : '';
$auth_load_recaptcha   = !empty($auth_load_recaptcha);
$auth_body_class       = isset($auth_body_class) ? (string) $auth_body_class : 'bg-white font-sans min-h-screen flex flex-col';
$auth_extra_head       = isset($auth_extra_head) ? (string) $auth_extra_head : '';

$auth_req_path = trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/');
$auth_req_path = preg_replace('/\.php$/i', '', $auth_req_path) ?? $auth_req_path;
$auth_canonical_url = isset($auth_canonical_url) && $auth_canonical_url !== ''
    ? (string) $auth_canonical_url
    : (function_exists('auth_base_url') ? auth_base_url($auth_req_path) : '/' . $auth_req_path);
$auth_og_type      = isset($auth_og_type) && $auth_og_type !== '' ? (string) $auth_og_type : 'website';
$auth_twitter_card = isset($auth_twitter_card) && $auth_twitter_card !== '' ? (string) $auth_twitter_card : 'summary';
$auth_favicon_url = $auth_favicon !== ''
    ? (function_exists('site_base_url') ? site_base_url($auth_favicon) : '/' . ltrim($auth_favicon, '/'))
    : '';

$auth_css_file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'auth.css';
$auth_css_ver  = is_file($auth_css_file) ? (int) @filemtime($auth_css_file) : 0;

$auth_esc = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php echo $auth_esc($auth_page_description); ?>" />
    <meta name="robots" content="<?php echo $auth_esc($auth_robots); ?>" />
    <meta name="author" content="Dameosai" />
    <meta name="referrer" content="strict-origin-when-cross-origin" />
    <meta name="theme-color" content="#0066cc" />
    <link rel="canonical" href="<?php echo $auth_esc($auth_canonical_url); ?>" />
    <meta property="og:type" content="<?php echo $auth_esc($auth_og_type); ?>" />
    <meta property="og:site_name" content="Dameosai" />
    <meta property="og:title" content="<?php echo $auth_esc($auth_page_title); ?>" />
    <meta property="og:description" content="<?php echo $auth_esc($auth_page_description); ?>" />
    <meta property="og:url" content="<?php echo $auth_esc($auth_canonical_url); ?>" />
    <meta name="twitter:card" content="<?php echo $auth_esc($auth_twitter_card); ?>" />
    <meta name="twitter:title" content="<?php echo $auth_esc($auth_page_title); ?>" />
    <meta name="twitter:description" content="<?php echo $auth_esc($auth_page_description); ?>" />
    <title><?php echo $auth_esc($auth_page_title); ?></title>
    <?php if ($auth_favicon_url !== ''): ?>
        <link rel="icon" type="image/png" href="<?php echo $auth_esc($auth_favicon_url); ?>" />
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo $auth_esc(function_exists('auth_base_url') ? auth_base_url('assets/css/auth.css?v=' . $auth_css_ver) : 'assets/css/auth.css?v=' . $auth_css_ver); ?>" />
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <?php if ($auth_load_recaptcha): ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
    <?php echo $auth_extra_head; ?>
</head>

<body class="<?php echo $auth_esc($auth_body_class); ?>">