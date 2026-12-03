function initNavigation() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const panel = document.querySelector('[data-mobile-menu-panel]');
    const iconOpen = document.querySelector('[data-mobile-menu-icon="open"]');
    const iconClose = document.querySelector('[data-mobile-menu-icon="close"]');

    if (!toggle || !panel) return;

    const setMenuState = (open) => {
        panel.classList.toggle('hidden', !open);
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    };

    toggle.addEventListener('click', () => {
        setMenuState(panel.classList.contains('hidden'));
    });

    panel.querySelectorAll('[data-mobile-menu-link]').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });
}

document.addEventListener('DOMContentLoaded', initNavigation);

export { initNavigation };
