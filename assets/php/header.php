<?php
declare(strict_types=1);

require_once __DIR__ . '/helper.php';

$auth_page_title       = isset($auth_page_title) ? (string) $auth_page_title : 'Sign In - Dameosai';
$auth_page_description = isset($auth_page_description) ? (string) $auth_page_description : 'Sign in to access your unified Dameosai workspace.';
$auth_robots           = isset($auth_robots) ? (string) $auth_robots : 'noindex, nofollow';
$auth_css_file         = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'auth.css';
$auth_css_ver          = is_file($auth_css_file) ? (int) @filemtime($auth_css_file) : 0;

$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php echo $esc($auth_page_description); ?>" />
    <meta name="robots" content="<?php echo $esc($auth_robots); ?>" />
    <meta name="author" content="Dameosai" />
    <meta name="theme-color" content="#0066FF" />
    <title><?php echo $esc($auth_page_title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/auth.css?v=<?php echo $auth_css_ver; ?>" />
    <?php if (function_exists('auth_render_captcha_script')) { echo auth_render_captcha_script(); } ?>
</head>
<body class="auth-body">
