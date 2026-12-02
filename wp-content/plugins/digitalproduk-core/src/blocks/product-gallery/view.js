document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.dp-gallery-block').forEach((gallery) => {
        const mainImg = gallery.querySelector('.dp-gallery-main-img');
        const thumbs = gallery.querySelectorAll('.dp-gallery-thumb');

        if (!mainImg || !thumbs.length) return;

        thumbs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-preview');
                const title = btn.getAttribute('data-title');
                if (!src) return;

                thumbs.forEach((t) => t.classList.remove('is-active'));
                btn.classList.add('is-active');

                mainImg.style.opacity = '0.35';
                setTimeout(() => {
                    mainImg.src = src;
                    if (title) mainImg.alt = title;
                    mainImg.style.opacity = '1';
                }, 110);
            });
        });
    });
});
