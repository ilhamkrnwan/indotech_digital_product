(() => {
  const main = document.querySelector('.dp-hrd');
  if (!main) return;

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const find = (selector) => main.querySelector(selector);
  const all = (selector) => [...main.querySelectorAll(selector)];
  const activeAnimations = new Set();
  const activeCounters = new Set();
  const formatCount = new Intl.NumberFormat('id-ID');
  const ease = 'cubic-bezier(.16,1,.3,1)';
  let finishStatementTyping = null;

  function animate(element, frames, options) {
    if (!element || reduced.matches || typeof element.animate !== 'function') return;
    const motion = element.animate(frames, options);
    activeAnimations.add(motion);
    motion.finished.then(() => activeAnimations.delete(motion), () => activeAnimations.delete(motion));
    return motion;
  }

  function revealFolderCards(deck) {
    deck.querySelectorAll('.folder-card').forEach((card, index) => {
      const delay = index * 45;
      animate(card, [{opacity: 0.45, translate: '0 12px'}, {opacity: 1, translate: 'none'}],
        {duration: 360, delay, easing: ease, fill: 'backwards'});
      animate(card.querySelector('.folder-card-peek'), [{translate: '0 5px'}, {translate: 'none'}],
        {duration: 420, delay, easing: ease, fill: 'backwards'});
    });
  }

  function insertAfterText(line, phrase, decoration) {
    const text = [...line.childNodes].find((node) => node.nodeType === Node.TEXT_NODE && node.data.includes(phrase));
    if (!text) {
      line.append(' ', decoration);
      return;
    }
    const rest = text.splitText(text.data.indexOf(phrase) + phrase.length);
    rest.before(' ', decoration);
  }

  function setupHero() {
    const title = find('.dp-hrd-title');
    // Landing variants (/hrd, /hrd-2, /hrd-3) keep a plain headline.
    if (!title || title.matches('.hrd2-hero-question, .hrd-primary-title, .hrd2-hero-title, .hrd3-hero-title')) return;

    // Keep editable Gutenberg line breaks in the same layout as the prototype.
    const lines = [document.createElement('span')];
    [...title.childNodes].forEach((node) => {
      if (node.nodeName === 'BR') lines.push(document.createElement('span'));
      else lines[lines.length - 1].append(node);
    });
    lines.forEach((line) => { line.className = 'hero-line'; });
    title.replaceChildren(...lines);

    const signal = document.createElement('span');
    signal.className = 'hero-signal';
    signal.setAttribute('aria-hidden', 'true');
    const dots = Array.from({length: 3}, () => document.createElement('i'));
    signal.append(...dots);

    const avatars = document.createElement('span');
    avatars.className = 'editorial-avatars hero-avatars';
    avatars.setAttribute('aria-hidden', 'true');
    avatars.append(...all('.hero-copy > .hero-avatars img').map((img) => img.cloneNode(true)));
    if (avatars.childElementCount) {
      avatars.style.setProperty('--avatar-count', avatars.childElementCount);
      insertAfterText(lines[1] || lines[0], 'kerja HRD', avatars);
    }

    insertAfterText(lines[0], 'Satu paket', signal);
    animate(signal, [{opacity: 0, scale: .55}, {opacity: 1, scale: 1.08, offset: .72}, {opacity: 1, scale: 1}], {duration: 400, easing: ease});
    dots.forEach((dot, index) => {
      const resting = [1, .55, .25][index];
      animate(dot, [
        {opacity: 0, transform: 'translateY(0) scale(.35)'},
        {opacity: .42, transform: 'translateY(0)', offset: .18},
        {opacity: 1, transform: 'translateY(-42%)', offset: .34},
        {opacity: .42, transform: 'translateY(0)', offset: .55},
        {opacity: 1, transform: 'translateY(-42%)', offset: .72},
        {opacity: resting, transform: 'translateY(0)'},
      ], {duration: 1350, delay: 115 + index * 125, easing: 'ease-in-out', fill: 'backwards'});
    });
  }

  function setupHeroSlider() {
    const slider = find('.hero-slider');
    const stage = slider?.querySelector('.hero-slider-stage');
    const prev = slider?.querySelector('.hero-slider-btn--prev');
    const next = slider?.querySelector('.hero-slider-btn--next');
    const rotation = slider?.querySelector('.hero-slider-btn--rotation');
    const status = slider?.querySelector('.hero-slider-status');
    const badges = slider?.querySelector('.hero-labels');
    if (!stage || !prev || !next) return;

    const slides = [...stage.querySelectorAll('.hero-slide')];
    const total = slides.length;
    if (total < 2) return;

    let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
    let drag = null;
    let slideAnimations = [];
    let badgeAnimations = [];
    let rotationTimer;
    let rotationRequested = true;
    let stageVisible = !('IntersectionObserver' in window);
    let mouseOverStage = false;

    const wrap = (index) => (index + total) % total;
    const slideFrame = (x, opacity) => ({transform: `translateX(${x})`, opacity});
    const resting = slideFrame('0px', 1);
    const incomingOffset = 58;

    function renderArc() {
      const midpoint = Math.floor(total / 2);
      slides.forEach((slide, index) => {
        const slot = wrap(index - current + midpoint) - midpoint;
        // Reuse the card at the far edge without moving it across the center.
        slide.classList.toggle('is-recycled', Math.abs(Number(slide.dataset.arcSlot) - slot) > 1);
        slide.dataset.arcSlot = slot;
        slide.querySelector('.hero-kit-trigger')?.setAttribute('aria-current', slot === 0 ? 'true' : 'false');
      });
    }

    function scheduleRotation() {
      if (!rotation) return;
      window.clearTimeout(rotationTimer);
      if (!rotationRequested || reduced.matches || !stageVisible || document.hidden || mouseOverStage || drag) return;
      rotationTimer = window.setTimeout(() => goTo(current + 1, 1, null, true), 5000);
    }

    function updateRotation() {
      if (!rotation) return;
      rotation.hidden = reduced.matches;
      rotation.classList.toggle('is-paused', !rotationRequested);
      rotation.setAttribute('aria-label', rotationRequested ? rotation.dataset.labelPause : rotation.dataset.labelPlay);
      scheduleRotation();
    }

    function hideBadges() {
      if (rotation || !badges || reduced.matches) return;

      badges.classList.add('is-hidden');
      badgeAnimations.forEach((motion) => motion?.cancel());
      badgeAnimations = [];
    }

    function revealBadges() {
      if (!badges?.classList.contains('is-hidden')) return;

      badges.classList.remove('is-hidden');
      badgeAnimations = popLabels([...badges.children], 0, {duration: 310, stagger: 60});
    }

    function revealBadgesAfterSlide() {
      const motions = slideAnimations;
      Promise.allSettled(motions.filter(Boolean).map((motion) => motion.finished)).then(() => {
        if (motions === slideAnimations) revealBadges();
      });
    }

    function stopSlideAnimations() {
      slideAnimations.forEach((motion) => motion?.cancel());
      slideAnimations = [];
    }

    function takeDrag() {
      if (!drag) return null;

      const finished = drag;
      drag = null;
      stage.classList.remove('is-dragging');
      for (const slide of [slides[current], finished.preview]) {
        slide?.style.removeProperty('transform');
        slide?.style.removeProperty('opacity');
      }
      if (stage.hasPointerCapture(finished.pointerId)) stage.releasePointerCapture(finished.pointerId);
      scheduleRotation();
      return finished;
    }

    function goTo(index, direction, gesture = null, automatic = false) {
      const target = wrap(index);
      if (target === current) {
        cancelDrag();
        return;
      }

      takeDrag();
      stopSlideAnimations();
      hideBadges();
      const outgoing = slides[current];
      const incoming = slides[target];
      const adjacent = target === wrap(current + direction);

      outgoing.classList.remove('is-active');
      if (outgoing.hasAttribute('aria-hidden')) outgoing.setAttribute('aria-hidden', 'true');
      incoming.classList.add('is-active');
      if (incoming.hasAttribute('aria-hidden')) incoming.setAttribute('aria-hidden', 'false');
      current = target;

      if (status && !automatic) {
        const description = incoming.querySelector('.hero-kit-title')?.textContent.trim() || incoming.querySelector('img')?.alt || '';
        status.textContent = rotation ? `${target + 1}/${total}. ${description}` : description;
      }

      if (rotation) {
        stage.classList.toggle('is-jumping', !adjacent);
        renderArc();
        scheduleRotation();
        return;
      }

      slideAnimations = [
        animate(outgoing, [gesture?.outgoing || resting, slideFrame(`${direction * -100}%`, 0)],
          {duration: 250, easing: ease}),
        animate(incoming, [gesture?.incoming || slideFrame(`${direction * incomingOffset}%`, 0), resting],
          {duration: 340, easing: ease}),
      ];
      revealBadgesAfterSlide();
    }

    function cancelDrag() {
      const gesture = takeDrag();
      if (!gesture?.outgoing) return;

      slideAnimations = [
        animate(slides[current], [gesture.outgoing, resting], {duration: 180, easing: ease}),
        animate(gesture.preview, [gesture.incoming, slideFrame(`${gesture.direction * incomingOffset}%`, 0)],
          {duration: 160, easing: ease}),
      ];
      revealBadgesAfterSlide();
    }

    function step(direction) {
      goTo(current + direction, direction);
    }

    stage.tabIndex = 0;
    prev.hidden = false;
    next.hidden = false;
    prev.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));

    if (rotation) {
      renderArc();
      updateRotation();
      slides.forEach((slide, index) => {
        const trigger = slide.querySelector('.hero-kit-trigger');
        if (!trigger) return;
        trigger.hidden = false;
        slide.addEventListener('click', () => {
          rotationRequested = false;
          updateRotation();
          goTo(index, Math.sign(Number(slide.dataset.arcSlot)));
        });
      });
      rotation.addEventListener('click', () => {
        rotationRequested = !rotationRequested;
        updateRotation();
      });
      slider.addEventListener('focusin', (event) => {
        // Pause on keyboard entry until the visitor explicitly starts rotation again.
        if (!event.target.matches(':focus-visible')) return;
        if (slider.contains(event.relatedTarget) && !event.target.matches('.hero-kit-trigger')) return;
        rotationRequested = false;
        updateRotation();
      });
      stage.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'mouse') return;
        mouseOverStage = true;
        scheduleRotation();
      });
      stage.addEventListener('pointerleave', () => {
        mouseOverStage = false;
        scheduleRotation();
      });
      document.addEventListener('visibilitychange', scheduleRotation);
      if ('IntersectionObserver' in window) {
        const visibility = new IntersectionObserver(([entry]) => {
          stageVisible = entry.intersectionRatio >= 0.45;
          scheduleRotation();
        }, {threshold: 0.45});
        visibility.observe(stage);
      }
    }

    slider.addEventListener('keydown', (event) => {
      if (![stage, prev, next].includes(event.target)) return;

      switch (event.key) {
        case 'ArrowLeft':
          step(-1);
          break;
        case 'ArrowRight':
          step(1);
          break;
        case 'Home':
          goTo(0, -1);
          break;
        case 'End':
          goTo(total - 1, 1);
          break;
        default:
          return;
      }
      event.preventDefault();
    });

    stage.addEventListener('pointerdown', (event) => {
      if (!event.isPrimary || event.button !== 0 || drag) return;

      drag = {
        pointerId: event.pointerId,
        startX: event.clientX,
        startY: event.clientY,
        width: stage.clientWidth,
      };
      if (!event.target.closest('.hero-slide--content')) stage.setPointerCapture(event.pointerId);
      scheduleRotation();
    });

    stage.addEventListener('pointermove', (event) => {
      if (event.pointerId !== drag?.pointerId) return;

      const dx = event.clientX - drag.startX;
      const dy = event.clientY - drag.startY;
      if (!drag.locked) {
        if (Math.abs(dy) > 8 && Math.abs(dy) > Math.abs(dx)) {
          takeDrag();
          return;
        }
        if (Math.abs(dx) < 8) return;
        drag.locked = true;
        if (!stage.hasPointerCapture(event.pointerId)) stage.setPointerCapture(event.pointerId);
        stopSlideAnimations();
        hideBadges();
        stage.classList.add('is-dragging');
      }

      if (rotation || reduced.matches) return;

      const direction = dx < 0 ? 1 : -1;
      const preview = slides[wrap(current + direction)];
      if (drag.preview && drag.preview !== preview) {
        drag.preview.style.removeProperty('transform');
        drag.preview.style.removeProperty('opacity');
      }

      const progress = Math.min(Math.abs(dx) / drag.width, 1);
      drag.direction = direction;
      drag.preview = preview;
      drag.outgoing = slideFrame(`${-direction * progress * drag.width}px`, 1 - progress);
      drag.incoming = slideFrame(`${direction * (1 - progress) * incomingOffset}%`, progress);
      Object.assign(slides[current].style, drag.outgoing);
      Object.assign(preview.style, drag.incoming);
    });

    stage.addEventListener('pointerup', (event) => {
      if (event.pointerId !== drag?.pointerId) return;

      const dx = event.clientX - drag.startX;
      if (!drag.locked || Math.abs(dx) < Math.min(72, drag.width * 0.18)) {
        cancelDrag();
        return;
      }

      const direction = dx < 0 ? 1 : -1;
      const gesture = takeDrag();
      goTo(current + direction, direction, gesture.direction === direction ? gesture : null);
    });

    function handlePointerCancel(event) {
      if (event.pointerId === drag?.pointerId) cancelDrag();
    }

    stage.addEventListener('pointercancel', handlePointerCancel);
    stage.addEventListener('lostpointercapture', (event) => {
      if (event.target === stage) handlePointerCancel(event);
    });
    window.addEventListener('blur', cancelDrag);
    reduced.addEventListener('change', () => {
      updateRotation();
      if (!reduced.matches) return;
      takeDrag();
      revealBadges();
    });
  }

  function setupHoverLabels() {
    const alternateLabels = new Map([
      ['Prompt AI', 'Job desc'],
      ['3.000+ SOP & KPI', '18 divisi'],
      ['E-book 2027', 'Panduan HR'],
      ['Bank Prompt AI', 'Job desc'],
      ['Google Drive', 'Akses file'],
      ['Sekali bayar', 'Akses file'],
      ['Dokumen siap edit', 'Word & Excel'],
      ['Gratis', 'Rp 0'],
    ]);
    const labels = document.querySelectorAll([
      '.dp-hrd .index-statement .index-inline-badge',
      '.dp-hrd .hero-labels li',
      '.dp-hrd-footer .footer-labels li',
      '.dp-hrd .offer-card-header > span',
      '.dp-hrd .proof-savings-note > p',
      '.dp-hrd .offer-bonus-free',
    ].join(', '));

    labels.forEach((target) => {
      const alternateLabel = alternateLabels.get(target.textContent.trim());
      if (!alternateLabel) return;

      const swap = document.createElement('span');
      swap.className = 'editorial-swap';
      const label = document.createElement('span');
      label.append(...target.childNodes);

      const alternate = document.createElement('span');
      alternate.setAttribute('aria-hidden', 'true');
      alternate.textContent = alternateLabel;
      swap.append(label, alternate);
      target.append(swap);
      target.classList.add('editorial-has-swap');
    });
  }

  function countUp(target) {
    const walker = document.createTreeWalker(target, NodeFilter.SHOW_TEXT);
    const quantity = /\b\d{1,3}(?:\.\d{3})+\+/;
    let source = walker.nextNode();
    while (source && !quantity.test(source.data)) source = walker.nextNode();
    if (!source) return;

    const match = source.data.match(quantity);
    const total = Number(match[0].replace(/[.+]/g, ''));
    if (!Number.isSafeInteger(total)) return;

    const counter = document.createElement('span');
    counter.className = 'editorial-counter';
    const final = document.createElement('span');
    final.textContent = match[0];
    const live = document.createElement('span');
    live.setAttribute('aria-hidden', 'true');
    live.textContent = '0+';
    counter.append(final, live);
    const numberText = source.splitText(match.index);
    numberText.splitText(match[0].length);
    numberText.replaceWith(counter);

    let frame;
    const finish = () => {
      cancelAnimationFrame(frame);
      counter.replaceWith(final.textContent);
      activeCounters.delete(finish);
    };
    activeCounters.add(finish);

    const start = performance.now();
    const duration = 860;
    let previous = 0;
    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      if (progress === 1) {
        finish();
        return;
      }
      const value = Math.floor(total * (1 - (1 - progress) ** 3));
      if (value !== previous) {
        live.textContent = formatCount.format(value) + '+';
        previous = value;
      }
      frame = requestAnimationFrame(tick);
    }
    frame = requestAnimationFrame(tick);
  }

  function setupProofPhotos() {
    const recruitment = {
      title: 'Rekrutmen & administrasi HR',
      tone: 'lime',
      icon: 'M9 5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3M9 3h6v4H9zM8 12l1.5 1.5L12 11m2 2h3M8 17l1.5 1.5L12 16m2 2h3',
    };
    const operations = {
      title: 'SOP & operasional',
      tone: 'cyan',
      icon: 'M3 7l9-4 9 4-9 4-9-4zm0 5 9 4 9-4M3 17l9 4 9-4',
    };
    const panels = new Map([
      ['grid-hrd-generalist-lineart.webp', recruitment],
      ['hrd-team-720.webp', recruitment],
      ['grid-hrd-manager-lineart.webp', operations],
      ['hrd-operations-720.webp', operations],
    ]);
    const svgNamespace = 'http://www.w3.org/2000/svg';

    all('.proof-photo').forEach((card) => {
      const image = card.querySelector('img[src]');
      const file = image?.getAttribute('src').split(/[?#]/)[0].split('/').pop();
      const panel = panels.get(file);
      if (!panel) return;

      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'proof-photo-toggle';
      button.dataset.tone = panel.tone;
      button.setAttribute('aria-label', panel.title);
      button.setAttribute('aria-pressed', 'false');

      const face = document.createElement('span');
      face.className = 'proof-photo-face';
      face.setAttribute('aria-hidden', 'true');

      const icon = document.createElementNS(svgNamespace, 'svg');
      icon.setAttribute('viewBox', '0 0 24 24');
      const lines = document.createElementNS(svgNamespace, 'path');
      lines.setAttribute('d', panel.icon);
      icon.append(lines);

      const title = document.createElement('span');
      title.className = 'proof-photo-title';
      title.textContent = panel.title;
      face.append(icon, title);
      button.append(face);
      card.append(button);

      button.addEventListener('click', () => {
        const pinned = button.getAttribute('aria-pressed') === 'true';
        button.setAttribute('aria-pressed', String(!pinned));
        button.toggleAttribute('data-preview-dismissed', pinned && button.matches(':hover'));
      });
      button.addEventListener('pointerleave', () => button.removeAttribute('data-preview-dismissed'));
    });
  }

  function typeRichStatement(statement) {
    if (reduced.matches || !statement.textContent.trim()) return;
    const original = document.createElement('span');
    const preview = document.createElement('span');
    const caret = document.createElement('span');
    original.className = 'index-statement-source';
    preview.className = 'index-statement-preview';
    preview.setAttribute('aria-hidden', 'true');
    caret.className = 'index-typing-caret';

    const segments = [];
    let totalSteps = 0;

    [...statement.childNodes].forEach((node) => {
      if (node.nodeType === Node.TEXT_NODE) {
        const chars = Array.from(node.data);
        if (!chars.length) return;
        const written = document.createElement('span');
        const remaining = document.createElement('span');
        remaining.setAttribute('data-hidden', '');
        remaining.textContent = node.data;
        preview.append(written, remaining);
        segments.push({type: 'text', chars, written, remaining});
        totalSteps += chars.length;
      } else if (node.nodeType === Node.ELEMENT_NODE) {
        const clone = node.cloneNode(true);
        clone.setAttribute('data-hidden', '');
        preview.append(clone);
        segments.push({type: 'node', el: clone, shown: false});
        totalSteps += 2;
      }
    });

    if (!totalSteps) return;
    original.append(...statement.childNodes);
    statement.append(original, preview);
    statement.classList.add('is-typing');

    let frame = 0;
    let lastStep = -1;
    const start = performance.now();

    finishStatementTyping = () => {
      cancelAnimationFrame(frame);
      statement.classList.remove('is-typing');
      statement.replaceChildren(...original.childNodes);
      finishStatementTyping = null;
    };

    function pulseSignal(el) {
      if (!el.classList.contains('index-inline-signal')) return;
      [...el.children].forEach((dot, idx) => {
        const resting = [1, .55, .25][idx] ?? 1;
        animate(dot, [
          {opacity: 0, transform: 'translateY(0) scale(.35)'},
          {opacity: 1, transform: 'translateY(-40%)', offset: .45},
          {opacity: resting, transform: 'translateY(0)'},
        ], {duration: 720, delay: 70 + idx * 90, easing: 'ease-in-out', fill: 'backwards'});
      });
    }

    function renderStep(step) {
      let cursor = step;
      let caretAnchor = null;
      segments.forEach((seg) => {
        if (seg.type === 'text') {
          const len = seg.chars.length;
          if (cursor >= len) {
            seg.written.textContent = seg.chars.join('');
            seg.remaining.textContent = '';
            caretAnchor = seg.written;
            cursor -= len;
          } else if (cursor > 0) {
            seg.written.textContent = seg.chars.slice(0, cursor).join('');
            seg.remaining.textContent = seg.chars.slice(cursor).join('');
            caretAnchor = seg.written;
            cursor = 0;
          } else {
            seg.written.textContent = '';
            seg.remaining.textContent = seg.chars.join('');
          }
        } else {
          if (cursor > 0) {
            if (!seg.shown) {
              seg.shown = true;
              seg.el.removeAttribute('data-hidden');
              animate(seg.el, [
                {opacity: 0, transform: 'scale(.65)'},
                {opacity: 1, transform: 'scale(1.08)', offset: .7},
                {opacity: 1, transform: 'scale(1)'},
              ], {duration: 360, easing: ease});
              pulseSignal(seg.el);
            }
            caretAnchor = seg.el;
            cursor = Math.max(0, cursor - 2);
          } else {
            seg.el.setAttribute('data-hidden', '');
          }
        }
      });
      if (caretAnchor) caretAnchor.after(caret);
      else preview.prepend(caret);
    }

    function tick(now) {
      const step = Math.min(totalSteps, Math.floor((now - start) / 2300 * totalSteps));
      if (step >= totalSteps) {
        finishStatementTyping();
        return;
      }
      if (step !== lastStep) {
        lastStep = step;
        renderStep(step);
      }
      frame = requestAnimationFrame(tick);
    }
    frame = requestAnimationFrame(tick);
  }

  function popLabels(labels, delay, {duration = 510, stagger = 135} = {}) {
    return labels.map((label, index) => animate(label, [
      {opacity: 0, transform: 'translateY(14px) scale(.6)'},
      {opacity: 1, transform: 'translateY(-2px) scale(1.06)', offset: .68},
      {opacity: 1, transform: 'none'},
    ], {duration, delay: delay + index * stagger, easing: ease, fill: 'backwards'}));
  }

  function revealOfferPrices(prices) {
    const regular = prices.querySelector('.hrd-offer-tier--regular');
    const monthly = prices.querySelector('.hrd-offer-tier--monthly');
    const current = prices.querySelector('.hrd-offer-tier--current');
    const monthlyDelay = regular ? 460 : 0;
    const currentDelay = monthly ? monthlyDelay + 490 : regular ? 570 : 0;
    const rowFrames = [
      {opacity: .18, translate: '0 12px'},
      {opacity: 1, translate: 'none'},
    ];

    const strikeFrames = [
      {transform: 'scaleX(0)'},
      {transform: 'scaleX(1)'},
    ];
    const strikeTiming = {duration: 320, easing: 'cubic-bezier(.55,.05,.2,1)', fill: 'backwards'};

    animate(regular, rowFrames, {duration: 380, easing: ease, fill: 'backwards'});
    animate(regular?.querySelector('.hrd-offer-strike'), strikeFrames, {...strikeTiming, delay: 295});
    animate(monthly, rowFrames, {duration: 360, delay: monthlyDelay, easing: ease, fill: 'backwards'});
    animate(monthly?.querySelector('.hrd-offer-strike'), strikeFrames, {...strikeTiming, delay: monthlyDelay + 210});
    animate(current, rowFrames, {duration: 430, delay: currentDelay, easing: ease, fill: 'backwards'});
    animate(current?.querySelector('.hrd-offer-current-price'), [
      {opacity: .12, transform: 'translateY(0.22em) scale(.94)'},
      {opacity: 1, transform: 'translateY(-0.025em) scale(1.025)', offset: .65},
      {opacity: 1, transform: 'none'},
    ], {duration: 490, delay: currentDelay + 75, easing: 'cubic-bezier(.22,.7,.26,1)', fill: 'backwards'});
    animate(current?.querySelector('.hrd-offer-price-sheen'), [
      {opacity: 0, translate: '-100% 0'},
      {opacity: .85, offset: .28},
      {opacity: 0, translate: '100% 0'},
    ], {duration: 560, delay: currentDelay + 150, easing: 'ease-out'});
    animate(prices.querySelector('.hrd-offer-savings'), [
      {opacity: .25, translate: '0 6px'},
      {opacity: 1, translate: 'none'},
    ], {duration: 350, delay: currentDelay + 170, easing: ease, fill: 'backwards'});
  }

  function setupScroll() {
    if (!('IntersectionObserver' in window) || reduced.matches) return;
    const signature = document.querySelector('.dp-hrd-footer .footer-signature');
    const effects = new Map([
      [find('.hero-media:not(.hero-product-cover)'), (target) => {
        animate(target.querySelector('img'), [{clipPath: 'inset(0 0 0 14%)', scale: 1.075}, {clipPath: 'inset(0)', scale: 1}], {duration: 820, easing: ease});
        popLabels(all('.hero-labels li'), 150);
      }],
      [find('.index-tool-stack'), (target) => [...target.children].forEach((chip, i) =>
        animate(chip, [{opacity: .35, scale: .75}, {opacity: 1, scale: 1}], {duration: 460, delay: i * 65, easing: ease, fill: 'backwards'}))],
      [find('.index-statement'), typeRichStatement],
      [find('.index-portrait'), (target) => animate(target.querySelector('img'), [{scale: 1.05}, {scale: 1}], {duration: 650, easing: ease})],
      [find('.index-validation'), (target) => animate(target, [{opacity: .35, transform: 'translateY(14px)'}, {opacity: 1, transform: 'none'}], {duration: 520, easing: ease})],
      [find('.folder-deck'), revealFolderCards],
      [find('.offer-portraits'), (target) => [...target.querySelectorAll('figure')].forEach((image, i) =>
        animate(image, [{opacity: .4, scale: .78}, {opacity: 1, scale: 1}], {duration: 540, delay: i * 65, easing: ease, fill: 'backwards'}))],
      [find('.offer-count'), countUp],
      [find('.hrd-offer-pricing'), revealOfferPrices],
      [find('.offer-bonus-detail p'), countUp],
      [find('.offer-current-price'), (target) => animate(target, [
        {opacity: .78, translate: '0 0.12em'}, {opacity: 1, translate: 'none'},
      ], {duration: 420, easing: ease})],
      [find('.offer-comparison'), (target) => animate(target.querySelector('.offer-price-strike'), [{scale: '.08 1'}, {scale: '1 1'}], {duration: 450, easing: ease})],
      [find('.dp-proof-title'), (target) => window.digitalprodukTypeTitle?.(target, reduced)],
      [find('.proof-card-caption strong'), countUp],
      [find('.proof-dots'), (target) => [...target.querySelectorAll('[data-lit]')].forEach((dot, i) =>
        animate(dot, [{opacity: .4, scale: .35}, {opacity: 1, scale: 1}], {duration: 300, delay: i * 40, easing: ease, fill: 'backwards'}))],
      [find('.proof-bars'), (target) => [...target.children].forEach((bar, i) =>
        animate(bar, [{scale: '1 .2', transformOrigin: 'bottom'}, {scale: '1 1', transformOrigin: 'bottom'}], {duration: 430, delay: i * 28, easing: ease, fill: 'backwards'}))],
      [signature, (target) => {
        animate(target.querySelector('.footer-wordmark'), [{opacity: 0, transform: 'translateY(24px)'}, {opacity: 1, transform: 'none'}], {duration: 760, easing: ease});
        popLabels([...target.querySelectorAll('.footer-labels li')], 245);
      }],
    ]);

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(({target, isIntersecting}) => {
        if (!isIntersecting) return;
        observer.unobserve(target);
        if (!reduced.matches) effects.get(target)(target);
      });
    }, {rootMargin: '0px 0px -8% 0px'});
    effects.forEach((_, target) => { if (target) observer.observe(target); });
  }

  function setupHrdAccordions() {
    const panels = all('.hrd2-package-catalog .hrd2-catalog-panel, .hrd2-prompt-index .hrd2-prompt-chapter');
    if (panels.length === 0) return;

    const header = document.querySelector('.wp-site-blocks > header:has(.dp-hrd-header)');
    const showPanel = (panel) => panel.scrollIntoView({block: 'start', behavior: 'instant'});

    panels.forEach((panel) => {
      const summary = panel.querySelector(':scope > summary');
      summary?.addEventListener('click', () => {
        if (panel.open) return;
        // The preceding panel can collapse above the viewport and move the clicked title out of view.
        requestAnimationFrame(() => {
          const headerBottom = header?.getBoundingClientRect().bottom ?? 0;
          if (panel.open && summary.getBoundingClientRect().top < headerBottom) showPanel(panel);
        });
      });
    });

    function openLinkedPanel() {
      const panel = panels.find((item) => item.id && item.id === location.hash.slice(1));
      if (!panel) return;
      panel.open = true;
      showPanel(panel);
    }

    openLinkedPanel();
    window.addEventListener('hashchange', openLinkedPanel);
  }

  function setupFaqAccordions() {
    all('.hrd2-faq-item').forEach((details) => {
      const summary = details.querySelector(':scope > summary');
      if (!summary) return;

      let heightMotion = null;
      let bodyMotions = [];
      let isClosing = false;
      let generation = 0;

      const bodyElements = () => [...details.children].filter((child) => child !== summary);

      function clearInlineState() {
        details.classList.remove('is-closing');
        details.style.removeProperty('height');
        details.style.removeProperty('overflow');
        isClosing = false;
        heightMotion = null;
        bodyMotions = [];
      }

      summary.addEventListener('click', (event) => {
        if (reduced.matches || typeof details.animate !== 'function') return;
        event.preventDefault();

        const runId = ++generation;
        const shouldClose = details.open && !isClosing;
        const startHeight = details.getBoundingClientRect().height;
        heightMotion?.cancel();
        bodyMotions.forEach((motion) => motion?.cancel());
        details.style.overflow = 'hidden';

        if (shouldClose) {
          isClosing = true;
          details.classList.add('is-closing');
          const style = getComputedStyle(details);
          const borderY = parseFloat(style.borderTopWidth) + parseFloat(style.borderBottomWidth);
          const endHeight = summary.getBoundingClientRect().height + borderY;
          bodyMotions = bodyElements().map((node) => animate(node, [
            {opacity: 1, transform: 'none'},
            {opacity: 0, transform: 'translateY(-4px)'},
          ], {duration: 180, easing: 'ease-out'}));
          heightMotion = animate(details, [
            {height: `${startHeight}px`},
            {height: `${endHeight}px`},
          ], {duration: 280, easing: ease});
          heightMotion?.finished.then(() => {
            if (runId !== generation) return;
            details.open = false;
            clearInlineState();
          }, () => {
            if (runId === generation) clearInlineState();
          });
          return;
        }

        isClosing = false;
        details.classList.remove('is-closing');
        details.style.removeProperty('height');
        if (!details.open) details.open = true;
        const endHeight = details.getBoundingClientRect().height;
        heightMotion = animate(details, [
          {height: `${startHeight}px`},
          {height: `${endHeight}px`},
        ], {duration: 320, easing: ease});
        bodyMotions = bodyElements().map((node) => animate(node, [
          {opacity: 0, transform: 'translateY(-4px)'},
          {opacity: 1, transform: 'none'},
        ], {duration: 260, delay: 45, easing: ease, fill: 'backwards'}));
        heightMotion?.finished.then(() => {
          if (runId === generation) clearInlineState();
        }, () => {
          if (runId === generation) clearInlineState();
        });
      });
    });
  }

  function setupDriveVideoFullscreen() {
    const player = find('.hrd3-drive-player');
    const toggle = player?.querySelector('.hrd3-drive-fullscreen');
    if (!toggle) return;

    const outside = [];
    const fullLabel = toggle.textContent.trim();
    const exitLabel = 'Keluar layar penuh';
    const active = () => document.fullscreenElement === player || player.classList.contains('is-video-expanded');

    function updateToggle() {
      toggle.textContent = active() ? exitLabel : fullLabel;
      toggle.setAttribute('aria-expanded', String(active()));
    }

    function exitExpanded() {
      player.classList.remove('is-video-expanded');
      player.setAttribute('role', 'group');
      player.removeAttribute('aria-modal');
      document.documentElement.classList.remove('hrd3-video-expanded');
      outside.splice(0).forEach((element) => { element.inert = false; });
      updateToggle();
      toggle.focus({preventScroll: true});
    }

    function enterExpanded() {
      player.classList.add('is-video-expanded');
      player.setAttribute('role', 'dialog');
      player.setAttribute('aria-modal', 'true');
      document.documentElement.classList.add('hrd3-video-expanded');

      // Keep the Drive iframe mounted so closing the view does not restart it.
      for (let branch = player; branch.parentElement && branch !== document.body; branch = branch.parentElement) {
        for (const sibling of branch.parentElement.children) {
          if (sibling !== branch && sibling instanceof HTMLElement && !sibling.inert) {
            sibling.inert = true;
            outside.push(sibling);
          }
        }
      }
      updateToggle();
      toggle.focus({preventScroll: true});
    }

    toggle.hidden = false;
    toggle.addEventListener('click', async () => {
      if (player.classList.contains('is-video-expanded')) {
        exitExpanded();
        return;
      }
      if (document.fullscreenElement === player) {
        try {
          await document.exitFullscreen();
        } catch {
          // The browser may have already exited via its own controls.
        }
        updateToggle();
        return;
      }
      if (document.fullscreenEnabled && player.requestFullscreen) {
        try {
          await player.requestFullscreen();
          updateToggle();
          return;
        } catch {
          // Embedded browsers can deny the native API and still show an in-page overlay.
        }
      }
      enterExpanded();
    });
    document.addEventListener('fullscreenchange', updateToggle);
    player.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && player.classList.contains('is-video-expanded')) exitExpanded();
    });
  }

  // Header slides away while scrolling down and returns on scroll-up or once scrolling stops.
  function setupHeaderAutoHide() {
    const header = document.querySelector('.wp-site-blocks > header:has(.dp-hrd-header)');
    if (!header) return;
    let lastY = window.scrollY;
    let idle = 0;
    const show = () => header.classList.remove('is-header-hidden');
    const locked = () => header.contains(document.activeElement) || header.querySelector('.is-menu-open');

    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      if (y > lastY + 4 && y > header.offsetHeight && !locked()) header.classList.add('is-header-hidden');
      else if (y < lastY - 4) show();
      lastY = y;
      clearTimeout(idle);
      idle = setTimeout(show, 350);
    }, {passive: true});
    header.addEventListener('focusin', show);
  }

  function setupFloatingCheckout() {
    const panel = find('.hrd-floating-checkout');
    const offer = find('.hrd-offer-panel');
    const checkoutSection = find('.hrd2-checkout');
    const inline = find('.hrd-offer-checkout');
    const hero = find('.editorial-hero');
    const introPlayer = find('.hrd3-drive-player');
    const footer = document.querySelector('.dp-hrd-footer');
    const close = panel?.querySelector('.hrd-floating-checkout-close');
    if (!offer || !inline || !close) return;

    const events = new AbortController();
    let frame = 0;
    let returnFocus = null;

    function hidePanel() {
      const restoreFocus = panel.contains(document.activeElement);
      panel.hidden = true;
      if (!restoreFocus) return;

      const visibleAction = [returnFocus, inline].find((element) => {
        const rect = element?.getBoundingClientRect();
        return rect?.height && rect.top >= 0 && rect.bottom <= window.innerHeight;
      });
      visibleAction?.focus({preventScroll: true});
    }

    function updatePanel() {
      frame = 0;
      let shouldShow;
      if (checkoutSection) {
        const sectionRect = checkoutSection.getBoundingClientRect();
        const offerRect = offer.getBoundingClientRect();
        const atCheckout = sectionRect.top < window.innerHeight - 100 && offerRect.bottom > 24;
        shouldShow = !atCheckout;
      } else {
        shouldShow = offer.getBoundingClientRect().bottom <= 0;
      }
      if (hero?.getBoundingClientRect().bottom > window.innerHeight * .35) shouldShow = false;
      // The footer carries its own buy link; keep the bar off it.
      if (footer && footer.getBoundingClientRect().top < window.innerHeight) shouldShow = false;
      const playerRect = introPlayer?.getBoundingClientRect();
      if (playerRect && playerRect.top < window.innerHeight * .8 && playerRect.bottom > window.innerHeight * .2) {
        shouldShow = false;
      }
      if (!shouldShow) {
        if (!panel.hidden) hidePanel();
      } else if (panel.hidden) {
        panel.hidden = false;
        animate(panel, [{opacity: 0, translate: '0 12px'}, {opacity: 1, translate: 'none'}],
          {duration: 260, easing: ease});
      }
    }

    function scheduleUpdate() {
      if (!frame) frame = requestAnimationFrame(updatePanel);
    }

    function dismiss() {
      // Keep the panel closed until the page is opened again.
      events.abort();
      if (frame) cancelAnimationFrame(frame);
      hidePanel();
    }

    panel.addEventListener('focusin', ({relatedTarget}) => {
      if (relatedTarget instanceof HTMLElement && !panel.contains(relatedTarget)) returnFocus = relatedTarget;
    });
    panel.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') dismiss();
    });
    close.addEventListener('click', dismiss);
    window.addEventListener('scroll', scheduleUpdate, {passive: true, signal: events.signal});
    window.addEventListener('resize', scheduleUpdate, {signal: events.signal});
    window.addEventListener('pageshow', scheduleUpdate, {signal: events.signal});
    scheduleUpdate();
  }

  function setupComparisonSlider() {
    const showcase = find('.hrd2-compare-showcase');
    const stage = showcase?.querySelector('.hrd2-compare-stage');
    const range = stage?.querySelector('.hrd2-compare-range');
    if (!showcase || !stage || !range) return;

    let drag = null;

    function setPosition(percent) {
      const clamped = Math.min(95, Math.max(5, percent));
      stage.style.setProperty('--compare', `${clamped.toFixed(2)}%`);
      range.value = String(Math.round(clamped));
      showcase.dataset.focus = clamped >= 62 ? 'before' : clamped <= 38 ? 'after' : 'both';
    }

    function updateFromClientX(clientX) {
      const rect = stage.getBoundingClientRect();
      if (!rect.width) return;
      setPosition(((clientX - rect.left) / rect.width) * 100);
    }

    range.addEventListener('input', () => setPosition(Number(range.value)));

    stage.addEventListener('pointerdown', (event) => {
      if (!event.isPrimary || (event.pointerType === 'mouse' && event.button !== 0)) return;
      drag = {
        pointerId: event.pointerId,
        startX: event.clientX,
        startY: event.clientY,
        locked: event.pointerType === 'mouse',
      };
      if (drag.locked) {
        stage.classList.add('is-dragging');
        stage.setPointerCapture(event.pointerId);
        updateFromClientX(event.clientX);
      }
    });

    stage.addEventListener('pointermove', (event) => {
      if (!drag || event.pointerId !== drag.pointerId) return;
      if (!drag.locked) {
        const dx = Math.abs(event.clientX - drag.startX);
        const dy = Math.abs(event.clientY - drag.startY);
        if (dy > 8 && dy > dx) {
          drag = null;
          return;
        }
        if (dx < 6) return;
        drag.locked = true;
        stage.classList.add('is-dragging');
        stage.setPointerCapture(event.pointerId);
      }
      updateFromClientX(event.clientX);
    });

    function endDrag(event) {
      if (!drag || event.pointerId !== drag.pointerId) return;
      if (drag.locked) updateFromClientX(event.clientX);
      drag = null;
      stage.classList.remove('is-dragging');
      if (stage.hasPointerCapture(event.pointerId)) stage.releasePointerCapture(event.pointerId);
    }

    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);
    setPosition(Number(range.value) || 50);
  }

  setupHero();
  setupHeroSlider();
  setupHoverLabels();
  setupProofPhotos();
  setupHrdAccordions();
  setupFaqAccordions();
  setupComparisonSlider();
  setupScroll();
  setupDriveVideoFullscreen();
  setupFloatingCheckout();
  setupHeaderAutoHide();
  reduced.addEventListener('change', (event) => {
    if (!event.matches) return;
    activeAnimations.forEach((animation) => animation.cancel());
    activeCounters.forEach((finish) => finish());
    finishStatementTyping?.();
  });
})();
