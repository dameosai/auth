<?php
declare(strict_types=1);

$auth_js_file        = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'auth.js';
$auth_js_ver         = is_file($auth_js_file) ? (int) @filemtime($auth_js_file) : 0;
$auth_load_countries = !empty($auth_load_countries);
$countries_js_file   = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'countries.js';
$countries_js_ver    = is_file($countries_js_file) ? (int) @filemtime($countries_js_file) : 0;
?>
    <script src="assets/js/auth.js?v=<?php echo $auth_js_ver; ?>" defer></script>
    <?php if ($auth_load_countries): ?>
    <script src="assets/js/countries.js?v=<?php echo $countries_js_ver; ?>" defer></script>
    <?php endif; ?>
</body>
</html>
