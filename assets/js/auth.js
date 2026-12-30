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
});
