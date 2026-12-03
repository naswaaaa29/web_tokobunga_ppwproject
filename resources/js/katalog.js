const cards = Array.from(document.querySelectorAll('.bouquet-card'));
const paginationBar = document.getElementById('pagination-bar');
const countText = document.getElementById('katalog-count');
const searchInput = document.getElementById('search-bouquet');
const sortSelect = document.getElementById('sort-bouquet');
const categoryTabs = document.querySelectorAll('.category-tab');

const itemsPerPage = 8;
let currentPage = 1;
let activeCategory = 'semua';

function renderKatalog() {
    const keyword = searchInput.value.trim().toLowerCase();

    //filter bedasar kategori
    let filtered = cards.filter((card) => {
        const matchCat = activeCategory === 'semua' || card.dataset.category === activeCategory;
        const matchText = card.dataset.name.includes(keyword) || card.dataset.desc.includes(keyword);
        return matchCat && matchText;
    });

    // urutkan harga terendah/tertinggi
    if (sortSelect.value === 'price-asc') {
        filtered.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
    } else if (sortSelect.value === 'price-desc') {
        filtered.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
    }

    const listContainer = document.getElementById('bouquet-list');
    filtered.forEach((card) => listContainer.appendChild(card));

    //hitung halaman pagination
    const totalItems = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
    if (currentPage > totalPages) currentPage = 1;

    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;

    //menampilkan kartu aktif
    cards.forEach((card) => (card.style.display = 'none'));
    const visibleCards = filtered.slice(start, end);
    visibleCards.forEach((card) => (card.style.display = 'flex'));

    //buat teks munculkan x dari y bunga
    countText.textContent = `Menampilkan ${visibleCards.length} dari ${totalItems} buket`;

    paginationBar.innerHTML = '';

    const prevBtn = document.createElement('button');
    prevBtn.className = 'page-btn';
    prevBtn.innerHTML = '&lsaquo;';
    prevBtn.disabled = currentPage === 1;
    prevBtn.addEventListener('click', () => {
        currentPage--;
        renderKatalog();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    paginationBar.appendChild(prevBtn);

    for (let i = 1; i <= totalPages; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
        pageBtn.textContent = i;
        pageBtn.addEventListener('click', () => {
            currentPage = i;
            renderKatalog();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        paginationBar.appendChild(pageBtn);
    }

    const nextBtn = document.createElement('button');
    nextBtn.className = 'page-btn';
    nextBtn.innerHTML = '&rsaquo;';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.addEventListener('click', () => {
        currentPage++;
        renderKatalog();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    paginationBar.appendChild(nextBtn);
}

// buat tab kategori
categoryTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        categoryTabs.forEach((t) => t.classList.remove('active'));
        tab.classList.add('active');
        activeCategory = tab.dataset.category;
        currentPage = 1;
        renderKatalog();
    });
});

// buat nyari 
searchInput.addEventListener('input', () => {
    currentPage = 1;
    renderKatalog();
});

sortSelect.addEventListener('change', () => {
    currentPage = 1;
    renderKatalog();
});

//buat tombol + -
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

renderKatalog();