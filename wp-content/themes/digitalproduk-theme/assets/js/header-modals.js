document.addEventListener('DOMContentLoaded', () => {
    const mobileQuery = window.matchMedia('(max-width: 1080px)');
    const searchDetails = document.querySelector('.dp-navbar-search');

    function closeNavDrawer() {
        const openContainer = document.querySelector('.wp-block-navigation__responsive-container.is-menu-open');
        const closeBtn = openContainer?.querySelector('.wp-block-navigation__responsive-container-close');
        if (closeBtn) closeBtn.click();
    }

    if (searchDetails) {
        const summary = searchDetails.querySelector(':scope > summary');
        const modal = searchDetails.querySelector('.dp-navbar-search-modal');
        const closeBtn = searchDetails.querySelector('.dp-navbar-search-close');
        const input = searchDetails.querySelector('#dp-navbar-search-input');
        const dialog = searchDetails.querySelector('.dp-navbar-search-dialog');
        const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';

        const syncSearchState = () => {
            const isOpen = searchDetails.open;
            summary?.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            document.documentElement.classList.toggle('dp-search-modal-open', isOpen && mobileQuery.matches);
            if (isOpen) {
                closeNavDrawer();
                window.requestAnimationFrame(() => input?.focus());
            }
        };

        const closeSearch = (restoreFocus = false) => {
            if (!searchDetails.open) return;
            searchDetails.open = false;
            document.documentElement.classList.remove('dp-search-modal-open');
            summary?.setAttribute('aria-expanded', 'false');
            if (restoreFocus) summary?.focus();
        };

        searchDetails.addEventListener('toggle', syncSearchState);
        closeBtn?.addEventListener('click', () => closeSearch(true));
        modal?.addEventListener('click', (event) => {
            if (event.target === modal) closeSearch(true);
        });

        modal?.addEventListener('click', (event) => {
            if (event.target.closest('.dp-navbar-search-hints a[href]')) {
                closeSearch(false);
            }
        });

        document.addEventListener('click', (event) => {
            if (searchDetails.open && !searchDetails.contains(event.target)) {
                closeSearch(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!searchDetails.open) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                closeSearch(true);
                return;
            }
            if (event.key === 'Tab' && dialog) {
                const focusables = [...dialog.querySelectorAll(focusableSelector)].filter(
                    (el) => el.offsetParent !== null || el === document.activeElement
                );
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (event.shiftKey && (document.activeElement === first || !dialog.contains(document.activeElement))) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        mobileQuery.addEventListener('change', () => {
            if (!mobileQuery.matches) {
                document.documentElement.classList.remove('dp-search-modal-open');
            } else if (searchDetails.open) {
                document.documentElement.classList.add('dp-search-modal-open');
            }
        });
    }

    document.querySelectorAll('.wp-block-navigation').forEach((nav) => {
        const dialog = nav.querySelector('.wp-block-navigation__responsive-dialog');
        const content = nav.querySelector('.wp-block-navigation__responsive-container-content');
        const container = nav.querySelector('.wp-block-navigation__responsive-container');
        const openBtn = nav.querySelector('.wp-block-navigation__responsive-container-open');
        const closeBtn = nav.querySelector('.wp-block-navigation__responsive-container-close');
        if (!dialog || !content || !container || !closeBtn) return;

        if (!dialog.querySelector('.dp-mobile-nav-head')) {
            const head = document.createElement('div');
            head.className = 'dp-mobile-nav-head';
            head.textContent = 'Menu';
            dialog.prepend(head);
        }

        const headerCheckout = nav.closest('.dp-storefront-header-row')?.querySelector('.dp-storefront-header-actions a[href*="checkout"]');
        if (headerCheckout && !content.querySelector('.dp-mobile-nav-cta')) {
            const ctaWrap = document.createElement('div');
            ctaWrap.className = 'dp-mobile-nav-cta-wrap';
            const ctaLink = document.createElement('a');
            ctaLink.className = 'dp-mobile-nav-cta';
            ctaLink.href = headerCheckout.href;
            ctaLink.textContent = 'Checkout Sekarang';
            ctaWrap.append(ctaLink);
            content.append(ctaWrap);
        }

        openBtn?.addEventListener('click', () => {
            if (searchDetails?.open) searchDetails.open = false;
        });

        container.addEventListener('click', (event) => {
            if (container.classList.contains('is-menu-open') && !dialog.contains(event.target)) {
                closeBtn.click();
            }
        });

        content.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');
            if (!link || !container.classList.contains('is-menu-open')) return;
            try {
                const url = new URL(link.href, window.location.href);
                if (url.origin === window.location.origin && url.pathname === window.location.pathname && url.hash) {
                    const targetId = decodeURIComponent(url.hash.slice(1));
                    const targetEl = targetId ? document.getElementById(targetId) : null;
                    if (targetEl) {
                        event.preventDefault();
                        closeBtn.click();
                        window.requestAnimationFrame(() => {
                            targetEl.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
                            window.history.replaceState(null, '', url.hash);
                        });
                    } else {
                        closeBtn.click();
                    }
                }
            } catch {
                if (link.getAttribute('href')?.startsWith('#')) {
                    closeBtn.click();
                }
            }
        });
    });
});
