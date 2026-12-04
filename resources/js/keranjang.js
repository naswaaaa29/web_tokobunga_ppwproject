// Halaman Keranjang & Pemesanan
// Hanya sisi tampilan: jumlah, hapus item, hitung total, pilihan delivery/pickup.
// Semua angka berasal dari data dummy di HTML (atribut data-price).

const GIFT_CARD_PRICE = 5000;

function formatRupiah(angka) {
    return 'Rp. ' + angka.toLocaleString('id-ID');
}

document.addEventListener('DOMContentLoaded', () => {
    const cartItems = document.querySelector('.cart-items');
    if (!cartItems) return;

    const summaryItems = document.querySelector('.summary-items');
    const summarySubtotal = document.querySelector('.summary-subtotal');
    const summaryGiftLabel = document.querySelector('.summary-gift-label');
    const summaryGiftTotal = document.querySelector('.summary-gift-total');
    const summaryShipping = document.querySelector('.summary-shipping');
    const summaryTotal = document.querySelector('.summary-total');

    // ---------- Hitung ulang semua angka ----------
    function updateTotals() {
        let subtotal = 0;
        summaryItems.innerHTML = '';

        cartItems.querySelectorAll('.cart-item').forEach((item) => {
            const price = Number(item.dataset.price);
            const quantity = Number(item.querySelector('.quantity-number').textContent);
            const itemTotal = price * quantity;
            subtotal += itemTotal;

            item.querySelector('.item-total').textContent = formatRupiah(itemTotal);

            const name = item.querySelector('.item-name').textContent;
            const row = document.createElement('li');
            const label = document.createElement('span');
            const value = document.createElement('strong');
            row.className = 'summary-row';
            label.className = 'summary-label';
            value.className = 'summary-value';
            label.textContent = quantity > 1 ? name + ' × ' + quantity : name;
            value.textContent = formatRupiah(itemTotal);
            row.append(label, value);
            summaryItems.append(row);
        });

        // Biaya kartu ucapan = jumlah kartu yang sudah terisi × harga kartu
        const giftCardCount = cartItems.querySelectorAll('.gift-card-filled').length;
        const giftCardTotal = giftCardCount * GIFT_CARD_PRICE;

        summarySubtotal.textContent = formatRupiah(subtotal);
        summaryGiftLabel.textContent = 'Kartu Ucapan × ' + giftCardCount;
        summaryGiftTotal.textContent = formatRupiah(giftCardTotal);
        summaryTotal.textContent = formatRupiah(subtotal + giftCardTotal).toUpperCase();
    }

    // ---------- Tombol tambah, kurang, dan hapus ----------
    cartItems.addEventListener('click', (event) => {
        const item = event.target.closest('.cart-item');
        if (!item) return;

        const quantityNumber = item.querySelector('.quantity-number');
        let quantity = Number(quantityNumber.textContent);

        if (event.target.closest('.quantity-plus')) {
            quantity += 1;
        } else if (event.target.closest('.quantity-minus')) {
            quantity = Math.max(1, quantity - 1);
        } else if (event.target.closest('.delete-item')) {
            // Ikut hapus garis pemisah supaya tidak tersisa dobel
            const before = item.previousElementSibling;
            const after = item.nextElementSibling;
            if (before && before.classList.contains('item-divider')) {
                before.remove();
            } else if (after && after.classList.contains('item-divider')) {
                after.remove();
            }
            item.remove();
            updateTotals();
            return;
        } else {
            return;
        }

        quantityNumber.textContent = quantity;
        updateTotals();
    });

    // ---------- Pilihan delivery / pickup ----------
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

        // Alamat dan catatan kurir hanya dibutuhkan untuk delivery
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

    // ---------- Tanggal paling awal adalah hari ini ----------
    const dateInput = document.getElementById('delivery-date');
    if (dateInput) {
        const today = new Date();
        today.setMinutes(today.getMinutes() - today.getTimezoneOffset());
        dateInput.min = today.toISOString().split('T')[0];
    }

    updateTotals();
});