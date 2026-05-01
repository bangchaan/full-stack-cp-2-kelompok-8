<?php
// =============================================
// index.php — Beranda (data dari MySQL)
// =============================================
require_once 'config.php';
$activePage = 'beranda';
$pageTitle  = 'Beranda';

// ─── Ambil 4 produk unggulan ──────────────
$produk_list = [];
$res = $conn->query("SELECT * FROM produk ORDER BY id LIMIT 4");
while ($row = $res->fetch_assoc()) $produk_list[] = $row;

// ─── Ambil testimoni ──────────────────────
$testi_list = [];
$res2 = $conn->query("SELECT * FROM testimoni ORDER BY id");
while ($row = $res2->fetch_assoc()) $testi_list[] = $row;
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .hero{min-height:88vh;background:linear-gradient(145deg,var(--dark) 0%,#4a2c1a 55%,var(--earth) 100%);display:flex;align-items:center;justify-content:center;text-align:center;padding:4rem 5%;position:relative;overflow:hidden}
  .hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23D4A853' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")}
  .hero-content{position:relative;z-index:1;max-width:700px}
  .hero-badge{display:inline-block;background:rgba(212,168,83,.15);border:1px solid var(--gold);color:var(--gold);font-size:.75rem;letter-spacing:3px;text-transform:uppercase;padding:.4rem 1.2rem;border-radius:2px;margin-bottom:1.5rem}
  .hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.8rem,6vw,5rem);color:var(--cream);line-height:1.15;margin-bottom:1.2rem}
  .hero h1 em{color:var(--gold);font-style:italic}
  .hero p{color:var(--warm);font-size:1.1rem;line-height:1.75;margin-bottom:2.5rem;font-weight:300}
  .hero-btns{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap}
  .btn-primary{background:var(--terracotta);color:var(--cream);border:none;padding:.9rem 2.2rem;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:500;letter-spacing:1.2px;text-transform:uppercase;text-decoration:none;border-radius:2px;transition:background .3s,transform .2s;display:inline-block}
  .btn-primary:hover{background:var(--earth);transform:translateY(-2px)}
  .btn-outline{background:transparent;color:var(--cream);border:1.5px solid rgba(245,239,230,.4);padding:.9rem 2.2rem;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:500;letter-spacing:1.2px;text-transform:uppercase;text-decoration:none;border-radius:2px;transition:border-color .3s,color .3s,transform .2s;display:inline-block}
  .btn-outline:hover{border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}
  /* Keunggulan */
  .keunggulan{background:var(--dark)}
  .keunggulan .section-label{color:var(--gold)}
  .keunggulan .section-title{color:var(--cream)}
  .feat-cards{display:flex;flex-wrap:wrap;gap:1.5rem;margin-top:3rem}
  .feat-card{width:calc(50% - .75rem);border:1px solid rgba(212,168,83,.2);border-radius:4px;padding:2rem;transition:border-color .3s,transform .4s,background .3s}
  .feat-card:hover{border-color:var(--gold);background:rgba(212,168,83,.06);transform:translateY(-5px)}
  .feat-icon{font-size:2rem;margin-bottom:1rem}
  .feat-title{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--cream);margin-bottom:.5rem}
  .feat-desc{font-size:.85rem;color:var(--warm);line-height:1.7;font-weight:300}
  /* Testimoni */
  .testi-bg{background:var(--warm)}
  .testi-card{width:calc(50% - .75rem);background:var(--cream);border-radius:4px;padding:2rem;border-left:3px solid var(--terracotta);transition:transform .3s ease,box-shadow .3s ease}
  .testi-card:hover{transform:translateY(-6px);box-shadow:0 12px 36px rgba(44,26,14,.12)}
  .testi-text{font-family:'Playfair Display',serif;font-style:italic;font-size:1rem;color:var(--dark);line-height:1.7;margin-bottom:1.2rem}
  .testi-author{font-size:.82rem;font-weight:500;color:var(--terracotta);letter-spacing:1px}
  @media(max-width:700px){
    .feat-card,.testi-card{width:90%;margin:0 auto}
    .feat-cards,.testi-cards{flex-direction:column;align-items:center}
  }
</style>

<!-- HERO -->
<div class="hero">
  <div class="hero-content">
    <div class="hero-badge">✦ Kerajinan Tangan Nusantara ✦</div>
    <h1>Setiap Karya <em>Bercerita</em><br>dari Tangan ke Hati</h1>
    <p>Kerajinan tangan autentik dari pengrajin lokal Indonesia. Dibuat dengan penuh cinta, merawat tradisi, dan menghadirkan keindahan alam dalam setiap detailnya.</p>
    <div class="hero-btns">
      <a href="produk.php" class="btn-primary">Jelajahi Produk</a>
      <a href="pengrajin.php" class="btn-outline">Kenali Pengrajin</a>
    </div>
  </div>
</div>

<!-- PRODUK UNGGULAN (dari database) -->
<section>
  <div class="section-label">✦ Pilihan Terbaik</div>
  <h2 class="section-title">Produk Unggulan Kami</h2>
  <p class="section-desc">Setiap produk dibuat secara handmade dengan bahan-bahan alami pilihan dan teknik tradisional yang telah diwariskan turun-temurun.</p>

  <div class="cards-flex" id="produkGrid">
    <?php foreach ($produk_list as $p): ?>
    <div class="card">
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
        <div class="card-footer">
          <div class="card-price"><?= rupiah($p['harga']) ?></div>
          <div style="display:flex;gap:.4rem">
            <a href="detail.php?slug=<?= e($p['slug']) ?>" class="card-btn">Detail</a>
            <button class="fav-btn"
              data-fav-slug="<?= e($p['slug']) ?>"
              data-fav-nama="<?= e($p['nama']) ?>">♡ Favorit</button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- KEUNGGULAN -->
<section class="keunggulan">
  <div class="section-label">✦ Mengapa Kami</div>
  <h2 class="section-title">Komitmen Kualitas &amp; Budaya</h2>
  <p style="color:var(--warm);font-weight:300;max-width:500px;line-height:1.75">Kami hadir untuk menghubungkan kecantikan kerajinan lokal dengan dunia yang lebih luas.</p>
  <div class="feat-cards">
    <div class="feat-card"><div class="feat-icon">🌿</div><div class="feat-title">100% Bahan Alam</div><div class="feat-desc">Semua produk menggunakan bahan-bahan alami dan ramah lingkungan yang bersumber langsung dari alam Indonesia.</div></div>
    <div class="feat-card"><div class="feat-icon">🤝</div><div class="feat-title">Pemberdayaan Pengrajin</div><div class="feat-desc">Kami bermitra langsung dengan pengrajin lokal, memastikan upah adil dan keberlanjutan usaha mereka.</div></div>
    <div class="feat-card"><div class="feat-icon">🎨</div><div class="feat-title">Warisan Budaya</div><div class="feat-desc">Setiap motif dan teknik mencerminkan kekayaan budaya daerah asal, menjaga warisan leluhur tetap hidup.</div></div>
    <div class="feat-card"><div class="feat-icon">📦</div><div class="feat-title">Kemasan Ramah Lingkungan</div><div class="feat-desc">Produk dikemas dengan material daur ulang dan bisa dikompos, menjaga bumi tetap sehat.</div></div>
  </div>
</section>

<!-- TESTIMONI (dari database) -->
<section class="testi-bg">
  <div class="section-label">✦ Kata Mereka</div>
  <h2 class="section-title">Pelanggan yang Puas</h2>
  <p class="section-desc">Kepercayaan pelanggan adalah motivasi terbesar kami untuk terus berkarya.</p>
  <div class="cards-flex">
    <?php foreach ($testi_list as $t): ?>
    <div class="testi-card">
      <div class="testi-text">"<?= e($t['isi']) ?>"</div>
      <div class="testi-author">— <?= e($t['nama']) ?>, <?= e($t['kota']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- FAVORIT SAYA (JS + LocalStorage) -->
<section id="favSection" style="display:none">
  <div class="section-label">✦ Tersimpan</div>
  <h2 class="section-title">Favorit Saya</h2>
  <p class="section-desc">Produk yang Anda simpan tersedia di sini. Data tersimpan di browser Anda.</p>
  <div id="favList" class="cards-flex"></div>
  <button onclick="clearFavorit()" style="margin-top:1.5rem;background:transparent;border:1.5px solid var(--terracotta);color:var(--terracotta);padding:.5rem 1.2rem;border-radius:2px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:.8rem;letter-spacing:1px;text-transform:uppercase;transition:all .25s" onmouseover="this.style.background='var(--terracotta)';this.style.color='#fff'" onmouseout="this.style.background='transparent';this.style.color='var(--terracotta)'">🗑 Hapus Semua Favorit</button>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Data produk untuk LocalStorage favorit (ditampilkan tanpa reload)
const ALL_PRODUK = <?= json_encode(array_map(fn($p) => [
  'slug' => $p['slug'],
  'nama' => $p['nama'],
  'kategori' => $p['kategori'],
  'deskripsi' => $p['deskripsi'],
  'harga' => $p['harga'],
  'badge' => $p['badge'],
  'gambar_url' => $p['gambar_url'],
], $produk_list), JSON_UNESCAPED_UNICODE) ?>;

function renderFavSection() {
  const favs = getFavorit();
  const sec = document.getElementById('favSection');
  const list = document.getElementById('favList');

  if (favs.length === 0) { sec.style.display = 'none'; return; }
  sec.style.display = '';

  // Render card produk yang ada di favorit
  list.innerHTML = favs.map(slug => {
    const p = ALL_PRODUK.find(x => x.slug === slug);
    if (!p) return '';
    return `
      <div class="card">
        <div class="card-img-wrap">
          <img class="card-img" src="${p.gambar_url}" alt="${p.nama}" loading="lazy">
          ${p.badge ? `<span class="card-badge">${p.badge}</span>` : ''}
        </div>
        <div class="card-body">
          <div class="card-tag">${p.kategori}</div>
          <div class="card-title">${p.nama}</div>
          <div class="card-desc">${p.deskripsi}</div>
          <div class="card-footer">
            <div class="card-price">Rp ${Number(p.harga).toLocaleString('id-ID')}</div>
            <div style="display:flex;gap:.4rem">
              <a href="detail.php?slug=${p.slug}" class="card-btn">Detail</a>
              <button class="fav-btn saved" data-fav-slug="${p.slug}" data-fav-nama="${p.nama}">♥ Tersimpan</button>
            </div>
          </div>
        </div>
      </div>`;
  }).join('');
}

function clearFavorit() {
  localStorage.removeItem('tangan_emas_favorit');
  refreshFavButtons();
  refreshFavCounter();
  renderFavSection();
  showToast('🗑 Semua favorit dihapus');
}

// Override refreshFavButtons agar juga refresh fav section
const _origRefresh = refreshFavButtons;
function refreshFavButtons() {
  _origRefresh();
  renderFavSection();
}

document.addEventListener('DOMContentLoaded', renderFavSection);
</script>
