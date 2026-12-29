<?php
declare(strict_types=1);

$auth_load_js = !isset($auth_load_js) || (bool) $auth_load_js;
$auth_js_file = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'auth.js';
$auth_js_ver  = is_file($auth_js_file) ? (int) @filemtime($auth_js_file) : 0;
?>
    <?php if ($auth_load_js): ?>
    <script src="assets/js/auth.js?v=<?php echo $auth_js_ver; ?>"></script>
    <?php endif; ?>
</body>
</html>
