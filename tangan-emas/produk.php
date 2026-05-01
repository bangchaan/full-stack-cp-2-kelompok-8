<?php
// =============================================
// produk.php — Katalog Produk (PHP + MySQL + JS)
// =============================================
require_once 'config.php';
$activePage = 'produk';
$pageTitle  = 'Produk';

// ─── Ambil semua produk dari DB ───────────
$produk_list = [];
$res = $conn->query("SELECT * FROM produk ORDER BY id");
while ($row = $res->fetch_assoc()) $produk_list[] = $row;

// ─── Ambil semua kategori unik ────────────
$kategori_list = [];
$res2 = $conn->query("SELECT DISTINCT kategori FROM produk ORDER BY kategori");
while ($row = $res2->fetch_assoc()) $kategori_list[] = $row['kategori'];
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .page-hero{background:linear-gradient(135deg,var(--earth) 0%,var(--dark) 100%)}
  .filter-bar{background:#fff;padding:1.2rem 5%;display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;border-bottom:1px solid var(--warm);position:sticky;top:68px;z-index:100}
  .filter-label{font-size:.8rem;letter-spacing:1px;text-transform:uppercase;color:var(--earth);font-weight:500;margin-right:.5rem}
  .no-result{text-align:center;padding:4rem 0;color:#9a7a65;font-size:1rem}
  .no-result span{font-size:2.5rem;display:block;margin-bottom:.8rem}
  .prod-count{font-size:.82rem;color:var(--earth);margin-bottom:1.5rem;font-weight:500}
</style>

<div class="page-hero" style="padding:5rem 5% 4rem;text-align:center">
  <div class="section-label">✦ Koleksi Kami</div>
  <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);color:var(--cream);margin-bottom:.8rem">Katalog Produk</h1>
  <p style="color:var(--warm);font-size:1rem;font-weight:300;max-width:500px;margin:0 auto;line-height:1.7">Temukan kerajinan tangan autentik pilihan, dibuat oleh tangan-tangan terampil pengrajin Nusantara.</p>
</div>

<!-- FILTER BAR (JS interaktif, no reload) -->
<div class="filter-bar">
  <!-- SEARCH REAL-TIME (DOM Event: input) -->
  <input type="text" id="searchInput" class="search-input"
    placeholder="🔍 Cari produk..." autocomplete="off"
    style="max-width:260px">

  <span class="filter-label">Kategori:</span>
  <button class="filter-btn active" data-kategori="semua">Semua</button>
  <?php foreach ($kategori_list as $kat): ?>
    <button class="filter-btn" data-kategori="<?= e(strtolower($kat)) ?>"><?= e($kat) ?></button>
  <?php endforeach; ?>
</div>

<section>
  <!-- Counter hasil -->
  <div class="prod-count" id="prodCount">
    Menampilkan <strong><?= count($produk_list) ?></strong> produk
  </div>

  <!-- Grid produk — dirender dari PHP, difilter oleh JS -->
  <div class="cards-flex" id="produkGrid">
    <?php foreach ($produk_list as $p): ?>
    <div class="card"
      data-nama="<?= e(strtolower($p['nama'])) ?>"
      data-deskripsi="<?= e(strtolower($p['deskripsi'])) ?>"
      data-kategori="<?= e(strtolower($p['kategori'])) ?>">

      <div class="card-img-wrap">
        <img class="card-img" src="<?= e($p['gambar_url']) ?>" alt="<?= e($p['nama']) ?>" loading="lazy">
        <?php if ($p['badge']): ?>
          <span class="card-badge"><?= e($p['badge']) ?></span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <div class="card-tag"><?= e($p['kategori']) ?></div>
        <div class="card-title"><?= e($p['nama']) ?></div>
        <div class="card-desc"><?= e($p['deskripsi']) ?></div>
        <div style="display:flex;align-items:center;gap:.4rem;margin-top:.6rem;font-size:.78rem;color:var(--sage)">
          <span>📦 Stok: <?= (int)$p['stok'] ?></span>
        </div>
        <div class="card-footer">
          <div class="card-price"><?= rupiah($p['harga']) ?></div>
          <div style="display:flex;gap:.4rem">
            <a href="detail.php?slug=<?= e($p['slug']) ?>" class="card-btn">Lihat Detail</a>
            <button class="fav-btn"
              data-fav-slug="<?= e($p['slug']) ?>"
              data-fav-nama="<?= e($p['nama']) ?>">♡ Favorit</button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Pesan tidak ada hasil -->
  <div class="no-result" id="noResult" style="display:none">
    <span>🔍</span>
    Produk tidak ditemukan.<br>Coba kata kunci atau kategori lain.
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// ─────────────────────────────────────────────
// JS CLIENT-SIDE: Pencarian Real-Time + Filter Kategori
// Menggunakan Event Listener (input, click)
// ─────────────────────────────────────────────

const searchInput  = document.getElementById('searchInput');
const produkGrid   = document.getElementById('produkGrid');
const noResult     = document.getElementById('noResult');
const prodCount    = document.getElementById('prodCount');
const filterBtns   = document.querySelectorAll('[data-kategori]');

let activeKategori = 'semua';
let searchQuery    = '';

// Event: real-time search saat user mengetik
searchInput.addEventListener('input', function () {
  searchQuery = this.value.toLowerCase().trim();
  filterCards();
});

// Event: klik tombol filter kategori
filterBtns.forEach(btn => {
  btn.addEventListener('click', function () {
    filterBtns.forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    activeKategori = this.dataset.kategori;
    filterCards();
  });
});

function filterCards() {
  const cards  = produkGrid.querySelectorAll('.card');
  let visible  = 0;

  cards.forEach(card => {
    const nama      = card.dataset.nama      || '';
    const deskripsi = card.dataset.deskripsi || '';
    const kategori  = card.dataset.kategori  || '';

    const matchSearch   = !searchQuery || nama.includes(searchQuery) || deskripsi.includes(searchQuery);
    const matchKategori = activeKategori === 'semua' || kategori === activeKategori;

    if (matchSearch && matchKategori) {
      card.style.display = '';
      visible++;
    } else {
      card.style.display = 'none';
    }
  });

  // Update counter
  prodCount.innerHTML = `Menampilkan <strong>${visible}</strong> produk`;

  // Tampilkan/sembunyikan pesan tidak ada hasil
  noResult.style.display = visible === 0 ? '' : 'none';
}
</script>
