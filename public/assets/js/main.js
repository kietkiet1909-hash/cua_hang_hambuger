(() => {
    'use strict';
    const data = document.getElementById('translations');
    let messages = {};
    try {
        messages = data ? JSON.parse(data.textContent || '{}') : {};
    } catch (error) {
        console.error('Could not load translated UI messages.', error);
    }
    const locale = {vi: 'vi-VN', en: 'en-US', ja: 'ja-JP'}[document.documentElement.lang] || 'vi-VN';
    try {
        const currency = new Intl.NumberFormat(locale, {style: 'currency', currency: 'VND', maximumFractionDigits: 0});
        document.querySelectorAll('data[data-format-money]').forEach((element) => {
            const amount = Number(element.value);
            if (Number.isFinite(amount)) element.textContent = currency.format(amount);
        });
    } catch (error) {
        console.error('Could not format currency for this locale.', error);
    }
    document.querySelectorAll('time[data-format-date]').forEach((element) => {
        const date = new Date(element.dateTime);
        if (Number.isNaN(date.getTime())) return;
        try {
            element.textContent = new Intl.DateTimeFormat(locale, {dateStyle: 'medium', timeStyle: 'short'}).format(date);
        } catch (error) {
            console.error('Could not format the date for this locale.', error);
        }
    });

    const menuButton = document.querySelector('.menu-toggle');
    const nav = document.getElementById('primary-nav');
    if (menuButton && nav) {
        menuButton.addEventListener('click', () => {
            const expanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!expanded));
            menuButton.setAttribute('aria-label', messages[expanded ? 'a11y.open_menu' : 'a11y.close_menu'] || '');
            nav.classList.toggle('open', !expanded);
        });
        nav.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                nav.classList.remove('open');
                menuButton.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            button.textContent = messages[visible ? 'auth.show_password' : 'auth.hide_password'] || '';
            button.setAttribute('aria-label', button.textContent);
        });
    });

    document.querySelectorAll('.alert-close').forEach((button) => {
        button.addEventListener('click', () => button.closest('.alert')?.remove());
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || messages['js.confirm_delete'] || 'Continue?')) {
                event.preventDefault();
            }
        });
    });

    const languageForm = document.querySelector('.language-form');
    languageForm?.querySelector('select')?.addEventListener('change', () => languageForm.requestSubmit());

    document.querySelectorAll('form:not([data-confirm])').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (!button || !form.checkValidity()) return;
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.dataset.originalText = button.textContent;
            button.textContent = messages['js.loading'] || '…';
        });
    });
})();
