<?php // includes/footer.php ?>

<footer>
  <div class="logo">Tangan Emas</div>
  <div class="footer-links">
    <a href="index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="pengrajin.php">Pengrajin</a>
    <a href="galeri.php">Galeri</a>
    <a href="kontak.php">Kontak</a>
  </div>
  <p>© <?= date('Y') ?> Tangan Emas — UMKM Kerajinan Tangan Nusantara. Semua hak dilindungi.</p>
  <p style="margin-top:.3rem">Dibuat dengan ❤️ untuk mendukung pengrajin lokal Indonesia</p>
</footer>

<script>
// ─────────────────────────────────────────────
// GLOBAL JS — tersedia di semua halaman
// ─────────────────────────────────────────────

/* Hamburger menu toggle */
function toggleMenu() {
  document.getElementById('mobileMenu').classList.toggle('open');
}

/* Toast notification */
function showToast(msg, duration = 2800) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), duration);
}

// ─────────────────────────────────────────────
// LOCAL STORAGE — Favorit
// ─────────────────────────────────────────────
const FAV_KEY = 'tangan_emas_favorit';

function getFavorit() {
  return JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
}

function saveFavorit(arr) {
  localStorage.setItem(FAV_KEY, JSON.stringify(arr));
}

function isFavorit(slug) {
  return getFavorit().includes(slug);
}

function toggleFavorit(slug, nama) {
  let favs = getFavorit();
  if (favs.includes(slug)) {
    favs = favs.filter(s => s !== slug);
    showToast('💔 ' + nama + ' dihapus dari favorit');
  } else {
    favs.push(slug);
    showToast('❤️ ' + nama + ' disimpan ke favorit!');
  }
  saveFavorit(favs);
  refreshFavButtons();
  refreshFavCounter();
}

/* Update semua tombol favorit di halaman */
function refreshFavButtons() {
  document.querySelectorAll('[data-fav-slug]').forEach(btn => {
    const slug = btn.dataset.favSlug;
    if (isFavorit(slug)) {
      btn.classList.add('saved');
      btn.textContent = '♥ Tersimpan';
    } else {
      btn.classList.remove('saved');
      btn.textContent = '♡ Favorit';
    }
  });
}

/* Update counter favorit di nav (jika ada) */
function refreshFavCounter() {
  const el = document.getElementById('favCount');
  if (el) el.textContent = getFavorit().length;
}

/* Init saat halaman load */
document.addEventListener('DOMContentLoaded', () => {
  refreshFavButtons();
  refreshFavCounter();

  /* Event delegation untuk tombol favorit */
  document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-fav-slug]');
    if (btn) {
      e.preventDefault();
      e.stopPropagation();
      toggleFavorit(btn.dataset.favSlug, btn.dataset.favNama || 'Produk ini');
    }
  });
});
</script>
</body>
</html>
