<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Auth - Shared Document Footer
 * Loads cache-busted core interaction JS, conditional country
 * picker JS (signup), and any optional page-level scripts.
 * ============================================================ */

/* ------------------------------------------------------------
 * 1. Ensure Central Helper Is Available
 * ------------------------------------------------------------ */
require_once __DIR__ . '/helper.php';

/* ------------------------------------------------------------
 * 2. Resolve Cache-Busted Script URLs & Feature Flags
 * ------------------------------------------------------------ */
$auth_js_url        = auth_asset_url('assets/js/auth.js');
$auth_load_countries = !empty($auth_load_countries);
$countries_js_url   = auth_asset_url('assets/js/countries.js');
$extra_scripts      = isset($auth_extra_scripts) && is_array($auth_extra_scripts) ? $auth_extra_scripts : [];
?>
    <!-- Core Auth Interactions (Validation, Wizards, OTP, Dropdowns, Toggles) -->
    <script src="<?php echo h($auth_js_url); ?>" defer></script>

    <?php if ($auth_load_countries): ?>
    <!-- Dynamic 198-Country Phone Picker (Loaded on Signup Only) -->
    <script src="<?php echo h($countries_js_url); ?>" defer></script>
    <?php endif; ?>

    <?php
    /* ------------------------------------------------------------
     * 3. Optional Page-Specific Deferred Scripts
     * ------------------------------------------------------------ */
    foreach ($extra_scripts as $scriptSrc) {
        $src = trim((string) $scriptSrc);
        if ($src === '') {
            continue;
        }
        echo '    <script src="' . h($src) . '" defer></script>' . "\n";
    }
    ?>
</body>
</html>
