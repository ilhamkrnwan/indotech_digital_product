window.digitalprodukTypeTitle = (title, reducedMotion) => {
    const text = title.textContent.trim();
    if (!text || reducedMotion.matches) return;

    const original = document.createElement('span');
    const preview = document.createElement('span');
    const written = document.createElement('span');
    const remaining = document.createElement('span');
    original.className = 'proof-title-text';
    preview.className = 'proof-typing-preview';
    preview.setAttribute('aria-hidden', 'true');
    written.className = 'proof-typing-written';
    remaining.className = 'proof-typing-remaining';

    const characters = Array.from(text);
    original.append(...title.childNodes);
    remaining.textContent = text;
    preview.append(written, remaining);
    title.append(original, preview);
    title.classList.add('is-typing');

    let frame = 0;
    let visible = 0;
    const start = performance.now();
    const duration = Math.min(2100, Math.max(900, characters.length * 27));

    function finish() {
        cancelAnimationFrame(frame);
        reducedMotion.removeEventListener('change', onMotionChange);
        title.classList.remove('is-typing');
        title.replaceChildren(...original.childNodes);
    }

    function onMotionChange(event) {
        if (event.matches) finish();
    }

    function tick(now) {
        const count = Math.min(characters.length, Math.floor((now - start) / duration * characters.length));
        if (count === characters.length) {
            finish();
            return;
        }
        if (count !== visible) {
            visible = count;
            written.textContent = characters.slice(0, count).join('');
            remaining.textContent = characters.slice(count).join('');
        }
        frame = requestAnimationFrame(tick);
    }

    reducedMotion.addEventListener('change', onMotionChange);
    frame = requestAnimationFrame(tick);
};
