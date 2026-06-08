document.addEventListener('DOMContentLoaded', () => {
    // Захист: якщо GA заблоковано адблокером
    if (typeof gtag === 'undefined') return;

    // 1. Відстеження пошуку
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', () => {
            const input = searchForm.querySelector('input[name="name"]');
            if (input && input.value) {
                gtag('event', 'search', { search_term: input.value });
            }
        });
    }

    // 2. view_item — читає мета-теги на сторінці товару
    const metaItemId    = document.querySelector('meta[name="item_id"]');
    const metaItemName  = document.querySelector('meta[name="item_name"]');
    const metaItemPrice = document.querySelector('meta[name="item_price"]');
    if (metaItemId && metaItemName) {
        const price = parseFloat(metaItemPrice?.content || '0') || 0;
        gtag('event', 'view_item', {
            currency: 'UAH',
            value: price,
            items: [{
                item_id:   metaItemId.content,
                item_name: metaItemName.content,
                price: price
            }]
        });
    }

    // 3. add_to_cart — кнопка "Додати в кошик"
    document.querySelectorAll('form[action="/cart/add"]').forEach(form => {
        form.addEventListener('submit', () => {
            const productId = form.querySelector('input[name="product_id"]')?.value || '';
            const name = metaItemName?.content || '';
            const price = parseFloat(metaItemPrice?.content || '0') || 0;
            gtag('event', 'add_to_cart', {
                currency: 'UAH',
                value: price,
                items: [{ item_id: productId, item_name: name, price: price }]
            });
        });
    });

    // 4. begin_checkout / purchase — на сторінці кошика
    const checkoutForm = document.querySelector('form[action="/cart/checkout"]');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', () => {
            gtag('event', 'begin_checkout');
        });
    }

    // 5. Замовити зараз (direct order)
    const orderForm = document.querySelector('form.order-form');
    if (orderForm) {
        orderForm.addEventListener('submit', () => {
            const productId = orderForm.querySelector('input[name="product_id"]')?.value || '';
            const name = metaItemName?.content || '';
            const price = parseFloat(metaItemPrice?.content || '0') || 0;
            gtag('event', 'purchase', {
                currency: 'UAH',
                value: price,
                items: [{ item_id: productId, item_name: name, price: price }]
            });
        });
    }
});
