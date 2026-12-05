const GIFT_CARD_PRICE = 5000;
const STORAGE_KEY = 'floreaKeranjang';

function formatRupiah(angka) {
    return 'Rp. ' + angka.toLocaleString('id-ID');
}

function loadState() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
    } catch (error) {
        return {};
    }
}

function saveState(state) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (error) {
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const cartPage = document.querySelector('.cart-page');
    const cartItems = document.querySelector('.cart-items');
    if (!cartPage || !cartItems) return;

    const cardPageUrl = cartPage.dataset.cardPage;
    const rowTemplate = document.getElementById('gift-card-row-template');

    const summaryItems = document.querySelector('.summary-items');
    const summarySubtotal = document.querySelector('.summary-subtotal');
    const summaryGiftLabel = document.querySelector('.summary-gift-label');
    const summaryGiftTotal = document.querySelector('.summary-gift-total');
    const summaryShipping = document.querySelector('.summary-shipping');
    const summaryTotal = document.querySelector('.summary-total');
    const payButton = document.querySelector('.order-summary .primary-button');

    // Elemen Sticky Bar Khusus Tablet & Mobile
    const mobileCheckoutBar = document.getElementById('mobile-checkout-bar');
    const mobileSummaryTotal = document.querySelector('.mobile-summary-total');
    const mobilePayButton = document.querySelector('.mobile-pay-button');

    const pageHeading = document.querySelector('.page-heading');
    const checkoutLayout = document.querySelector('.checkout-layout');
    const emptyCartState = document.getElementById('empty-cart-state');

    function toggleEmptyCartState() {
        const isEmpty = cartItems.querySelectorAll('.cart-item').length === 0;
        if (pageHeading) pageHeading.classList.toggle('is-hidden', isEmpty);
        if (checkoutLayout) checkoutLayout.classList.toggle('is-hidden', isEmpty);
        if (emptyCartState) emptyCartState.classList.toggle('is-hidden', !isEmpty);
        if (mobileCheckoutBar) mobileCheckoutBar.classList.toggle('is-hidden', isEmpty);
    }

    const state = loadState();

    cartItems.querySelectorAll('.cart-item').forEach((item) => {
        const id = item.dataset.id;
        const saved = state[id] || {};
        state[id] = {
            qty: Number(saved.qty) || Number(item.dataset.qty),
            stock: Number(item.dataset.stock ?? 99),
            sameCard: Boolean(saved.sameCard),
            cards: Array.isArray(saved.cards)
                ? saved.cards.filter((card) => card.message && card.message.trim() !== '')
                : [],
        };
    });

    function buildCardRow(card) {
        const row = rowTemplate.content.firstElementChild.cloneNode(true);
        row.dataset.cardId = card.id;
        row.querySelector('.gift-card-thumbnail').style.backgroundColor = card.bg;
        row.querySelector('.gift-card-message').textContent = card.message;
        return row;
    }

    function renderItem(item) {
        const data = state[item.dataset.id];
        const price = Number(item.dataset.price);
        const cardCount = data.cards.length;
        const isUnavailable = data.stock <= 0;
        const isOverStock = !isUnavailable && data.qty > data.stock;

        item.classList.toggle('is-unavailable', isUnavailable);

        const errorBanner = item.querySelector('.stock-error-banner');
        const errorText = item.querySelector('.stock-error-text');

        if (isUnavailable) {
            errorBanner.classList.remove('is-hidden');
            errorText.textContent = 'Buket ini sudah tidak tersedia.';
            return;
        }

        if (isOverStock) {
            errorBanner.classList.remove('is-hidden');
            errorText.textContent = `Stok buket ini tidak mencukupi, kurangi jumlahnya. Stok tersisa ${data.stock}.`;
        } else {
            errorBanner.classList.add('is-hidden');
            errorText.textContent = '';
        }

        item.querySelector('.quantity-number').textContent = data.qty;
        item.querySelector('.item-total').textContent = formatRupiah(price * data.qty);

        const minusButton = item.querySelector('.quantity-minus');
        const blockedByCards = data.qty > 1 && data.qty - 1 < cardCount;
        minusButton.disabled = data.qty <= 1 || blockedByCards;
        minusButton.title = blockedByCards ? 'Hapus salah satu kartu dulu untuk mengurangi jumlah' : '';

        if (data.qty < 2) data.sameCard = false;

        const box = item.querySelector('.gift-card-box');
        const canAddCard = cardCount < data.qty && !(data.sameCard && cardCount >= 1);

        box.classList.toggle('is-compact', cardCount === 0);
        box.querySelector('.gift-card-count').textContent = cardCount + '/' + data.qty;

        const list = box.querySelector('.gift-card-list');
        list.innerHTML = '';
        data.cards.forEach((card) => list.append(buildCardRow(card)));

        box.querySelector('.gift-card-slot').classList.toggle('is-hidden', !canAddCard);

        const sameCardOption = box.querySelector('.same-card-option');
        const sameCardCheckbox = box.querySelector('.same-card-checkbox');
        const sameCardHint = box.querySelector('.same-card-hint');

        sameCardOption.classList.toggle('is-hidden', data.qty < 2);
        sameCardCheckbox.checked = data.sameCard;
        sameCardCheckbox.disabled = cardCount > 1;
        sameCardHint.classList.toggle('is-hidden', cardCount <= 1);
    }

    function updateSummary() {
        let subtotal = 0;
        let giftCardCount = 0;
        let hasStockIssue = false;

        summaryItems.innerHTML = '';

        cartItems.querySelectorAll('.cart-item').forEach((item) => {
            const data = state[item.dataset.id];

            if (data.stock <= 0 || data.qty > data.stock) {
                hasStockIssue = true;
            }

            // Item yang sudah tidak tersedia tidak dihitung ke total pembayaran
            if (data.stock <= 0) return;

            const itemTotal = Number(item.dataset.price) * data.qty;
            subtotal += itemTotal;

            const name = item.querySelector('.item-name').textContent;
            const row = document.createElement('li');
            const label = document.createElement('span');
            const value = document.createElement('strong');
            row.className = 'summary-row';
            label.className = 'summary-label';
            value.className = 'summary-value';
            label.textContent = data.qty > 1 ? name + ' × ' + data.qty : name;
            value.textContent = formatRupiah(itemTotal);
            row.append(label, value);
            summaryItems.append(row);

            const writtenCards = data.cards.filter((card) => card.message.trim() !== '');
            giftCardCount += writtenCards.length;
        });

        const giftCardTotal = giftCardCount * GIFT_CARD_PRICE;
        const formattedGrandTotal = formatRupiah(subtotal + giftCardTotal).toUpperCase();

        summarySubtotal.textContent = formatRupiah(subtotal);
        summaryGiftLabel.textContent = 'Kartu Ucapan × ' + giftCardCount;
        summaryGiftTotal.textContent = formatRupiah(giftCardTotal);
        summaryTotal.textContent = formattedGrandTotal;

        if (mobileSummaryTotal) {
            mobileSummaryTotal.textContent = formattedGrandTotal;
        }

        const isButtonDisabled = hasStockIssue || subtotal === 0;
        if (payButton) payButton.classList.toggle('is-disabled', isButtonDisabled);
        if (mobilePayButton) mobilePayButton.classList.toggle('is-disabled', isButtonDisabled);
    }

    function renderAll() {
        cartItems.querySelectorAll('.cart-item').forEach(renderItem);
        updateSummary();
        saveState(state);
        toggleEmptyCartState();
    }

    function goToCardPage(productId, cardId) {
        saveState(state);
        let url = cardPageUrl + '?produk=' + encodeURIComponent(productId);
        if (cardId) url += '&kartu=' + encodeURIComponent(cardId);
        window.location.href = url;
    }

    cartItems.addEventListener('click', (event) => {
        const item = event.target.closest('.cart-item');
        if (!item) return;

        const id = item.dataset.id;
        const data = state[id];

        if (event.target.closest('.quantity-plus')) {
            data.qty += 1;
        } else if (event.target.closest('.quantity-minus')) {
            if (data.qty <= 1 || data.qty - 1 < data.cards.length) return;
            data.qty -= 1;
        } else if (event.target.closest('.delete-item')) {
            item.remove();
            delete state[id];
            updateSummary();
            saveState(state);
            toggleEmptyCartState();
            return;
        } else if (event.target.closest('.add-card-button')) {
            goToCardPage(id);
            return;
        } else if (event.target.closest('.edit-card-button')) {
            const row = event.target.closest('.gift-card-row');
            goToCardPage(id, row.dataset.cardId);
            return;
        } else if (event.target.closest('.remove-card-button')) {
            const row = event.target.closest('.gift-card-row');
            data.cards = data.cards.filter((card) => card.id !== row.dataset.cardId);
        } else {
            return;
        }

        renderItem(item);
        updateSummary();
        saveState(state);
    });

    cartItems.addEventListener('change', (event) => {
        if (!event.target.classList.contains('same-card-checkbox')) return;

        const item = event.target.closest('.cart-item');
        state[item.dataset.id].sameCard = event.target.checked;

        renderItem(item);
        updateSummary();
        saveState(state);
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) window.location.reload();
    });

    const deliveryOptions = document.querySelectorAll('.delivery-option');
    const deliveryOnlyFields = document.querySelectorAll('.delivery-only');
    const dateLabel = document.getElementById('delivery-date-label');
    const timeLabel = document.getElementById('delivery-time-label');

    function setDeliveryMethod(method) {
        const isDelivery = method === 'delivery';

        deliveryOptions.forEach((option) => {
            const radio = option.querySelector('input');
            option.classList.toggle('selected', radio.value === method);
        });

        deliveryOnlyFields.forEach((field) => {
            field.classList.toggle('is-hidden', !isDelivery);
        });

        dateLabel.textContent = isDelivery ? 'TANGGAL DIANTAR' : 'TANGGAL DIAMBIL';
        timeLabel.textContent = isDelivery ? 'JAM DIANTAR' : 'JAM DIAMBIL';
        summaryShipping.textContent = isDelivery ? 'Isi Alamat Dahulu' : 'Gratis';
    }

    document.querySelectorAll('input[name="delivery-method"]').forEach((radio) => {
        radio.addEventListener('change', () => setDeliveryMethod(radio.value));
    });

    const dateInput = document.getElementById('delivery-date');
    if (dateInput) {
        const today = new Date();
        today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
        dateInput.min = today.toISOString().split('T')[0];
    }

    renderAll();
});