function initCheckout(wrapper) {
    const query = (selector) => wrapper.querySelector(selector);
    const products = JSON.parse(query('.dp-checkout-products-json').textContent);
    const selector = query('.dp-checkout-selector');
    const form = query('.dp-checkout-form');
    const fields = form.querySelector('fieldset');
    const productId = form.elements.product_id;
    const submit = query('.dp-checkout-submit');
    const label = submit.querySelector('span');
    const initialLabel = label.textContent;
    const notice = query('.dp-checkout-notice');
    const actions = query('.dp-checkout-actions');
    const external = query('.dp-checkout-fallback');
    const status = query('.dp-checkout-status');
    const gatewayReady = wrapper.dataset.gatewayReady === 'true' && Boolean(window.dpm_vars);
    let order = null;
    let busy = false;
    let finishing = false;

    function message(text, tone = 'error') {
        notice.textContent = text;
        notice.className = 'dp-checkout-notice is-' + tone;
        notice.hidden = !text;
    }

    function updateProduct() {
        const product = products[productId.value];
        fields.disabled = !gatewayReady || !product?.ready || Boolean(order);
        submit.disabled = !gatewayReady || !product?.ready;
        if (!product) return;

        query('.dp-summary-placeholder').hidden = true;
        query('.dp-summary-card').hidden = false;
        query('.dp-summary-breakdown').hidden = false;
        const delivery = query('.dp-summary-delivery');
        if (delivery) delivery.hidden = false;
        query('.dp-summary-normal').hidden = !product.orig_fmt;
        query('.dp-summary-monthly').hidden = !product.monthly_fmt;
        const dailyDiscountRow = query('.dp-summary-daily-discount');
        if (dailyDiscountRow) dailyDiscountRow.hidden = !product.daily_discount_fmt;
        query('.dp-summary-bonus').hidden = !product.bonus_fmt;
        const savingsBadge = query('.dp-summary-savings');
        if (savingsBadge) savingsBadge.hidden = !product.savings_fmt;
        const clock = query('.dp-summary-clock');
        if (clock) clock.hidden = !product.daily_offer;

        const image = query('.dp-summary-img');
        image.hidden = !product.cover;
        if (product.cover) image.src = product.cover;
        else image.removeAttribute('src');

        const category = query('.dp-summary-category');
        if (category) {
            category.hidden = !product.category_name;
            category.textContent = product.category_name || '';
        }
        query('.dp-summary-title').textContent = product.title;
        query('.dp-summary-format').textContent = product.file_format;
        const excerpt = query('.dp-summary-excerpt');
        if (excerpt) {
            excerpt.hidden = !product.excerpt;
            excerpt.textContent = product.excerpt || '';
        }

        const includesWrap = query('.dp-summary-includes');
        const featuresList = query('.dp-summary-features-list');
        if (includesWrap && featuresList) {
            const feats = Array.isArray(product.features) ? product.features : [];
            includesWrap.hidden = feats.length === 0;
            featuresList.replaceChildren(...feats.map((feat) => {
                const li = document.createElement('li');
                li.innerHTML = '<svg class="lucide-icon lucide-check dp-summary-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
                const span = document.createElement('span');
                span.textContent = feat;
                li.append(span);
                return li;
            }));
        }

        const accessNote = query('.dp-summary-access-note');
        if (accessNote) {
            accessNote.hidden = !product.access_note;
            accessNote.textContent = product.access_note || '';
        }

        query('.dp-summary-orig').textContent = product.orig_fmt;
        query('.dp-summary-monthly-value').textContent = product.monthly_fmt;
        const dailyDiscountValue = query('.dp-summary-daily-discount-value');
        if (dailyDiscountValue) dailyDiscountValue.textContent = product.daily_discount_fmt || '';
        query('.dp-summary-bonus-value').textContent = product.bonus_fmt;
        const savingsValue = query('.dp-summary-savings-value');
        if (savingsValue) savingsValue.textContent = product.savings_fmt || '';
        query('.dp-breakdown-total').textContent = product.price_fmt;

        if (gatewayReady) {
            message(product.ready ? '' : 'Produk belum bisa dibeli. File unduhan atau harga sedang disiapkan.');
        }
    }

    function setBusy(active, text = initialLabel) {
        busy = active;
        submit.disabled = active || !gatewayReady || !products[productId.value]?.ready;
        form.setAttribute('aria-busy', String(active));
        label.textContent = text;
        if (selector) selector.disabled = active || Boolean(order);
    }

    async function request(action, values) {
        const response = await fetch(window.dpm_vars.ajax_url, {
            method: 'POST',
            body: new URLSearchParams({ action, nonce: window.dpm_vars.nonce, ...values }),
            credentials: 'same-origin',
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            return { message: result.data?.message || 'Permintaan belum dapat diproses. Silakan coba lagi.' };
        }
        return { data: result.data };
    }

    function openPayment() {
        if (typeof window.snap?.pay !== 'function') {
            setBusy(false, 'Lanjutkan pembayaran');
            message('Lanjutkan melalui halaman Midtrans. Tautan pesanan tersedia di bawah.', 'pending');
            if (external.hidden) message('Pembayaran Midtrans gagal dimuat. Coba muat ulang halaman sebelum membayar.');
            else external.focus();
            return;
        }

        setBusy(true, 'Pembayaran sedang dibuka…');
        window.snap.pay(order.snap_token, {
            onSuccess: async () => {
                finishing = true;
                message('Pembayaran diterima untuk verifikasi. Mohon tunggu.', 'pending');
                try {
                    await request('dpm_confirm_payment', { order_id: order.order_id, token: order.download_token });
                } catch {
                    // The status page can retry verification without creating another order.
                }
                window.location.assign(status.href);
            },
            onPending: () => {
                finishing = true;
                window.location.assign(status.href);
            },
            onError: () => {
                setBusy(false, 'Buka kembali pembayaran');
                message('Pembayaran belum berhasil. Cek status sebelum melanjutkan.');
            },
            onClose: () => {
                if (finishing) return;
                setBusy(false, 'Buka kembali pembayaran');
                message('Jendela ditutup. Anda dapat melanjutkan pesanan yang sama.', 'pending');
                submit.focus({ preventScroll: true });
            },
        });
    }

    selector?.addEventListener('change', () => {
        productId.value = selector.value;
        updateProduct();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const product = products[productId.value];
        if (busy || !gatewayReady || !product?.ready) return;

        try {
            if (!order) {
                const data = new FormData(form);
                const name = String(data.get('name') || '').trim();
                const email = String(data.get('email') || '').trim();
                const phone = String(data.get('phone') || '').trim();
                if (!name || !email) {
                    message('Lengkapi nama dan alamat email sebelum melanjutkan.');
                    form.elements.name.focus();
                    return;
                }

                setBusy(true, 'Menyiapkan pembayaran…');
                message('');
                if (typeof window.dpTrackEvent === 'function') {
                    window.dpTrackEvent('InitiateCheckout', {
                        content_ids: [String(product.id)], content_name: product.title,
                        value: Number(product.checkout_price), currency: 'IDR',
                    });
                }

                const result = await request('dpm_create_order', { product_id: productId.value, name, email, phone });
                if (!result.data?.order_id || !result.data?.download_token || !result.data?.snap_token) {
                    message(result.message || 'Pembayaran tidak dapat disiapkan. Silakan coba lagi.');
                    setBusy(false);
                    return;
                }

                order = result.data;
                fields.disabled = true;
                const statusUrl = new URL(wrapper.dataset.thankYou);
                statusUrl.searchParams.set('order_id', order.order_id);
                statusUrl.searchParams.set('token', order.download_token);
                status.href = statusUrl.href;
                actions.hidden = false;
                if (order.redirect) {
                    external.href = order.redirect;
                    external.hidden = false;
                }
            }
            openPayment();
        } catch {
            message(order ? 'Pembayaran gagal dimuat. Gunakan tautan pesanan atau coba buka kembali.' : 'Pesanan belum dapat diproses. Periksa koneksi dan coba lagi.');
            setBusy(false, order ? 'Buka kembali pembayaran' : initialLabel);
        }
    });

    updateProduct();
}

function startCheckouts() {
    document.querySelectorAll('.dp-checkout-block').forEach((wrapper) => {
        try {
            initCheckout(wrapper);
        } catch {
            console.error('Digital Produk: checkout initialization failed.');
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startCheckouts, { once: true });
} else {
    startCheckouts();
}
