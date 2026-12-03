document.addEventListener('DOMContentLoaded', () => {
  const userDropdown = document.getElementById('userDropdown');
  const userDropdownBtn = document.getElementById('userDropdownBtn');

  if (userDropdown && userDropdownBtn) {
    userDropdownBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = userDropdown.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
      if (!userDropdown.contains(e.target)) {
        userDropdown.classList.remove('open');
      }
    });
  }
});

function updateActiveNavHash() {
    const berandaLink = document.querySelector('.nav-link[href$="/beranda"]');
    const caraPesanLink = document.querySelector('.nav-link[href*="#cara-pesan"]');

    if (!berandaLink || !caraPesanLink) return;

    if (window.location.hash === '#cara-pesan') {
        berandaLink.classList.remove('active');
        caraPesanLink.classList.add('active');
    } else if (window.location.pathname.endsWith('/beranda')) {
        caraPesanLink.classList.remove('active');
        berandaLink.classList.add('active');
    }
}

window.addEventListener('DOMContentLoaded', updateActiveNavHash);

window.addEventListener('hashchange', updateActiveNavHash);

document.addEventListener('click', (e) => {
    const link = e.target.closest('.nav-link');
    if (!link) return;

    if (link.getAttribute('href').endsWith('/beranda') && window.location.hash === '#cara-pesan') {
        history.replaceState(null, '', window.location.pathname);
        updateActiveNavHash();
    }
});

const berandaLink = document.querySelector('.nav-link[href$="/beranda"]');
const caraPesanLink = document.querySelector('.nav-link[href*="#cara-pesan"]');
const caraPesanSection = document.getElementById('cara-pesan');

function syncNavByScroll() {
    if (!berandaLink || !caraPesanLink || !caraPesanSection) return;

    const rect = caraPesanSection.getBoundingClientRect();
    const inCaraPesan = rect.top <= window.innerHeight * 0.45 && rect.bottom >= 120;

    if (inCaraPesan) {
        berandaLink.classList.remove('active');
        caraPesanLink.classList.add('active');
    } else {
        caraPesanLink.classList.remove('active');
        berandaLink.classList.add('active');
    }
}

window.addEventListener('scroll', syncNavByScroll, { passive: true });
window.addEventListener('DOMContentLoaded', syncNavByScroll);
window.addEventListener('hashchange', syncNavByScroll);