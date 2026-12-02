document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.dp-product-grid-block').forEach((container) => {
        if (container.dataset.mainQuery === '1') return;

        const filterBtns = container.querySelectorAll('.dp-filter-btn[data-filter]');
        const cards = container.querySelectorAll('.dp-product-card');

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-filter');

                filterBtns.forEach((item) => {
                    const active = item === btn;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                cards.forEach((card) => {
                    const cat = card.getAttribute('data-category');
                    const visible = target === 'all' || cat === target;
                    card.style.display = visible ? 'flex' : 'none';
                });
            });
        });
    });
});
