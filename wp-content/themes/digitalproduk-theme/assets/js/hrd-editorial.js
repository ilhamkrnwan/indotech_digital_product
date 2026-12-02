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
  let finishTyping = null;
  let finishStatementTyping = null;

  function animate(element, frames, options) {
    if (!element || reduced.matches || typeof element.animate !== 'function') return;
    const motion = element.animate(frames, options);
    activeAnimations.add(motion);
    motion.finished.then(() => activeAnimations.delete(motion), () => activeAnimations.delete(motion));
  }

  const folderCatalog = [
    [
      {title: 'Panduan Rekrutmen', format: 'PDF', accent: 'lime', shape: 'pipeline'},
      {title: 'Alur Onboarding', format: 'PDF', accent: 'cyan', shape: 'steps'},
      {title: 'Perangkat Legal HR', format: 'DOCX', accent: 'sky', shape: 'shield'},
      {title: '65 SOP HRD & GA', format: 'DOCX', accent: 'lime', shape: 'matrix'},
      {title: 'Skema Remunerasi', format: 'XLSX', accent: 'cyan', shape: 'bars'},
      {title: 'Workbook Excel HR', format: 'XLSX', accent: 'sky', shape: 'grid'},
    ],
    [
      {title: 'Prompt Job Desc', format: 'DOCX', accent: 'cyan', shape: 'prompt'},
      {title: 'Bank Soal Interview', format: 'PDF', accent: 'lime', shape: 'cards'},
      {title: 'Prompt KPI Jabatan', format: 'MD', accent: 'sky', shape: 'gauge'},
      {title: 'Evaluasi Kinerja', format: 'DOCX', accent: 'cyan', shape: 'steps'},
      {title: 'Drafting Kebijakan', format: 'MD', accent: 'lime', shape: 'pipeline'},
      {title: 'Review Kontrak Kerja', format: 'PDF', accent: 'sky', shape: 'shield'},
    ],
    [
      {title: 'Form Perencanaan SDM', format: 'DOCX', accent: 'lime', shape: 'grid'},
      {title: 'Form Wawancara Kerja', format: 'DOCX', accent: 'cyan', shape: 'cards'},
      {title: 'Evaluasi Probation', format: 'XLSX', accent: 'sky', shape: 'steps'},
      {title: 'Matriks Pelatihan', format: 'XLSX', accent: 'lime', shape: 'matrix'},
      {title: 'Struktur & Grading Gaji', format: 'XLSX', accent: 'cyan', shape: 'bars'},
      {title: 'Employee System + Video', format: 'VIDEO', accent: 'sky', shape: 'video'},
    ],
    [
      {title: '13 Kamus KPI Jabatan', format: 'XLSX', accent: 'sky', shape: 'gauge'},
      {title: '259 SOP 18 Divisi', format: 'DOCX', accent: 'lime', shape: 'layers'},
      {title: 'Slip Gaji Otomatis', format: 'XLSX', accent: 'cyan', shape: 'bars'},
      {title: 'Kontrak PKWT / PKWTT', format: 'DOCX', accent: 'lime', shape: 'shield'},
      {title: 'Dashboard Penjualan', format: 'XLSX', accent: 'cyan', shape: 'pipeline'},
      {title: 'Slide Presentasi HR', format: 'PPTX', accent: 'sky', shape: 'cards'},
    ],
  ];

  const shapeSvg = {
    bars: '<svg viewBox="0 0 120 48" fill="none"><rect x="10" y="28" width="12" height="14" rx="3" fill="currentColor" opacity="0.28"/><rect x="28" y="20" width="12" height="22" rx="3" fill="currentColor" opacity="0.48"/><rect x="46" y="12" width="12" height="30" rx="3" fill="currentColor" opacity="0.72"/><rect x="64" y="6" width="12" height="36" rx="3" fill="currentColor"/><rect x="82" y="16" width="12" height="26" rx="3" fill="currentColor" opacity="0.58"/><rect x="100" y="24" width="12" height="18" rx="3" fill="currentColor" opacity="0.34"/></svg>',
    matrix: '<svg viewBox="0 0 120 48" fill="none"><circle cx="24" cy="12" r="5" fill="currentColor"/><circle cx="42" cy="12" r="5" fill="currentColor" opacity="0.3"/><circle cx="60" cy="12" r="5" fill="currentColor"/><circle cx="78" cy="12" r="5" fill="currentColor"/><circle cx="96" cy="12" r="5" fill="currentColor" opacity="0.3"/><circle cx="24" cy="26" r="5" fill="currentColor" opacity="0.3"/><circle cx="42" cy="26" r="5" fill="currentColor"/><circle cx="60" cy="26" r="5" fill="currentColor" opacity="0.6"/><circle cx="78" cy="26" r="5" fill="currentColor" opacity="0.3"/><circle cx="96" cy="26" r="5" fill="currentColor"/><circle cx="24" cy="40" r="5" fill="currentColor"/><circle cx="42" cy="40" r="5" fill="currentColor"/><circle cx="60" cy="40" r="5" fill="currentColor" opacity="0.3"/><circle cx="78" cy="40" r="5" fill="currentColor"/><circle cx="96" cy="40" r="5" fill="currentColor" opacity="0.7"/></svg>',
    shield: '<svg viewBox="0 0 120 48" fill="none"><rect x="14" y="8" width="48" height="32" rx="5" fill="currentColor" opacity="0.16"/><path d="M22 18h26M22 25h18M22 32h22" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/><path d="M86 8l14 5.5v10c0 8-5.6 14.5-14 17.5-8.4-3-14-9.5-14-17.5v-10L86 8z" fill="currentColor" opacity="0.2" stroke="currentColor" stroke-width="2.2"/><path d="M80 24l4.2 4.2 8-8.2" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    steps: '<svg viewBox="0 0 120 48" fill="none"><path d="M18 24h84" stroke="currentColor" stroke-width="2.4" stroke-dasharray="4 4" opacity="0.45"/><circle cx="20" cy="24" r="9" fill="currentColor" opacity="0.22" stroke="currentColor" stroke-width="2.2"/><circle cx="60" cy="24" r="9" fill="currentColor" opacity="0.35" stroke="currentColor" stroke-width="2.2"/><circle cx="100" cy="24" r="9" fill="currentColor" stroke="currentColor" stroke-width="2.2"/><path d="M17 24l2.2 2.2 4.2-4.2M57 24l2.2 2.2 4.2-4.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    grid: '<svg viewBox="0 0 120 48" fill="none"><rect x="12" y="6" width="96" height="36" rx="6" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="1.8" stroke-opacity="0.4"/><path d="M12 18h96M12 30h96M44 6v36M76 6v36" stroke="currentColor" stroke-width="1.8" opacity="0.45"/><rect x="48" y="21" width="24" height="6" rx="2" fill="currentColor"/><rect x="80" y="9" width="24" height="6" rx="2" fill="currentColor" opacity="0.7"/></svg>',
    pipeline: '<svg viewBox="0 0 120 48" fill="none"><rect x="10" y="10" width="28" height="28" rx="6" fill="currentColor" opacity="0.22"/><rect x="46" y="6" width="28" height="36" rx="6" fill="currentColor" opacity="0.45"/><rect x="82" y="12" width="28" height="24" rx="6" fill="currentColor"/><path d="M16 20h16M52 16h16M52 24h12" stroke="#101b24" stroke-width="2.2" stroke-linecap="round"/></svg>',
    prompt: '<svg viewBox="0 0 120 48" fill="none"><rect x="10" y="7" width="100" height="34" rx="8" fill="currentColor" opacity="0.16" stroke="currentColor" stroke-width="1.8"/><path d="M22 19h44M22 29h68" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/><rect x="74" y="15" width="26" height="8" rx="4" fill="currentColor"/></svg>',
    cards: '<svg viewBox="0 0 120 48" fill="none"><rect x="14" y="12" width="38" height="28" rx="5" transform="rotate(-6 14 12)" fill="currentColor" opacity="0.25"/><rect x="42" y="8" width="40" height="30" rx="5" fill="currentColor" opacity="0.45"/><rect x="66" y="10" width="38" height="28" rx="5" transform="rotate(6 66 10)" fill="currentColor"/><path d="M74 20h18M74 27h12" stroke="#101b24" stroke-width="2.2" stroke-linecap="round"/></svg>',
    gauge: '<svg viewBox="0 0 120 48" fill="none"><path d="M28 38a32 32 0 0 1 64 0" stroke="currentColor" stroke-width="5" stroke-linecap="round" opacity="0.22"/><path d="M28 38a32 32 0 0 1 48-27" stroke="currentColor" stroke-width="5" stroke-linecap="round"/><circle cx="60" cy="36" r="5" fill="currentColor"/><path d="M60 36l14-14" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>',
    video: '<svg viewBox="0 0 120 48" fill="none"><rect x="16" y="7" width="88" height="34" rx="7" fill="currentColor" opacity="0.18" stroke="currentColor" stroke-width="2"/><circle cx="60" cy="24" r="10" fill="currentColor"/><path d="M57 19.5l8 4.5-8 4.5v-9z" fill="#101b24"/></svg>',
    layers: '<svg viewBox="0 0 120 48" fill="none"><rect x="26" y="6" width="68" height="14" rx="4" fill="currentColor" opacity="0.28"/><rect x="20" y="16" width="80" height="14" rx="4" fill="currentColor" opacity="0.52"/><rect x="14" y="26" width="92" height="16" rx="4" fill="currentColor"/><path d="M24 34h36" stroke="#101b24" stroke-width="2.4" stroke-linecap="round"/></svg>',
  };

  function revealFolderCards(deck) {
    deck.querySelectorAll('.folder-card').forEach((card, index) => {
      const delay = index * 45;
      animate(card, [{opacity: 0.45, translate: '0 12px'}, {opacity: 1, translate: 'none'}],
        {duration: 360, delay, easing: ease, fill: 'backwards'});
      animate(card.querySelector('.folder-card-peek'), [{translate: '0 5px'}, {translate: 'none'}],
        {duration: 420, delay, easing: ease, fill: 'backwards'});
    });
  }

  function setupIndex() {
    const folderDeck = find('#dp-folder-deck');
    const folderStage = find('#dp-folder-stage');
    const folderButtons = all('.folder-card');
    const panels = all('.index-detail');
    const itemsGrid = find('#dp-folder-items');
    const backBtn = find('#dp-folder-back');
    const breadcrumb = find('#dp-folder-breadcrumb');
    if (!folderDeck || !folderStage || !itemsGrid || !backBtn || !breadcrumb
      || folderButtons.length !== folderCatalog.length || panels.length !== folderCatalog.length) return;

    let current = 0;

    function showFolder(index, interactive = false) {
      current = index;
      panels.forEach((panel, position) => {
        panel.hidden = position !== index;
      });
      breadcrumb.textContent = 'Google Drive / ' + panels[index].querySelector('.index-panel-title').textContent;

      const cards = folderCatalog[index].map((item) => {
        const card = document.createElement('li');
        card.className = 'folder-item-card';
        card.dataset.accent = item.accent;

        const visual = document.createElement('span');
        visual.className = 'folder-item-visual';
        visual.setAttribute('aria-hidden', 'true');
        visual.innerHTML = shapeSvg[item.shape];

        const title = document.createElement('strong');
        title.className = 'folder-item-title';
        title.textContent = item.title;

        const format = document.createElement('span');
        format.className = 'folder-item-format';
        format.textContent = item.format;

        card.append(visual, title, format);
        return card;
      });

      itemsGrid.replaceChildren(...cards);
      folderDeck.hidden = true;
      folderStage.hidden = false;
      if (!interactive) return;

      backBtn.focus();
      cards.forEach((card, position) => {
        animate(card, [{opacity: 0.35, translate: '0 9px'}, {opacity: 1, translate: 'none'}],
          {duration: 320, delay: position * 35, easing: ease, fill: 'backwards'});
      });
    }

    function closeFolder() {
      folderStage.hidden = true;
      folderDeck.hidden = false;
      folderButtons[current].focus();
      revealFolderCards(folderDeck);
    }

    folderButtons.forEach((button, index) => {
      button.addEventListener('click', () => showFolder(index, true));
    });
    backBtn.addEventListener('click', closeFolder);
    folderStage.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        event.preventDefault();
        closeFolder();
      }
    });

    const deepLink = panels.findIndex((panel) => '#' + panel.id === window.location.hash);
    if (deepLink >= 0) showFolder(deepLink);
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
    if (!title) return;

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
      '.dp-hrd-footer .footer-labels li',
      '.dp-hrd .offer-card-header > span',
      '.dp-hrd .proof-savings-note > p',
      '.dp-hrd .offer-bonus-price',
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
    const panels = new Map([
      ['grid-hrd-generalist-lineart.webp', {
        title: 'Rekrutmen & administrasi HR',
        tone: 'lime',
        icon: 'M9 5H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3M9 3h6v4H9zM8 12l1.5 1.5L12 11m2 2h3M8 17l1.5 1.5L12 16m2 2h3',
      }],
      ['grid-hrd-manager-lineart.webp', {
        title: 'SOP & operasional',
        tone: 'cyan',
        icon: 'M3 7l9-4 9 4-9 4-9-4zm0 5 9 4 9-4M3 17l9 4 9-4',
      }],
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

  function typeTitle(title) {
    if (reduced.matches || !title.textContent.trim()) return;
    const original = document.createElement('span');
    const preview = document.createElement('span');
    const written = document.createElement('span');
    const remaining = document.createElement('span');
    original.className = 'proof-title-text';
    preview.className = 'proof-typing-preview';
    preview.setAttribute('aria-hidden', 'true');
    written.className = 'proof-typing-written';
    remaining.className = 'proof-typing-remaining';

    const characters = Array.from(title.textContent.trim());
    original.append(...title.childNodes);
    remaining.textContent = characters.join('');
    preview.append(written, remaining);
    title.append(original, preview);
    title.classList.add('is-typing');
    let frame = 0;
    let visible = 0;
    const start = performance.now();

    finishTyping = () => {
      cancelAnimationFrame(frame);
      title.classList.remove('is-typing');
      title.replaceChildren(...original.childNodes);
      finishTyping = null;
    };

    function tick(now) {
      const count = Math.min(characters.length, Math.floor((now - start) / 2100 * characters.length));
      if (count === characters.length) {
        finishTyping();
        return;
      }
      if (count !== visible) {
        visible = count;
        written.textContent = characters.slice(0, count).join('');
        remaining.textContent = characters.slice(count).join('');
      }
      frame = requestAnimationFrame(tick);
    }
    frame = requestAnimationFrame(tick);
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

  function popLabels(labels, delay) {
    labels.forEach((label, index) => animate(label, [
      {opacity: 0, transform: 'translateY(14px) scale(.6)'},
      {opacity: 1, transform: 'translateY(-2px) scale(1.06)', offset: .68},
      {opacity: 1, transform: 'none'},
    ], {duration: 510, delay: delay + index * 135, easing: ease, fill: 'backwards'}));
  }

  function setupScroll() {
    if (!('IntersectionObserver' in window) || reduced.matches) return;
    const signature = document.querySelector('.dp-hrd-footer .footer-signature');
    const effects = new Map([
      [find('.hero-media'), (target) => {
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
      [find('.offer-bonus-detail p'), countUp],
      [find('.offer-current-price'), (target) => animate(target, [
        {opacity: .78, translate: '0 0.12em'}, {opacity: 1, translate: 'none'},
      ], {duration: 420, easing: ease})],
      [find('.offer-comparison'), (target) => animate(target.querySelector('.offer-price-strike'), [{scale: '.08 1'}, {scale: '1 1'}], {duration: 450, easing: ease})],
      [find('.dp-proof-title'), typeTitle],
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

  setupIndex();
  setupHero();
  setupHoverLabels();
  setupProofPhotos();
  setupScroll();
  reduced.addEventListener('change', (event) => {
    if (!event.matches) return;
    activeAnimations.forEach((animation) => animation.cancel());
    activeCounters.forEach((finish) => finish());
    finishTyping?.();
    finishStatementTyping?.();
  });
})();
