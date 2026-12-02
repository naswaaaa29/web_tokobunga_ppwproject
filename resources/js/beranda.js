function updateQtyState(control) {
    const card = control.closest('.produk-card');
    const nilaiEl = control.querySelector('.qty-nilai');
    const btnMinus = control.querySelector('.minus');
    const btnPlus = control.querySelector('.plus');

    //Jika stok habis
    if (card && card.classList.contains('stok-habis')) {
        nilaiEl.textContent = 0;
        btnMinus.disabled = true;
        btnPlus.disabled = true;
        return;
    }

    const min = parseInt(control.dataset.min) || 1;
    const max = parseInt(control.dataset.max) || 10;
    const jumlah = parseInt(nilaiEl.textContent) || min;

    btnMinus.disabled = jumlah <= min;
    btnPlus.disabled = jumlah >= max;
}

//status tombol saat halaman pertama kali dimuat
document.querySelectorAll('.qty-control').forEach(updateQtyState);

//Buat klik + dan - nya
document.addEventListener('click', (e) => {
    const btnPlus = e.target.closest('.plus');
    const btnMinus = e.target.closest('.minus');

    if (!btnPlus && !btnMinus) return;

    const control = e.target.closest('.qty-control');
    const min = parseInt(control.dataset.min) || 1;
    const max = parseInt(control.dataset.max) || 10;
    const nilaiEl = control.querySelector('.qty-nilai');
    let jumlah = parseInt(nilaiEl.textContent) || min;

    if (btnPlus && jumlah < max) {
        nilaiEl.textContent = jumlah + 1;
    } else if (btnMinus && jumlah > min) {
        nilaiEl.textContent = jumlah - 1;
    }

    updateQtyState(control);
});

//untuk faq
document.addEventListener('click', (e) => {
    const questionBtn = e.target.closest('.faq-question');
    if (!questionBtn) return;

    const currentItem = questionBtn.closest('.faq-item');
    currentItem.classList.toggle('open');
});