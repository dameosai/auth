<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Shared Document Header
 * Dynamically renders favicon, SEO/main meta tags, robots,
 * Open Graph, Twitter/X cards, fonts, CSS, and CAPTCHA scripts.
 * ============================================================ */

/* ------------------------------------------------------------
 * 1. Load Central Helper (env, DB, countries, OAuth, CAPTCHA, meta)
 * ------------------------------------------------------------ */
require_once __DIR__ . '/helper.php';

/* ------------------------------------------------------------
 * 2. Resolve Dynamic Page Metadata (Page Override -> Legacy Vars -> Defaults)
 * ------------------------------------------------------------ */
$rawMeta = isset($auth_meta) && is_array($auth_meta) ? $auth_meta : [];

// Minor: Keep backwards compatibility with pages passing scalar meta variables.
if (!isset($rawMeta['title']) && isset($auth_page_title)) {
    $rawMeta['title'] = (string) $auth_page_title;
}
if (!isset($rawMeta['description']) && isset($auth_page_description)) {
    $rawMeta['description'] = (string) $auth_page_description;
}
if (!isset($rawMeta['robots']) && isset($auth_robots)) {
    $rawMeta['robots'] = (string) $auth_robots;
}
if (!isset($rawMeta['keywords']) && isset($auth_page_keywords)) {
    $rawMeta['keywords'] = $auth_page_keywords;
}

$resolvedMeta = auth_page_meta($rawMeta);

// Per-file structured request log (logs/auth-{page}.log)
$authPageLogName = strtolower(basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index'), '.php'));
if (function_exists('auth_log')) {
    auth_log($authPageLogName, 'info', 'page_view', 'Auth page rendered.', [
        'method' => (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'),
    ]);
}

/* ------------------------------------------------------------
 * 3. Resolve Cache-Busted Stylesheet URL
 * ------------------------------------------------------------ */
$auth_css_url = auth_asset_url('assets/css/auth.css');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <!-- Core Document Encoding & Viewport -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Dynamic Title, SEO, Robots, Favicon, Open Graph & Twitter/X Metadata -->
    <?php echo auth_render_meta_tags($resolvedMeta); ?>

    <!-- Typography (Preconnect + Sreda / Inter / Roboto Slab) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Standalone Auth Stylesheet (Cache-Busted) -->
    <link rel="stylesheet" href="<?php echo h($auth_css_url); ?>" />

    <!-- Dynamic CAPTCHA Provider Script (Loaded only when enabled in .env) -->
    <?php
    if (function_exists('auth_render_captcha_script')) {
        echo auth_render_captcha_script();
    }
    ?>
</head>
<body class="auth-body">
