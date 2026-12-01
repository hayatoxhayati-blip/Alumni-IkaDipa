document.addEventListener('DOMContentLoaded', () => {
  // Konfirmasi aksi hapus
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || 'Yakin ingin melanjutkan?')) e.preventDefault();
    });
  });

  // Pencarian sisi klien
  document.querySelectorAll('[data-search]').forEach(input => {
    input.addEventListener('input', () => {
      const target = document.querySelector(input.dataset.search);
      if (!target) return;
      const q = input.value.toLowerCase();
      target.querySelectorAll('[data-search-item]').forEach(item => {
        item.hidden = !item.innerText.toLowerCase().includes(q);
      });
    });
  });

  // Menu mobile
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const buka = nav.classList.toggle('buka');
      toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
    });
  }

  // Dropdown "Tentang Kami" (klik / sentuh)
  document.querySelectorAll('.nav-item .sub-toggle').forEach(button => {
    button.addEventListener('click', e => {
      e.stopPropagation();
      const item = button.closest('.nav-item');
      const buka = item.classList.toggle('buka-sub');
      button.setAttribute('aria-expanded', buka ? 'true' : 'false');
      document.querySelectorAll('.nav-item').forEach(other => {
        if (other !== item) {
          other.classList.remove('buka-sub');
          const b = other.querySelector('.sub-toggle');
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
    });
  });

  // Tutup menu/dropdown saat klik di luar atau setelah memilih tautan
  document.addEventListener('click', e => {
    if (nav && toggle && !nav.contains(e.target) && !toggle.contains(e.target)) {
      nav.classList.remove('buka');
      toggle.setAttribute('aria-expanded', 'false');
    }
    document.querySelectorAll('.nav-item.buka-sub').forEach(item => {
      if (!item.contains(e.target)) {
        item.classList.remove('buka-sub');
        const b = item.querySelector('.sub-toggle');
        if (b) b.setAttribute('aria-expanded', 'false');
      }
    });
  });
  document.querySelectorAll('.main-nav a').forEach(link => {
    link.addEventListener('click', () => {
      if (nav) nav.classList.remove('buka');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    });
  });
});
