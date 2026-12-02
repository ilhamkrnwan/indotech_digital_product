document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.dp-module-tabs').forEach((container) => {
        const tabs = Array.from(container.querySelectorAll('[role="tab"]'));
        const panels = Array.from(container.querySelectorAll('[role="tabpanel"]'));

        if (!tabs.length || !panels.length) return;

        const activateTab = (tab) => {
            const targetId = tab.getAttribute('aria-controls');

            tabs.forEach((item) => {
                const selected = item === tab;
                item.setAttribute('aria-selected', selected ? 'true' : 'false');
                item.tabIndex = selected ? 0 : -1;
                item.classList.toggle('is-active', selected);
            });

            panels.forEach((panel) => {
                const match = panel.id === targetId;
                panel.hidden = !match;
                panel.classList.toggle('is-active', match);
            });
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab));

            tab.addEventListener('keydown', (e) => {
                let nextIndex = null;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                }
                if (nextIndex !== null) {
                    e.preventDefault();
                    activateTab(tabs[nextIndex]);
                    tabs[nextIndex].focus();
                }
            });
        });
    });
});
