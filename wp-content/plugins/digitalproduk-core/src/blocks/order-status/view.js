document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.dp-order-status-block[data-purchase-order]').forEach((node) => {
        const orderId = node.dataset.purchaseOrder;
        if (!orderId || typeof window.dpTrackEvent !== 'function') return;

        const storageKey = `dp_purchase_tracked_${orderId}`;
        if (window.sessionStorage && window.sessionStorage.getItem(storageKey)) return;

        window.dpTrackEvent('Purchase', {
            transaction_id: orderId,
            content_ids: node.dataset.productId ? [String(node.dataset.productId)] : [],
            content_name: node.dataset.productTitle || '',
            value: Number(node.dataset.amount || 0),
            currency: 'IDR',
        });

        if (window.sessionStorage) {
            window.sessionStorage.setItem(storageKey, '1');
        }
    });
});
