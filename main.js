// Binds click handlers to theme toggle buttons
document.addEventListener('DOMContentLoaded', () => {
    const toggleButtons = document.querySelectorAll('.dvl-theme-toggle');
    const root = document.documentElement;

    const getCurrentTheme = () => {
        const attr = root.getAttribute('data-theme');
        if (attr) return attr;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    };

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const current = getCurrentTheme();
            const next = current === 'dark' ? 'light' : 'dark';

            root.setAttribute('data-theme', next);
            localStorage.setItem('dvl-theme', next);
        });
    });
});
