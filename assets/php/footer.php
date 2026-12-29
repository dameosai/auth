<?php
declare(strict_types=1);

$auth_load_js = !isset($auth_load_js) || (bool) $auth_load_js;
$auth_js_file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'auth.js';
$auth_js_ver  = is_file($auth_js_file) ? (int) @filemtime($auth_js_file) : 0;
$auth_esc     = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
    <?php if ($auth_load_js): ?>
    <script src="<?php echo $auth_esc(function_exists('auth_base_url') ? auth_base_url('assets/js/auth.js?v=' . $auth_js_ver) : 'assets/js/auth.js?v=' . $auth_js_ver); ?>"></script>
    <?php endif; ?>
</body>
</html>
