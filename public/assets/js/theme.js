(() => {
    const toggle = document.querySelector('[data-theme-toggle]');
    if (!toggle) return;

    const applyTheme = (theme) => {
        document.documentElement.dataset.theme = theme;
        document.documentElement.dataset.bsTheme = theme;
        const isDark = theme === 'dark';
        toggle.innerHTML = `<i class="bi ${isDark ? 'bi-sun-fill' : 'bi-moon-stars-fill'}" aria-hidden="true"></i>`;
        toggle.setAttribute('aria-label', `Cambiar a tema ${isDark ? 'claro' : 'oscuro'}`);
    };

    applyTheme(document.documentElement.dataset.theme || 'dark');
    toggle.addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        try {
            localStorage.setItem('avisoweb-theme', nextTheme);
        } catch (error) {
            // El cambio de tema sigue aplicándose aunque el navegador no permita guardarlo.
        }
        applyTheme(nextTheme);
    });
})();
