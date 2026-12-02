document.addEventListener('DOMContentLoaded', () => {
    const home = document.querySelector('.dp-storefront');
    if (!home) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const easing = 'cubic-bezier(0.22, 1, 0.36, 1)';
    const preview = home.querySelector('.dp-home-hero-visual');
    if (preview) setupPreviewDeck(preview);

    if (!reducedMotion.matches && 'IntersectionObserver' in window) {
        const storyTitle = home.querySelector('#dp-home-story-title');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(({ target, isIntersecting }) => {
                if (!isIntersecting) return;
                observer.unobserve(target);
                if (reducedMotion.matches) return;
                if (target === storyTitle) {
                    window.digitalprodukTypeTitle?.(target, reducedMotion);
                    return;
                }
                target.animate?.([
                    { opacity: 0.7, transform: 'translateY(10px)' },
                    { opacity: 1, transform: 'none' },
                ], { duration: 450, easing });
            });
        }, { threshold: 0.15 });

        home.querySelectorAll('.dp-home-category-list > li, .dp-home-catalog-title, #cara-kerja .is-style-dp-card, .dp-home-story-grid, .dp-home-cta-inner')
            .forEach((section) => observer.observe(section));

        if (storyTitle) observer.observe(storyTitle);
        const footerWordmark = document.querySelector('.dp-home-footer .footer-wordmark');
        if (footerWordmark) observer.observe(footerWordmark);
    }

    const catalog = home.querySelector('.dp-home-catalog');
    const grid = catalog?.querySelector('.dp-products-grid');
    if (!grid) return;

    const heading = catalog.querySelector('.dp-home-catalog-title');
    const status = catalog.querySelector('.dp-home-results');
    const filters = new Map(Array.from(catalog.querySelectorAll('.dp-filter-btn[data-filter]'), (button) => [button.dataset.filter, button]));
    const cards = Array.from(grid.querySelectorAll('.dp-product-card'));
    let visibleCards = new Set(cards);

    // The product grid handles button state before the click bubbles to the section.
    catalog.addEventListener('click', (event) => {
        if (!event.target.closest('.dp-filter-btn[data-filter]')) return;
        const nextVisible = cards.filter((card) => card.style.display !== 'none');

        if (!reducedMotion.matches) {
            nextVisible.filter((card) => !visibleCards.has(card)).forEach((card, index) => {
                card.animate?.([
                    { opacity: 0.45, translate: '0 8px' },
                    { opacity: 1, translate: 'none' },
                ], { duration: 260, delay: Math.min(index * 20, 80), easing, fill: 'backwards' });
            });
        }

        visibleCards = new Set(nextVisible);
        status.textContent = `${visibleCards.size} produk ditampilkan`;
    });

    home.querySelectorAll('[data-home-category]').forEach((link) => {
        const filter = filters.get(link.dataset.homeCategory);
        if (!filter) return;

        link.addEventListener('click', (event) => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            filter.click();
            heading.tabIndex = -1;
            heading.focus({ preventScroll: true });
            catalog.scrollIntoView({ behavior: reducedMotion.matches ? 'instant' : 'smooth' });
        });
    });

    function setupPreviewDeck(deck) {
        const covers = new Map(Array.from(deck.querySelectorAll('[data-preview-card]'), (cover) => [cover.dataset.previewCard, cover]));
        const defaultCover = deck.querySelector('[data-preview-position="front"]');
        if (!defaultCover) return;

        const deckEasing = 'cubic-bezier(0.35, 0.1, 0.3, 1)';
        let front = defaultCover;
        let requested = front;
        let isSwapping = false;
        let activeAnimations = [];

        function finishPhase(animations) {
            activeAnimations = animations;
            return Promise.allSettled(animations.map((animation) => animation.finished));
        }

        function exchangePositions(next) {
            front.dataset.previewPosition = next.dataset.previewPosition;
            next.dataset.previewPosition = 'front';
            front = next;
        }

        async function playSwaps() {
            isSwapping = true;
            while (requested !== front) {
                const outgoing = front;
                const incoming = requested;
                if (reducedMotion.matches || !outgoing.animate) {
                    exchangePositions(incoming);
                    continue;
                }

                const rest = { opacity: 1, translate: 'none', scale: 1 };
                const frontExit = { opacity: 0, translate: '-4% 0.75rem', scale: 0.97 };
                const rearExit = { opacity: 0, translate: '2% -0.45rem', scale: 0.99 };
                const leaving = [
                    outgoing.animate([rest, frontExit], { duration: 245, easing: deckEasing, fill: 'forwards' }),
                    incoming.animate([rest, rearExit], { duration: 220, easing: deckEasing, fill: 'forwards' }),
                ];
                await finishPhase(leaving);

                // Both cards are hidden when their depth and size change.
                exchangePositions(incoming);
                if (reducedMotion.matches) {
                    leaving.forEach((animation) => animation.cancel());
                    continue;
                }

                const entering = [
                    incoming.animate([rearExit, rest], { duration: 420, easing: deckEasing, fill: 'backwards' }),
                    outgoing.animate([frontExit, rest], { duration: 380, delay: 75, easing: deckEasing, fill: 'backwards' }),
                ];
                leaving.forEach((animation) => animation.cancel());
                await finishPhase(entering);
            }
            activeAnimations = [];
            isSwapping = false;
        }

        function show(cover) {
            requested = cover;
            if (!isSwapping && requested !== front) void playSwaps();
        }

        deck.querySelectorAll('[data-preview-target]').forEach((link) => {
            const cover = covers.get(link.dataset.previewTarget);
            if (!cover) return;

            link.addEventListener('pointerenter', (event) => {
                if (event.pointerType === 'mouse') show(cover);
            });
            link.addEventListener('focus', () => {
                if (link.matches(':focus-visible')) show(cover);
            });
        });

        deck.addEventListener('pointerleave', () => {
            const focused = deck.querySelector('[data-preview-target]:focus-visible');
            show(covers.get(focused?.dataset.previewTarget) ?? defaultCover);
        });
        deck.addEventListener('focusout', (event) => {
            if (deck.contains(event.relatedTarget)) return;
            const hovered = deck.querySelector('[data-preview-target]:hover');
            show(covers.get(hovered?.dataset.previewTarget) ?? defaultCover);
        });
        reducedMotion.addEventListener('change', (event) => {
            if (event.matches) activeAnimations.forEach((animation) => animation.cancel());
        });
    }
});
