<?php
declare(strict_types=1);

$auth_page_title       = isset($auth_page_title) ? (string) $auth_page_title : 'Dameosai';
$auth_page_description = isset($auth_page_description) ? (string) $auth_page_description : 'Dameosai Authentication';
$auth_robots           = isset($auth_robots) ? (string) $auth_robots : '';
$auth_favicon          = isset($auth_favicon) ? (string) $auth_favicon : '';
$auth_load_recaptcha   = !empty($auth_load_recaptcha);
$auth_body_class       = isset($auth_body_class) ? (string) $auth_body_class : 'bg-white font-sans min-h-screen flex flex-col';
$auth_show_skeleton    = !isset($auth_show_skeleton) || (bool) $auth_show_skeleton;
$auth_extra_head       = isset($auth_extra_head) ? (string) $auth_extra_head : '';

$auth_esc = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php echo $auth_esc($auth_page_description); ?>" />
    <?php if ($auth_robots !== ''): ?>
    <meta name="robots" content="<?php echo $auth_esc($auth_robots); ?>" />
    <?php endif; ?>
    <title><?php echo $auth_esc($auth_page_title); ?></title>
    <?php if ($auth_favicon !== ''): ?>
    <link rel="icon" type="image/png" href="../<?php echo $auth_esc(ltrim($auth_favicon, '/')); ?>" />
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: ['class', '[data-theme="dark"]'],
        theme: {
          extend: {
            colors: {
              brand: {
                primary: '#0066cc',
                brandsec: '#0071e3',
              }
            },
            fontFamily: {
              sans: ['Inter', 'sans-serif'],
              heading: ['SF Pro Display', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
            }
          }
        }
      };
    </script>
    <link rel="stylesheet" href="../assets/css/style.css" />
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <?php if ($auth_load_recaptcha): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
    <style>html,body{font-family:'Sreda','Roboto Slab','Inter',sans-serif;}</style>
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" as="style" onload="this.onload=null;this.rel='stylesheet'" />
    <noscript><link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" /></noscript>
    <script defer src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <noscript><style>.site-loading-skeleton{display:none!important}[data-aos]{opacity:1!important;transform:none!important}</style></noscript>
    <?php echo $auth_extra_head; ?>
</head>
<body class="<?php echo $auth_esc($auth_body_class); ?>">
    <?php if ($auth_show_skeleton): ?>
    <div class="site-loading-skeleton" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <?php endif; ?>
