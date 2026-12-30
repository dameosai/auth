/* ============================================================
 * Dameosai Auth - Interaction Script
 * Login validation, Multi-Step Signup, Forgot-Password OTP & 60s Timer
 * ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    // Password show/hide toggles
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-password-toggle');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.classList.toggle('is-visible', isHidden);
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    });

    const showBoxError = (box, msg) => {
        if (!box) return;
        if (!msg) {
            box.hidden = true;
            box.textContent = '';
            return;
        }
        box.textContent = msg;
        box.hidden = false;
    };

    // Login required-field validation
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        const errorBox = document.getElementById('login-error');
        loginForm.addEventListener('submit', (e) => {
            const identifier = document.getElementById('login-email')?.value.trim() || '';
            const password = document.getElementById('login-password')?.value || '';
            if (!identifier || !password) {
                e.preventDefault();
                showBoxError(errorBox, 'Please enter both your username/email and password.');
                return;
            }
            showBoxError(errorBox, '');
        });
    }

    // Shared 3-bar wizard helper
    const initStepWizard = (form, stepAttr, errorEl, validateFn) => {
        const steps = Array.from(form.querySelectorAll(`[${stepAttr}]`));
        const bars = Array.from(document.querySelectorAll('[data-progress-bars] .auth-progress-bar'));
        const progressWrap = document.querySelector('[data-progress-bars]');
        let current = 0;

        const showStep = (idx) => {
            current = Math.max(0, Math.min(steps.length - 1, idx));
            steps.forEach((step, i) => { step.hidden = i !== current; });
            bars.forEach((bar, i) => { bar.classList.toggle('is-active', i <= current); });
            if (progressWrap) progressWrap.setAttribute('aria-valuenow', String(current + 1));
            showBoxError(errorEl, '');
        };

        form.querySelectorAll('[data-step-next]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (validateFn(current)) showStep(current + 1);
            });
        });

        form.querySelectorAll('[data-step-prev]').forEach((btn) => {
            btn.addEventListener('click', () => showStep(current - 1));
        });

        form.addEventListener('submit', (e) => {
            if (!validateFn(current)) e.preventDefault();
        });

        showStep(0);
    };

    // Multi-step signup validation
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        const errorBox = document.getElementById('signup-error');
        initStepWizard(signupForm, 'data-signup-step', errorBox, (idx) => {
            if (idx === 0) {
                const first = document.getElementById('signup-first-name')?.value.trim() || '';
                const last = document.getElementById('signup-last-name')?.value.trim() || '';
                if (!first || !last) {
                    showBoxError(errorBox, 'Please enter both your first and last name.');
                    return false;
                }
            } else if (idx === 1) {
                const username = document.getElementById('signup-username')?.value.trim() || '';
                const phone = (document.getElementById('signup-phone')?.value || '').replace(/\D+/g, '');
                const email = document.getElementById('signup-email')?.value.trim() || '';
                if (!/^[A-Za-z0-9][A-Za-z0-9._-]{2,29}$/.test(username)) {
                    showBoxError(errorBox, 'Username must be 3-30 characters (letters, numbers, dots, underscores, or hyphens).');
                    return false;
                }
                if (phone.length < 6) {
                    showBoxError(errorBox, 'Please enter a valid phone number.');
                    return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showBoxError(errorBox, 'Please enter a valid email address.');
                    return false;
                }
            } else if (idx === 2) {
                const pass = document.getElementById('signup-password')?.value || '';
                const confirm = document.getElementById('signup-confirm')?.value || '';
                if (pass.length < 8) {
                    showBoxError(errorBox, 'Password must be at least 8 characters long.');
                    return false;
                }
                if (pass !== confirm) {
                    showBoxError(errorBox, 'Passwords do not match.');
                    return false;
                }
            }
            return true;
        });
    }

    // 6-box OTP input handler
    document.querySelectorAll('[data-otp-group]').forEach((group) => {
        const fields = Array.from(group.querySelectorAll('[data-otp-digit]'));
        const hidden = group.closest('form')?.querySelector('[data-otp-value]');
        if (!hidden || fields.length !== 6) return;

        const sync = () => { hidden.value = fields.map((f) => f.value).join(''); };
        const fill = (start, raw) => {
            raw.replace(/\D/g, '').slice(0, fields.length - start).split('').forEach((digit, offset) => {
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
            field.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !field.value && fields[index - 1]) {
                    fields[index - 1].value = '';
                    fields[index - 1].focus();
                    sync();
                } else if (e.key === 'ArrowLeft' && fields[index - 1]) {
                    fields[index - 1].focus();
                } else if (e.key === 'ArrowRight' && fields[index + 1]) {
                    fields[index + 1].focus();
                }
            });
            field.addEventListener('paste', (e) => {
                const pasted = (e.clipboardData || window.clipboardData)?.getData('text') || '';
                if (pasted) {
                    e.preventDefault();
                    fill(index, pasted);
                }
            });
        });

        group.closest('form')?.addEventListener('submit', sync);
    });

    // Custom UI dropdown for verification channel (Email / WhatsApp / disabled SMS)
    document.querySelectorAll('[data-channel-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-channel-trigger]');
        const menu = dropdown.querySelector('[data-channel-menu]');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const selectedLabel = dropdown.querySelector('[data-channel-selected-label]');
        const selectedIcon = dropdown.querySelector('[data-channel-selected-icon]');
        const options = Array.from(dropdown.querySelectorAll('[data-channel-option]'));
        if (!trigger || !menu || !hiddenInput) return;

        const setOpen = (open) => {
            menu.hidden = !open;
            trigger.setAttribute('aria-expanded', String(open));
        };

        trigger.addEventListener('click', () => {
            setOpen(menu.hidden);
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => {
                if (opt.disabled || opt.getAttribute('aria-disabled') === 'true') return;
                const value = opt.getAttribute('data-channel-option') || 'email';
                const label = opt.getAttribute('data-channel-label') || value;
                const icon = opt.querySelector('.auth-channel-icon');

                hiddenInput.value = value;
                if (selectedLabel) selectedLabel.textContent = label;
                if (selectedIcon && icon) {
                    selectedIcon.className = icon.className;
                    selectedIcon.innerHTML = icon.innerHTML;
                }

                options.forEach((item) => {
                    const active = item === opt;
                    item.classList.toggle('is-selected', active);
                    item.setAttribute('aria-selected', String(active));
                });

                setOpen(false);
                trigger.focus();
            });
        });

        dropdown.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !menu.hidden) {
                e.preventDefault();
                setOpen(false);
                trigger.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) setOpen(false);
        });
    });

    // 60-second send-code cooldown timer
    const sendCodeBtn = document.getElementById('forgot-send-code');
    if (sendCodeBtn) {
        let timerId = null;
        sendCodeBtn.addEventListener('click', () => {
            if (sendCodeBtn.disabled) return;
            const channel = document.getElementById('forgot-channel')?.value || 'email';
            if (channel === 'sms') return;

            let remaining = parseInt(sendCodeBtn.getAttribute('data-cooldown-seconds') || '60', 10);
            sendCodeBtn.disabled = true;
            sendCodeBtn.textContent = `Resend (${remaining}s)`;

            timerId = window.setInterval(() => {
                remaining -= 1;
                if (remaining <= 0) {
                    window.clearInterval(timerId);
                    timerId = null;
                    sendCodeBtn.disabled = false;
                    sendCodeBtn.textContent = 'Send Code';
                } else {
                    sendCodeBtn.textContent = `Resend (${remaining}s)`;
                }
            }, 1000);
        });
    }

    // Multi-step forgot-password validation
    const forgotForm = document.getElementById('forgot-form');
    if (forgotForm) {
        const errorBox = document.getElementById('forgot-error');
        initStepWizard(forgotForm, 'data-forgot-step', errorBox, (idx) => {
            if (idx === 0) {
                const id = document.getElementById('forgot-identifier')?.value.trim() || '';
                if (!id) {
                    showBoxError(errorBox, 'Please enter your username or email.');
                    return false;
                }
            } else if (idx === 1) {
                const otp = document.getElementById('forgot-otp-value')?.value.replace(/\D+/g, '') || '';
                if (otp.length !== 6) {
                    showBoxError(errorBox, 'Please enter the complete 6-digit verification code.');
                    return false;
                }
            } else if (idx === 2) {
                const pass = document.getElementById('forgot-password')?.value || '';
                const confirm = document.getElementById('forgot-confirm')?.value || '';
                if (pass.length < 8) {
                    showBoxError(errorBox, 'Password must be at least 8 characters long.');
                    return false;
                }
                if (pass !== confirm) {
                    showBoxError(errorBox, 'Passwords do not match.');
                    return false;
                }
            }
            return true;
        });
    }
});
