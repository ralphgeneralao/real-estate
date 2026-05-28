(function () {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const primaryNav = document.querySelector('[data-primary-nav]');
    const siteHeader = document.querySelector('[data-site-header]');

    if (navToggle && primaryNav) {
        navToggle.addEventListener('click', function () {
            const isOpen = primaryNav.classList.toggle('is-open');
            navToggle.classList.toggle('is-active', isOpen);
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (siteHeader) {
        const handleScroll = function () {
            if (window.scrollY > 20) {
                siteHeader.classList.add('is-scrolled');
            } else {
                siteHeader.classList.remove('is-scrolled');
            }
        };

        handleScroll();
        window.addEventListener('scroll', handleScroll, { passive: true });
    }

    const focusableSelectors = 'a, button, input, textarea, select';

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        if (primaryNav && primaryNav.classList.contains('is-open')) {
            primaryNav.classList.remove('is-open');
            navToggle.classList.remove('is-active');
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.focus();
        }
    });

    document.querySelectorAll(focusableSelectors).forEach(function (element) {
        element.addEventListener('focus', function () {
            element.classList.add('has-focus');
        });

        element.addEventListener('blur', function () {
            element.classList.remove('has-focus');
        });
    });
})();