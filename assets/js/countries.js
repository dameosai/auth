/* ============================================================
 * Dameosai Auth - Country Dial-Code Flag Picker (198 Countries)
 * Closed: flag + dial code | Open: searchable flag + name + dial
 * ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-phone-picker]').forEach((picker) => {
        const trigger = picker.querySelector('[data-country-trigger]');
        const menu = picker.querySelector('[data-country-menu]');
        const search = picker.querySelector('[data-country-search]');
        const flagImg = picker.querySelector('[data-country-flag]');
        const dialText = picker.querySelector('[data-country-dial]');
        const isoInput = document.getElementById('signup-country-iso');
        const dialInput = document.getElementById('signup-country-code');
        const phoneInput = picker.querySelector('.auth-phone-input');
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
                const placeholder = opt.dataset.placeholder || '123 456 7890';
                if (flagImg && iso) flagImg.src = `https://flagcdn.com/w40/${iso.toLowerCase()}.png`;
                if (dialText) dialText.textContent = dial;
                if (isoInput) isoInput.value = iso;
                if (dialInput) dialInput.value = dial;
                if (phoneInput) phoneInput.placeholder = placeholder;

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
