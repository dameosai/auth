/* --------------------------------------------------
   Dameosai - Authentication Actions & Validations Script
   -------------------------------------------------- */

// Dynamic reCAPTCHA Renderer (Handles multi-step wizards & delayed display)
window.renderStepRecaptcha = function (containerId) {
    const el = document.getElementById(containerId);
    if (!el || el.dataset.rendered === "true") return;

    function tryRender() {
        if (!el || el.dataset.rendered === "true") return true;
        if (window.grecaptcha && typeof grecaptcha.render === 'function') {
            try {
                const sitekey = el.getAttribute('data-sitekey');
                if (sitekey && el.querySelectorAll('iframe').length === 0) {
                    grecaptcha.render(el, { 'sitekey': sitekey });
                    el.dataset.rendered = "true";
                    return true;
                }
            } catch (err) {}
        }
        return false;
    }

    if (!tryRender()) {
        let count = 0;
        const timer = setInterval(function () {
            count++;
            if (tryRender() || count > 30) {
                clearInterval(timer);
            }
        }, 150);
    }
};

// Apply saved theme immediately
function initAuthTheme() {
    const theme = localStorage.getItem("dameosai_theme") || "light";
    document.documentElement.setAttribute("data-theme", theme);
    document.documentElement.classList.toggle("dark", theme === "dark");
}

// Password Visibility Toggler
function initPasswordToggle() {
    document.querySelectorAll('.password-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const input = toggle.parentElement.querySelector('input');
            const icon = toggle.querySelector('iconify-icon');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('icon', 'mdi:eye-off-outline');
            } else {
                input.type = 'password';
                icon.setAttribute('icon', 'mdi:eye-outline');
            }
        });
    });
}

// Client-side email validation helper
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
}

// Smooth transition helper for signup steps
function transitionSteps(oldStepEl, newStepEl, callback) {
    if (oldStepEl === newStepEl) {
        if (callback) callback();
        return;
    }

    if (oldStepEl) {
        oldStepEl.style.transition = 'opacity 0.15s ease-out, transform 0.15s ease-out';
        oldStepEl.style.opacity = '0';
        oldStepEl.style.transform = 'translateY(-6px)';

        setTimeout(() => {
            oldStepEl.classList.add('hidden');
            showNewStep();
        }, 150);
    } else {
        showNewStep();
    }

    function showNewStep() {
        if (newStepEl) {
            newStepEl.classList.remove('hidden');
            newStepEl.style.transition = 'none';
            newStepEl.style.opacity = '0';
            newStepEl.style.transform = 'translateY(6px)';
            newStepEl.offsetHeight;
            newStepEl.style.transition = 'opacity 0.2s ease-in, transform 0.2s ease-in';
            newStepEl.style.opacity = '1';
            newStepEl.style.transform = 'translateY(0)';
        }
        if (callback) callback();
    }
}

// Multi-step Signup Form Wizard
function initMultiStepSignup() {
    const signupForm = document.getElementById('signup-form');
    if (!signupForm) return;

    const steps = Array.from(document.querySelectorAll('.signup-step'));
    if (steps.length === 0) return;

    let currentStep = 1;

    function goToStep(step) {
        if (step > currentStep && !validateStep(currentStep)) return;

        clearAlert();
        const oldStepEl = steps[currentStep - 1];
        const newStepEl = steps[step - 1];

        transitionSteps(oldStepEl, newStepEl, () => {
            currentStep = step;
            updateProgressIndicator(step);
            if (step === 3 && typeof window.renderStepRecaptcha === 'function') {
                window.renderStepRecaptcha('signup-recaptcha-box');
            }
        });
    }

    // Exposed for inline onclick handlers in signup.php
    window.goToStep = goToStep;

    function showAlert(msg) {
        let alertBox = document.getElementById("signup-step-alert");
        if (!alertBox) {
            alertBox = document.createElement("div");
            alertBox.id = "signup-step-alert";
            alertBox.className = "auth-notice auth-notice-error";
            alertBox.setAttribute('role', 'alert');
            alertBox.setAttribute('aria-live', 'assertive');
            const icon = document.createElement('span');
            icon.className = 'iconify auth-notice-icon';
            icon.dataset.icon = 'solar:danger-triangle-bold';
            icon.setAttribute('aria-hidden', 'true');
            const message = document.createElement('p');
            alertBox.append(icon, message);
            alertBox.dataset.messageTarget = 'true';
        }
        alertBox.querySelector('[data-message-target="true"]').textContent = msg;
        signupForm.parentNode.insertBefore(alertBox, signupForm);
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearAlert() {
        const alertBox = document.getElementById("signup-step-alert");
        if (alertBox) alertBox.remove();
    }

    function validateStep(step) {
        clearAlert();
        if (step === 1) {
            const firstName = document.getElementById("signup-firstname");
            const lastName = document.getElementById("signup-lastname");
            firstName.classList.remove('error');
            lastName.classList.remove('error');

            if (firstName.value.trim().length < 1 || firstName.value.trim().length > 80) {
                firstName.classList.add('error');
                showAlert("First name must be between 1 and 80 characters.");
                return false;
            }
            if (lastName.value.trim().length < 1 || lastName.value.trim().length > 80) {
                lastName.classList.add('error');
                showAlert("Last name must be between 1 and 80 characters.");
                return false;
            }
        } else if (step === 2) {
            const username = document.getElementById("signup-name");
            const email = document.getElementById("signup-email");
            const isCompany = document.getElementById("is_company");
            const companyName = document.getElementById("signup-company");

            username.classList.remove('error');
            email.classList.remove('error');
            companyName.classList.remove('error');

            const usernameRegExp = /^[A-Za-z0-9][A-Za-z0-9._-]{2,29}$/;
            if (!usernameRegExp.test(username.value.trim())) {
                username.classList.add('error');
                showAlert("Username must be 3-30 characters and use letters, numbers, dots, underscores, or hyphens.");
                return false;
            }

            if (!validateEmail(email.value.trim())) {
                email.classList.add('error');
                showAlert("Please enter a valid email address.");
                return false;
            }

            if (isCompany.checked && companyName.value.trim().length === 0) {
                companyName.classList.add('error');
                showAlert("Please enter your company name.");
                return false;
            }
        }
        return true;
    }

    function updateProgressIndicator(step) {
        for (let i = 1; i <= 3; i++) {
            const pill = document.getElementById(`indicator-step-${i}`);
            if (!pill) continue;
            pill.className = 'h-1.5 rounded-full transition-all ' + (i <= step ? 'w-8 bg-[#062a3e]' : 'w-4 bg-slate-200');
        }
    }

    const isCompanyCheckbox = document.getElementById("is_company");
    if (isCompanyCheckbox) {
        isCompanyCheckbox.addEventListener("change", (e) => {
            const container = document.getElementById("company-name-container");
            const input = document.getElementById("signup-company");
            if (e.target.checked) {
                container.classList.remove("hidden");
                input.focus();
            } else {
                container.classList.add("hidden");
                input.value = "";
            }
        });
    }

    signupForm.addEventListener('submit', (e) => {
        const pass = document.getElementById('signup-password');
        const confirm = document.getElementById('signup-confirm');
        pass.classList.remove('error');
        confirm.classList.remove('error');

        const passwordBytes = new TextEncoder().encode(pass.value).length;
        if (passwordBytes < 8 || passwordBytes > 72) {
            e.preventDefault();
            pass.classList.add('error');
            showAlert("Password must be between 8 and 72 bytes.");
            return;
        }

        if (pass.value !== confirm.value) {
            e.preventDefault();
            confirm.classList.add('error');
            showAlert("Passwords do not match.");
            return;
        }

        const recaptchaEl = signupForm.querySelector('#signup-recaptcha-box, .g-recaptcha');
        if (recaptchaEl && typeof grecaptcha !== 'undefined' && typeof grecaptcha.getResponse === 'function') {
            const resp = grecaptcha.getResponse();
            const host = window.location.hostname;
            const isLocal = host === 'localhost' || host === '127.0.0.1' || host.endsWith('.local') || host.endsWith('.test');
            if (!isLocal && !resp) {
                e.preventDefault();
                showAlert("Please complete the 'I'm not a robot' reCAPTCHA verification.");
            }
        }
    });

    signupForm.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]').forEach((input) => {
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && currentStep < 3) {
                e.preventDefault();
                goToStep(currentStep + 1);
            }
        });
    });

    goToStep(1);
}

// Login reCAPTCHA bootstrap
function initLoginRecaptcha() {
    if (document.getElementById('login-form') && typeof window.renderStepRecaptcha === 'function') {
        window.renderStepRecaptcha('login-recaptcha-box');
    }
}

// 6-box OTP input handler
function initAuthOtpInputs() {
    document.querySelectorAll('[data-otp-group]').forEach((group) => {
        const fields = Array.from(group.querySelectorAll('[data-otp-digit]'));
        const hidden = group.closest('form')?.querySelector('[data-otp-value]');
        if (!hidden || fields.length !== 6) return;

        const sync = () => { hidden.value = fields.map((f) => f.value).join(''); };
        const fill = (start, value) => {
            value.replace(/\D/g, '').slice(0, fields.length - start).split('').forEach((digit, offset) => {
                if (fields[start + offset]) fields[start + offset].value = digit;
            });
            sync();
            (fields.find((f) => !f.value) || fields[fields.length - 1]).focus();
        };

        fields.forEach((field, index) => {
            field.addEventListener('input', () => {
                const digits = field.value.replace(/\D/g, '');
                field.value = '';
                fill(index, digits);
            });
            field.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !field.value && fields[index - 1]) {
                    fields[index - 1].value = '';
                    fields[index - 1].focus();
                    sync();
                } else if (event.key === 'ArrowLeft' && fields[index - 1]) {
                    fields[index - 1].focus();
                } else if (event.key === 'ArrowRight' && fields[index + 1]) {
                    fields[index + 1].focus();
                }
            });
            field.addEventListener('paste', (event) => {
                const pasted = (event.clipboardData || window.clipboardData)?.getData('text') || '';
                if (pasted) {
                    event.preventDefault();
                    fill(index, pasted);
                }
            });
        });

        group.closest('form')?.addEventListener('submit', sync);
    });
}

// 60-second OTP resend cooldown timer
function initAuthOtpResendTimer() {
    const resendBtn = document.getElementById('resend-otp-btn');
    if (!resendBtn) return;

    let remaining = parseInt(resendBtn.getAttribute('data-cooldown') || '0', 10);
    if (remaining <= 0) return;

    const timer = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
            clearInterval(timer);
            resendBtn.disabled = false;
            resendBtn.textContent = 'Send OTP';
            resendBtn.className = 'px-4 py-2 rounded-full text-xs font-semibold border transition-colors border-[#0066cc] text-[#0066cc] bg-white hover:bg-[#eff6ff] cursor-pointer';
        } else {
            resendBtn.textContent = 'Send OTP (' + remaining + 's)';
        }
    }, 1000);
}

// AOS motion & loading skeleton fadeout
function initAuthMotion() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.AOS && !reduced) {
        window.AOS.init({ duration: 400, once: true, offset: 20, easing: 'ease-out-cubic' });
    }
    if (reduced) {
        document.querySelectorAll('[data-aos]').forEach((el) => el.removeAttribute('data-aos'));
    }

    const skeleton = document.querySelector('.site-loading-skeleton');
    if (skeleton) {
        requestAnimationFrame(() => {
            skeleton.classList.add('site-loading-skeleton-hidden');
            setTimeout(() => skeleton.remove(), 180);
        });
    }

    setTimeout(() => {
        if (!window.AOS) {
            document.querySelectorAll('[data-aos]').forEach((el) => el.removeAttribute('data-aos'));
        }
    }, 1200);
}

initAuthTheme();

document.addEventListener("DOMContentLoaded", () => {
    initPasswordToggle();
    initMultiStepSignup();
    initLoginRecaptcha();
    initAuthOtpInputs();
    initAuthOtpResendTimer();
    initAuthMotion();
});
