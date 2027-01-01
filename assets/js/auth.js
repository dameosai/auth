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
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Signing in...';
            }
        });
    }

    // Shared 3-bar wizard helper (supports sync & async step validation)
    const initStepWizard = (form, stepAttr, errorEl, validateFn, statusEl = null) => {
        const steps = Array.from(form.querySelectorAll(`[${stepAttr}]`));
        const bars = Array.from(document.querySelectorAll('[data-progress-bars] .auth-progress-bar'));
        const progressWrap = document.querySelector('[data-progress-bars]');
        let current = 0;

        const showStep = (idx, keepStatus = false) => {
            current = Math.max(0, Math.min(steps.length - 1, idx));
            steps.forEach((step, i) => { step.hidden = i !== current; });
            bars.forEach((bar, i) => { bar.classList.toggle('is-active', i <= current); });
            if (progressWrap) progressWrap.setAttribute('aria-valuenow', String(current + 1));
            showBoxError(errorEl, '');
            if (!keepStatus && statusEl) showBoxError(statusEl, '');
        };

        form.querySelectorAll('[data-step-next]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (btn.disabled) return;
                const prevText = btn.textContent;
                btn.disabled = true;
                try {
                    const ok = await validateFn(current, btn);
                    if (ok) showStep(current + 1, current === 1);
                } finally {
                    btn.disabled = false;
                    if (btn.textContent === 'Verifying...') btn.textContent = prevText;
                }
            });
        });

        form.querySelectorAll('[data-step-prev]').forEach((btn) => {
            btn.addEventListener('click', () => showStep(current - 1));
        });

        let submitting = false;
        form.addEventListener('submit', (e) => {
            if (submitting) return;
            if (current < steps.length - 1) {
                e.preventDefault();
                steps[current]?.querySelector('[data-step-next]')?.click();
                return;
            }
            const result = validateFn(current);
            if (result === false) {
                e.preventDefault();
                return;
            }
            if (result && typeof result.then === 'function') {
                e.preventDefault();
                result.then((ok) => {
                    if (ok) {
                        submitting = true;
                        form.submit();
                    }
                });
            }
        });

        showStep(0);
    };

    // Multi-step signup validation + live DB availability (username, phone, email) & password strength
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        const errorBox = document.getElementById('signup-error');
        const signupEndpoint = signupForm.getAttribute('action') || '/signup';

        const usernameInput = document.getElementById('signup-username');
        const phoneInput = document.getElementById('signup-phone');
        const countryCodeInput = document.getElementById('signup-country-code');
        const emailInput = document.getElementById('signup-email');
        const passInput = document.getElementById('signup-password');
        const confirmInput = document.getElementById('signup-confirm');
        const phoneGroup = signupForm.querySelector('[data-phone-picker]');

        const usernameHint = document.getElementById('signup-username-hint');
        const phoneHint = document.getElementById('signup-phone-hint');
        const emailHint = document.getElementById('signup-email-hint');
        const passHint = document.getElementById('signup-password-hint');
        const passMeter = document.getElementById('signup-password-meter');
        const passBar = passMeter?.querySelector('[data-pw-bar]');
        const confirmHint = document.getElementById('signup-confirm-hint');

        const fieldState = {
            username: { value: '', checked: false, available: false, message: '' },
            phone: { value: '', checked: false, available: false, message: '' },
            email: { value: '', checked: false, available: false, message: '' },
        };
        const timers = {};
        const reqSeq = { username: 0, phone: 0, email: 0 };

        const setFieldHint = (hintEl, targetEl, state, msg) => {
            if (targetEl) {
                targetEl.classList.toggle('is-valid', state === 'ok');
                targetEl.classList.toggle('is-invalid', state === 'error');
            }
            if (!hintEl) return;
            if (!msg) {
                hintEl.hidden = true;
                hintEl.textContent = '';
                hintEl.className = 'auth-field-hint';
                return;
            }
            const prefix = state === 'ok' ? '✓ ' : (state === 'error' ? '✕ ' : '');
            hintEl.textContent = prefix + msg;
            hintEl.className = `auth-field-hint is-${state}`;
            hintEl.hidden = false;
        };

        const checkAvailability = async (field, rawValue, hintEl, targetEl) => {
            const val = rawValue.trim();
            if (!val) {
                fieldState[field] = { value: '', checked: false, available: false, message: '' };
                setFieldHint(hintEl, targetEl, 'checking', '');
                return false;
            }

            // Local format gate before hitting DB
            if (field === 'username' && !/^[A-Za-z0-9][A-Za-z0-9._-]{2,29}$/.test(val)) {
                const msg = 'Username must be 3-30 characters (letters, numbers, dots, underscores, or hyphens).';
                fieldState[field] = { value: val, checked: true, available: false, message: msg };
                setFieldHint(hintEl, targetEl, 'error', msg);
                return false;
            }
            if (field === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                const msg = 'Please enter a valid email address.';
                fieldState[field] = { value: val, checked: true, available: false, message: msg };
                setFieldHint(hintEl, targetEl, 'error', msg);
                return false;
            }
            if (field === 'phone') {
                const digits = val.replace(/\D+/g, '');
                if (digits.length < 7) {
                    const msg = 'Please enter a valid phone number.';
                    fieldState[field] = { value: val, checked: true, available: false, message: msg };
                    setFieldHint(hintEl, targetEl, 'error', msg);
                    return false;
                }
            }

            const seq = ++reqSeq[field];
            setFieldHint(hintEl, targetEl, 'checking', 'Checking availability...');

            try {
                const fd = new FormData();
                fd.append('action', 'check_availability');
                fd.append('field', field);
                fd.append('value', val);

                const res = await fetch(signupEndpoint, {
                    method: 'POST',
                    body: fd,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                let data = null;
                try { data = await res.json(); } catch (_) { data = null; }

                // Ignore stale out-of-order responses
                if (seq !== reqSeq[field]) return fieldState[field].available;

                if (res.ok && data && data.ok) {
                    const avail = Boolean(data.available);
                    const msg = data.message || (avail ? 'Available.' : 'Already taken.');
                    fieldState[field] = { value: val, checked: true, available: avail, message: msg };
                    setFieldHint(hintEl, targetEl, avail ? 'ok' : 'error', msg);
                    return avail;
                }

                const failMsg = (data && data.message) ? data.message : 'Unable to check availability right now.';
                fieldState[field] = { value: val, checked: false, available: false, message: failMsg };
                setFieldHint(hintEl, targetEl, 'warn', failMsg);
                return false;
            } catch (_) {
                if (seq !== reqSeq[field]) return fieldState[field].available;
                fieldState[field] = { value: val, checked: false, available: false, message: 'Network error while checking availability.' };
                setFieldHint(hintEl, targetEl, 'warn', 'Could not verify availability. Check your connection.');
                return false;
            }
        };

        const scheduleCheck = (field, getValue, hintEl, targetEl) => {
            if (timers[field]) window.clearTimeout(timers[field]);
            fieldState[field].checked = false;
            const val = getValue().trim();
            if (!val) {
                setFieldHint(hintEl, targetEl, 'checking', '');
                return;
            }
            timers[field] = window.setTimeout(() => {
                checkAvailability(field, getValue(), hintEl, targetEl);
            }, 350);
        };

        const getFullPhone = () => {
            const dial = (countryCodeInput?.value || '').trim();
            const local = (phoneInput?.value || '').replace(/\D+/g, '');
            return local ? (dial + local) : '';
        };

        usernameInput?.addEventListener('input', () => {
            scheduleCheck('username', () => usernameInput.value, usernameHint, usernameInput);
        });
        emailInput?.addEventListener('input', () => {
            scheduleCheck('email', () => emailInput.value, emailHint, emailInput);
        });
        phoneInput?.addEventListener('input', () => {
            scheduleCheck('phone', getFullPhone, phoneHint, phoneGroup);
        });
        signupForm.querySelectorAll('[data-country-list] .auth-country-option').forEach((opt) => {
            opt.addEventListener('click', () => {
                window.setTimeout(() => {
                    if ((phoneInput?.value || '').replace(/\D+/g, '').length >= 6) {
                        scheduleCheck('phone', getFullPhone, phoneHint, phoneGroup);
                    }
                }, 20);
            });
        });

        const evaluatePassword = () => {
            const pw = passInput?.value || '';
            if (!pw) {
                if (passMeter) passMeter.hidden = true;
                setFieldHint(passHint, passInput, 'checking', '');
                return false;
            }
            let score = 0;
            if (pw.length >= 8) score += 1;
            if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score += 1;
            if (/\d/.test(pw)) score += 1;
            if (/[^A-Za-z0-9]/.test(pw) || pw.length >= 12) score += 1;

            const levels = [
                { cls: 'is-weak', pct: 25, state: 'error', text: 'Weak password — use at least 8 characters with letters & numbers.' },
                { cls: 'is-weak', pct: 30, state: pw.length < 8 ? 'error' : 'warn', text: pw.length < 8 ? 'Too short — at least 8 characters required.' : 'Weak password — add uppercase letters, numbers, or symbols.' },
                { cls: 'is-fair', pct: 55, state: pw.length < 8 ? 'error' : 'warn', text: pw.length < 8 ? 'Too short — at least 8 characters required.' : 'Fair password — add numbers or symbols to make it stronger.' },
                { cls: 'is-good', pct: 80, state: pw.length < 8 ? 'error' : 'ok', text: pw.length < 8 ? 'Too short — at least 8 characters required.' : 'Good password — meets security requirements.' },
                { cls: 'is-strong', pct: 100, state: pw.length < 8 ? 'error' : 'ok', text: pw.length < 8 ? 'Too short — at least 8 characters required.' : 'Strong password.' },
            ];
            const info = levels[score] || levels[0];
            if (passMeter && passBar) {
                passMeter.hidden = false;
                passBar.className = `auth-pw-meter-bar ${info.cls}`;
                passBar.style.width = `${info.pct}%`;
            }
            setFieldHint(passHint, passInput, info.state, info.text);
            return pw.length >= 8;
        };

        const evaluateConfirm = () => {
            const pw = passInput?.value || '';
            const cf = confirmInput?.value || '';
            if (!cf) {
                setFieldHint(confirmHint, confirmInput, 'checking', '');
                return false;
            }
            if (pw === cf && pw.length >= 8) {
                setFieldHint(confirmHint, confirmInput, 'ok', 'Passwords match.');
                return true;
            }
            setFieldHint(confirmHint, confirmInput, 'error', pw !== cf ? 'Passwords do not match.' : 'Password must be at least 8 characters.');
            return false;
        };

        passInput?.addEventListener('input', () => {
            evaluatePassword();
            if (confirmInput?.value) evaluateConfirm();
        });
        confirmInput?.addEventListener('input', evaluateConfirm);

        initStepWizard(signupForm, 'data-signup-step', errorBox, async (idx, nextBtn) => {
            if (idx === 0) {
                const first = document.getElementById('signup-first-name')?.value.trim() || '';
                const last = document.getElementById('signup-last-name')?.value.trim() || '';
                if (!first || !last) {
                    showBoxError(errorBox, 'Please enter both your first and last name.');
                    return false;
                }
                return true;
            }
            if (idx === 1) {
                const username = usernameInput?.value.trim() || '';
                const localPhone = (phoneInput?.value || '').replace(/\D+/g, '');
                const fullPhone = getFullPhone();
                const email = emailInput?.value.trim() || '';

                if (!/^[A-Za-z0-9][A-Za-z0-9._-]{2,29}$/.test(username)) {
                    showBoxError(errorBox, 'Username must be 3-30 characters (letters, numbers, dots, underscores, or hyphens).');
                    return false;
                }
                if (localPhone.length < 6) {
                    showBoxError(errorBox, 'Please enter a valid phone number.');
                    return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showBoxError(errorBox, 'Please enter a valid email address.');
                    return false;
                }

                if (nextBtn) nextBtn.textContent = 'Verifying...';
                const [userOk, phoneOk, emailOk] = await Promise.all([
                    (fieldState.username.checked && fieldState.username.value === username)
                        ? Promise.resolve(fieldState.username.available)
                        : checkAvailability('username', username, usernameHint, usernameInput),
                    (fieldState.phone.checked && fieldState.phone.value === fullPhone)
                        ? Promise.resolve(fieldState.phone.available)
                        : checkAvailability('phone', fullPhone, phoneHint, phoneGroup),
                    (fieldState.email.checked && fieldState.email.value === email)
                        ? Promise.resolve(fieldState.email.available)
                        : checkAvailability('email', email, emailHint, emailInput),
                ]);

                if (!userOk) {
                    showBoxError(errorBox, fieldState.username.message || 'This username is already taken.');
                    usernameInput?.focus();
                    return false;
                }
                if (!phoneOk) {
                    showBoxError(errorBox, fieldState.phone.message || 'This phone number is already registered.');
                    phoneInput?.focus();
                    return false;
                }
                if (!emailOk) {
                    showBoxError(errorBox, fieldState.email.message || 'This email is already registered.');
                    emailInput?.focus();
                    return false;
                }
                return true;
            }
            if (idx === 2) {
                const pass = passInput?.value || '';
                const confirm = confirmInput?.value || '';
                evaluatePassword();
                evaluateConfirm();
                if (pass.length < 8) {
                    showBoxError(errorBox, 'Password must be at least 8 characters long.');
                    return false;
                }
                if (pass !== confirm) {
                    showBoxError(errorBox, 'Passwords do not match.');
                    return false;
                }
                const submitBtn = signupForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Creating account...';
                }
                return true;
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

    // Real Email / WhatsApp OTP dispatch + 60-second cooldown timer
    const forgotForm = document.getElementById('forgot-form');
    const sendCodeBtn = document.getElementById('forgot-send-code');
    const forgotErrorBox = document.getElementById('forgot-error');
    const forgotStatusBox = document.getElementById('forgot-status');

    if (sendCodeBtn && forgotForm) {
        let timerId = null;
        const startCooldown = (seconds) => {
            if (timerId) window.clearInterval(timerId);
            let remaining = Math.max(1, parseInt(String(seconds || 60), 10));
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
        };

        sendCodeBtn.addEventListener('click', async () => {
            if (sendCodeBtn.disabled) return;
            const identifier = document.getElementById('forgot-identifier')?.value.trim() || '';
            const channel = document.getElementById('forgot-channel')?.value || 'email';
            if (channel === 'sms') return;
            if (!identifier) {
                showBoxError(forgotStatusBox, '');
                showBoxError(forgotErrorBox, 'Please enter your username or email first.');
                return;
            }

            showBoxError(forgotErrorBox, '');
            showBoxError(forgotStatusBox, '');
            sendCodeBtn.disabled = true;
            sendCodeBtn.textContent = 'Sending...';

            try {
                const fd = new FormData();
                fd.append('action', 'send_otp');
                fd.append('identifier', identifier);
                fd.append('channel', channel);

                const endpoint = forgotForm.getAttribute('action') || '/forgot-password';
                const res = await fetch(endpoint, {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                let data = null;
                try { data = await res.json(); } catch (_) { data = null; }

                if (res.ok && data && data.ok) {
                    showBoxError(forgotErrorBox, '');
                    showBoxError(forgotStatusBox, data.message || 'Verification code sent.');
                    startCooldown(data.cooldown || parseInt(sendCodeBtn.getAttribute('data-cooldown-seconds') || '60', 10));
                    document.getElementById('otp-digit-1')?.focus();
                    return;
                }

                const errMsg = (data && data.message) ? data.message : 'Unable to send verification code. Please try again.';
                showBoxError(forgotStatusBox, '');
                showBoxError(forgotErrorBox, errMsg);
                if (data && data.cooldown && Number(data.cooldown) > 0) {
                    startCooldown(Number(data.cooldown));
                } else {
                    sendCodeBtn.disabled = false;
                    sendCodeBtn.textContent = 'Send Code';
                }
            } catch (_) {
                showBoxError(forgotStatusBox, '');
                showBoxError(forgotErrorBox, 'Network error while sending code. Please check your connection and try again.');
                sendCodeBtn.disabled = false;
                sendCodeBtn.textContent = 'Send Code';
            }
        });
    }

    // Multi-step forgot-password validation (with server-side OTP verification on Step 2)
    if (forgotForm) {
        initStepWizard(forgotForm, 'data-forgot-step', forgotErrorBox, async (idx, nextBtn) => {
            if (idx === 0) {
                const id = document.getElementById('forgot-identifier')?.value.trim() || '';
                if (!id) {
                    showBoxError(forgotErrorBox, 'Please enter your username or email.');
                    return false;
                }
                return true;
            }
            if (idx === 1) {
                const id = document.getElementById('forgot-identifier')?.value.trim() || '';
                const otpDigits = Array.from(forgotForm.querySelectorAll('[data-otp-digit]')).map((f) => f.value).join('');
                const otpHidden = document.getElementById('forgot-otp-value');
                if (otpHidden) otpHidden.value = otpDigits;
                const otp = otpDigits.replace(/\D+/g, '');
                if (otp.length !== 6) {
                    showBoxError(forgotStatusBox, '');
                    showBoxError(forgotErrorBox, 'Please enter the complete 6-digit verification code.');
                    return false;
                }

                if (nextBtn) nextBtn.textContent = 'Verifying...';
                try {
                    const fd = new FormData();
                    fd.append('action', 'verify_otp');
                    fd.append('identifier', id);
                    fd.append('otp', otp);

                    const endpoint = forgotForm.getAttribute('action') || '/forgot-password';
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });
                    let data = null;
                    try { data = await res.json(); } catch (_) { data = null; }

                    if (res.ok && data && data.ok) {
                        showBoxError(forgotErrorBox, '');
                        showBoxError(forgotStatusBox, data.message || 'Verification code confirmed.');
                        return true;
                    }
                    showBoxError(forgotStatusBox, '');
                    showBoxError(forgotErrorBox, (data && data.message) ? data.message : 'The verification code is invalid or expired.');
                    return false;
                } catch (_) {
                    showBoxError(forgotStatusBox, '');
                    showBoxError(forgotErrorBox, 'Network error while verifying code. Please try again.');
                    return false;
                }
            }
            if (idx === 2) {
                const pass = document.getElementById('forgot-password')?.value || '';
                const confirm = document.getElementById('forgot-confirm')?.value || '';
                if (pass.length < 8) {
                    showBoxError(forgotStatusBox, '');
                    showBoxError(forgotErrorBox, 'Password must be at least 8 characters long.');
                    return false;
                }
                if (pass !== confirm) {
                    showBoxError(forgotStatusBox, '');
                    showBoxError(forgotErrorBox, 'Passwords do not match.');
                    return false;
                }
                return true;
            }
            return true;
        }, forgotStatusBox);
    }
});
