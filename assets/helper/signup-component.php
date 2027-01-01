<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/php/helper.php';
require_once __DIR__ . '/social.php';

/* ============================================================
 * Reusable Multi-Step Signup Component (Dameosai Design System)
 * Progress bars only (no "Step 1 / 2 / 3" text labels)
 * ============================================================ */
if (!function_exists('auth_render_signup_component')) {
    /**
     * @param array<string, string> $opts
     */
    function auth_render_signup_component(array $opts = []): string
    {
        $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

        $action      = $opts['action'] ?? '/signup';
        $loginUrl    = $opts['login_url'] ?? '/login';
        $logoUrl     = $opts['logo_url'] ?? auth_logo_url();
        $title       = $opts['title'] ?? 'Create Account';
        $subtitle    = $opts['subtitle'] ?? 'Join Dameosai and access every workspace';
        $defaultIso  = strtoupper($opts['default_country'] ?? 'PK');
        $countries   = auth_get_countries();

        $defaultCountry = $countries[0];
        foreach ($countries as $c) {
            if ($c['iso'] === $defaultIso) {
                $defaultCountry = $c;
                break;
            }
        }

        ob_start();
        ?>
        <section class="auth-right-col" aria-label="Create account form">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <?php echo auth_render_logo(['logo_url' => $logoUrl]); ?>

                    <header class="auth-card-head">
                        <h1 class="auth-title"><?php echo $esc($title); ?></h1>
                        <p class="auth-subtitle"><?php echo $esc($subtitle); ?></p>
                    </header>

                    <!-- Visual progress bars (no step numbers/text) -->
                    <div class="auth-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" data-progress-bars>
                        <span class="auth-progress-bar is-active"></span>
                        <span class="auth-progress-bar"></span>
                        <span class="auth-progress-bar"></span>
                    </div>

                    <?php echo auth_render_flash_notice(); ?>
                    <?php echo auth_render_js_notice('signup-error'); ?>

                    <form id="signup-form" class="auth-form" method="POST" action="<?php echo $esc($action); ?>" novalidate>
                        <!-- First Panel: First & Last Name -->
                        <div class="auth-step" data-signup-step="0">
                            <div class="auth-field">
                                <label for="signup-first-name" class="auth-label">First Name</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M5 20a7 7 0 0 1 14 0"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="signup-first-name" name="first_name" class="auth-input" placeholder="Enter your first name" autocomplete="given-name" required />
                                </div>
                            </div>

                            <div class="auth-field">
                                <label for="signup-last-name" class="auth-label">Last Name</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M5 20a7 7 0 0 1 14 0"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="signup-last-name" name="last_name" class="auth-input" placeholder="Enter your last name" autocomplete="family-name" required />
                                </div>
                            </div>

                            <button type="button" class="auth-btn-primary" data-step-next>Continue</button>
                        </div>

                        <!-- Second Panel: Username, Phone (198 Countries), Email -->
                        <div class="auth-step" data-signup-step="1" hidden>
                            <div class="auth-field">
                                <label for="signup-username" class="auth-label">Username</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="4"/>
                                            <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/>
                                        </svg>
                                    </span>
                                    <input type="text" id="signup-username" name="username" class="auth-input" placeholder="Choose a username" autocomplete="username" required />
                                </div>
                                <p id="signup-username-hint" class="auth-field-hint" aria-live="polite" hidden></p>
                            </div>

                            <div class="auth-field">
                                <label for="signup-phone" class="auth-label">Phone Number</label>
                                <input type="hidden" name="country_iso" id="signup-country-iso" value="<?php echo $esc($defaultCountry['iso']); ?>" />
                                <input type="hidden" name="country_code" id="signup-country-code" value="<?php echo $esc($defaultCountry['dial']); ?>" />
                                <div class="auth-phone-group" data-phone-picker>
                                    <button
                                        type="button"
                                        class="auth-country-btn"
                                        aria-haspopup="listbox"
                                        aria-expanded="false"
                                        data-country-trigger
                                    >
                                        <img
                                            src="https://flagcdn.com/w40/<?php echo strtolower($esc($defaultCountry['iso'])); ?>.png"
                                            alt=""
                                            class="auth-flag-img"
                                            width="20"
                                            height="14"
                                            data-country-flag
                                        />
                                        <span class="auth-country-dial" data-country-dial><?php echo $esc($defaultCountry['dial']); ?></span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6"/>
                                        </svg>
                                    </button>

                                    <input
                                        type="tel"
                                        id="signup-phone"
                                        name="phone"
                                        class="auth-phone-input"
                                        inputmode="numeric"
                                        pattern="[0-9]*"
                                        maxlength="<?php echo (int) auth_country_phone_max_digits($defaultCountry['iso']); ?>"
                                        data-max-digits="<?php echo (int) auth_country_phone_max_digits($defaultCountry['iso']); ?>"
                                        placeholder="<?php echo $esc(auth_country_phone_placeholder($defaultCountry['iso'])); ?>"
                                        autocomplete="tel-national"
                                        required
                                    />

                                    <div class="auth-country-menu" data-country-menu hidden>
                                        <input
                                            type="text"
                                            class="auth-country-search"
                                            placeholder="Search country..."
                                            aria-label="Search country"
                                            data-country-search
                                        />
                                        <ul class="auth-country-list" role="listbox" data-country-list>
                                            <?php foreach ($countries as $country): ?>
                                                <li
                                                    role="option"
                                                    class="auth-country-option<?php echo $country['iso'] === $defaultCountry['iso'] ? ' is-selected' : ''; ?>"
                                                    aria-selected="<?php echo $country['iso'] === $defaultCountry['iso'] ? 'true' : 'false'; ?>"
                                                    data-iso="<?php echo $esc($country['iso']); ?>"
                                                    data-dial="<?php echo $esc($country['dial']); ?>"
                                                    data-name="<?php echo $esc($country['name']); ?>"
                                                    data-placeholder="<?php echo $esc(auth_country_phone_placeholder($country['iso'])); ?>"
                                                    data-max-digits="<?php echo (int) auth_country_phone_max_digits($country['iso']); ?>"
                                                >
                                                    <img
                                                        src="https://flagcdn.com/w40/<?php echo strtolower($esc($country['iso'])); ?>.png"
                                                        alt=""
                                                        class="auth-flag-img"
                                                        width="20"
                                                        height="14"
                                                        loading="lazy"
                                                    />
                                                    <span class="auth-country-name"><?php echo $esc($country['name']); ?></span>
                                                    <span class="auth-country-code-muted"><?php echo $esc($country['dial']); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                                <p id="signup-phone-hint" class="auth-field-hint" aria-live="polite" hidden></p>
                            </div>

                            <div class="auth-field">
                                <label for="signup-email" class="auth-label">Email</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="5" width="18" height="14" rx="3"/>
                                            <path d="m3 7 9 6 9-6"/>
                                        </svg>
                                    </span>
                                    <input type="email" id="signup-email" name="email" class="auth-input" placeholder="you@example.com" autocomplete="email" required />
                                </div>
                                <p id="signup-email-hint" class="auth-field-hint" aria-live="polite" hidden></p>
                            </div>

                            <div class="auth-step-actions">
                                <button type="button" class="auth-btn-secondary" data-step-prev>Back</button>
                                <button type="button" class="auth-btn-primary" data-step-next>Continue</button>
                            </div>
                        </div>

                        <!-- Third Panel: Password & Confirm Password -->
                        <div class="auth-step" data-signup-step="2" hidden>
                            <div class="auth-field">
                                <label for="signup-password" class="auth-label">Password</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                        </svg>
                                    </span>
                                    <input type="password" id="signup-password" name="password" class="auth-input auth-input-has-toggle" placeholder="At least 8 characters" autocomplete="new-password" required />
                                    <button type="button" class="auth-password-toggle" aria-label="Show password" aria-pressed="false" data-password-toggle="signup-password">
                                        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9"/><path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2"/><path d="m2 2 20 20"/></svg>
                                    </button>
                                </div>
                                <div id="signup-password-meter" class="auth-pw-meter" hidden>
                                    <span class="auth-pw-meter-bar" data-pw-bar></span>
                                </div>
                                <p id="signup-password-hint" class="auth-field-hint" aria-live="polite" hidden></p>
                            </div>

                            <div class="auth-field">
                                <label for="signup-confirm" class="auth-label">Confirm Password</label>
                                <div class="auth-input-wrap">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="11" width="16" height="10" rx="2.5"/>
                                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                        </svg>
                                    </span>
                                    <input type="password" id="signup-confirm" name="confirm_password" class="auth-input auth-input-has-toggle" placeholder="Repeat your password" autocomplete="new-password" required />
                                    <button type="button" class="auth-password-toggle" aria-label="Show password" aria-pressed="false" data-password-toggle="signup-confirm">
                                        <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9"/><path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2"/><path d="m2 2 20 20"/></svg>
                                    </button>
                                </div>
                                <p id="signup-confirm-hint" class="auth-field-hint" aria-live="polite" hidden></p>
                            </div>

                            <div class="auth-step-actions">
                                <button type="button" class="auth-btn-secondary" data-step-prev>Back</button>
                                <button type="submit" class="auth-btn-primary">Create Account</button>
                            </div>
                        </div>

                        <?php
                        $providers = (array) ($opts['social_providers'] ?? ['google']);
                        echo auth_render_social_buttons($providers, ['action' => 'signup']);
                        ?>

                        <p class="auth-switch-text">
                            Already have an account?
                            <a href="<?php echo $esc($loginUrl); ?>" class="auth-link-accent">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
