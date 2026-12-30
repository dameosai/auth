/* ============================================================
 * Dameosai Auth - Interaction Script (Login + Multi-Step Signup)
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

    // Multi-step signup wizard with bar progress indicator
    const signupForm = document.getElementById('signup-form');
    if (signupForm) {
        const steps = Array.from(signupForm.querySelectorAll('[data-signup-step]'));
        const bars = Array.from(document.querySelectorAll('[data-progress-bars] .auth-progress-bar'));
        const progressWrap = document.querySelector('[data-progress-bars]');
        const errorBox = document.getElementById('signup-error');
        let current = 0;

        const setError = (msg) => {
            if (!errorBox) return;
            if (!msg) {
                errorBox.hidden = true;
                errorBox.textContent = '';
                return;
            }
            errorBox.textContent = msg;
            errorBox.hidden = false;
        };

        const showStep = (idx) => {
            current = Math.max(0, Math.min(steps.length - 1, idx));
            steps.forEach((step, i) => {
                step.hidden = i !== current;
            });
            bars.forEach((bar, i) => {
                bar.classList.toggle('is-active', i <= current);
            });
            if (progressWrap) {
                progressWrap.setAttribute('aria-valuenow', String(current + 1));
            }
            setError('');
        };

        const validateStep = (idx) => {
            if (idx === 0) {
                const first = document.getElementById('signup-first-name')?.value.trim() || '';
                const last = document.getElementById('signup-last-name')?.value.trim() || '';
                if (!first || !last) {
                    setError('Please enter both your first and last name.');
                    return false;
                }
            } else if (idx === 1) {
                const username = document.getElementById('signup-username')?.value.trim() || '';
                const phone = (document.getElementById('signup-phone')?.value || '').replace(/\D+/g, '');
                const email = document.getElementById('signup-email')?.value.trim() || '';
                if (!/^[A-Za-z0-9][A-Za-z0-9._-]{2,29}$/.test(username)) {
                    setError('Username must be 3-30 characters (letters, numbers, dots, underscores, or hyphens).');
                    return false;
                }
                if (phone.length < 6) {
                    setError('Please enter a valid phone number.');
                    return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    setError('Please enter a valid email address.');
                    return false;
                }
            } else if (idx === 2) {
                const pass = document.getElementById('signup-password')?.value || '';
                const confirm = document.getElementById('signup-confirm')?.value || '';
                if (pass.length < 8) {
                    setError('Password must be at least 8 characters long.');
                    return false;
                }
                if (pass !== confirm) {
                    setError('Passwords do not match.');
                    return false;
                }
            }
            return true;
        };

        signupForm.querySelectorAll('[data-step-next]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (validateStep(current)) showStep(current + 1);
            });
        });

        signupForm.querySelectorAll('[data-step-prev]').forEach((btn) => {
            btn.addEventListener('click', () => showStep(current - 1));
        });

        signupForm.addEventListener('submit', (e) => {
            if (!validateStep(current)) e.preventDefault();
        });

        showStep(0);
    }

    // Dynamic 198-country phone dial-code dropdown
    // Closed: flag + dial code | Open: searchable flag + country name + dial code
    document.querySelectorAll('[data-phone-picker]').forEach((picker) => {
        const trigger = picker.querySelector('[data-country-trigger]');
        const menu = picker.querySelector('[data-country-menu]');
        const search = picker.querySelector('[data-country-search]');
        const flagImg = picker.querySelector('[data-country-flag]');
        const dialText = picker.querySelector('[data-country-dial]');
        const isoInput = document.getElementById('signup-country-iso');
        const dialInput = document.getElementById('signup-country-code');
        const options = Array.from(picker.querySelectorAll('.auth-country-option'));

        if (!trigger || !menu) return;

        const closeMenu = () => {
            menu.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        };

        const openMenu = () => {
            menu.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            if (search) {
                search.value = '';
                options.forEach((opt) => { opt.hidden = false; });
                setTimeout(() => search.focus(), 10);
            }
        };

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            if (menu.hidden) openMenu();
            else closeMenu();
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => {
                const iso = (opt.dataset.iso || '').toUpperCase();
                const dial = opt.dataset.dial || '';
                if (flagImg && iso) flagImg.src = `https://flagcdn.com/w40/${iso.toLowerCase()}.png`;
                if (dialText) dialText.textContent = dial;
                if (isoInput) isoInput.value = iso;
                if (dialInput) dialInput.value = dial;

                options.forEach((o) => {
                    const selected = o === opt;
                    o.classList.toggle('is-selected', selected);
                    o.setAttribute('aria-selected', String(selected));
                });
                closeMenu();
            });
        });

        if (search) {
            search.addEventListener('input', () => {
                const q = search.value.trim().toLowerCase();
                options.forEach((opt) => {
                    const name = (opt.dataset.name || '').toLowerCase();
                    const dial = (opt.dataset.dial || '').toLowerCase();
                    const iso = (opt.dataset.iso || '').toLowerCase();
                    opt.hidden = q !== '' && !name.includes(q) && !dial.includes(q) && !iso.includes(q);
                });
            });
            search.addEventListener('click', (e) => e.stopPropagation());
        }

        document.addEventListener('click', (e) => {
            if (!picker.contains(e.target)) closeMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !menu.hidden) closeMenu();
        });
    });
});
