<?php
// =============================================
// detail.php — Halaman Detail Produk
// Mengambil data dari DB berdasarkan ?slug=...
// =============================================
require_once 'config.php';
$activePage = 'produk';

// ─── Ambil & sanitasi slug dari URL ───────
$slug = isset($_GET['slug']) ? $conn->real_escape_string(trim($_GET['slug'])) : '';

if (!$slug) {
    header('Location: produk.php');
    exit;
}

// ─── Query produk berdasarkan slug ────────
$stmt = $conn->prepare("SELECT * FROM produk WHERE slug = ? LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produk) {
    // Produk tidak ditemukan
    $pageTitle = 'Produk Tidak Ditemukan';
    include 'includes/navbar.php';
    echo '<section style="text-align:center;padding:8rem 5%">
            <div style="font-size:3rem;margin-bottom:1rem">😔</div>
            <h2 style="font-family:\'Playfair Display\',serif;font-size:1.8rem;color:var(--dark);margin-bottom:.8rem">Produk Tidak Ditemukan</h2>
            <p style="color:#6b4c38;margin-bottom:2rem">Slug "<strong>' . e($slug) . '</strong>" tidak cocok dengan produk apapun di database.</p>
            <a href="produk.php" style="background:var(--terracotta);color:#fff;padding:.8rem 1.8rem;text-decoration:none;border-radius:2px;font-size:.88rem;letter-spacing:1px;text-transform:uppercase">← Kembali ke Produk</a>
          </section>';
    include 'includes/footer.php';
    exit;
}

$pageTitle = $produk['nama'];

// ─── Ambil produk terkait (kategori sama) ─
$related = [];
$stmt2 = $conn->prepare("SELECT * FROM produk WHERE kategori = ? AND slug != ? LIMIT 3");
$stmt2->bind_param('ss', $produk['kategori'], $produk['slug']);
$stmt2->execute();
$res2 = $stmt2->get_result();
while ($r = $res2->fetch_assoc()) $related[] = $r;
$stmt2->close();
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .detail-hero{background:linear-gradient(135deg,var(--dark) 0%,#3a1a08 100%);padding:3rem 5%;display:flex;gap:4rem;align-items:center;flex-wrap:wrap}
  .detail-img-wrap{flex:1;min-width:280px;max-width:500px;border-radius:4px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.4)}
  .detail-img{width:100%;display:block;aspect-ratio:4/3;object-fit:cover}
  .detail-info{flex:1;min-width:260px;color:var(--cream)}
  .detail-back{display:inline-flex;align-items:center;gap:.4rem;color:var(--warm);text-decoration:none;font-size:.8rem;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:1.5rem;opacity:.7;transition:opacity .2s}
  .detail-back:hover{opacity:1;color:var(--gold)}
  .detail-badge{display:inline-block;background:var(--terracotta);color:#fff;font-size:.65rem;letter-spacing:2px;text-transform:uppercase;padding:.25rem .8rem;border-radius:2px;margin-bottom:.8rem}
  .detail-kategori{font-size:.72rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:.5rem}
  .detail-title{font-family:'Playfair Display',serif;font-size:clamp(1.6rem,3.5vw,2.4rem);line-height:1.2;margin-bottom:1rem}
  .detail-harga{font-size:1.8rem;font-weight:500;color:var(--gold);margin-bottom:1.5rem}
  .detail-deskripsi{color:var(--warm);font-size:.95rem;line-height:1.8;margin-bottom:2rem;font-weight:300}
  .detail-meta{display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem}
  .meta-badge{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:var(--warm);padding:.4rem .9rem;border-radius:2px;font-size:.78rem}
  .detail-actions{display:flex;gap:.8rem;flex-wrap:wrap}
  .btn-pesan{background:var(--terracotta);color:#fff;border:none;padding:.9rem 2rem;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:500;letter-spacing:1px;text-transform:uppercase;border-radius:2px;cursor:pointer;transition:background .3s,transform .2s;text-decoration:none;display:inline-block}
  .btn-pesan:hover{background:var(--earth);transform:translateY(-2px)}
  .btn-wa{background:transparent;border:1.5px solid rgba(255,255,255,.3);color:var(--cream);padding:.9rem 1.5rem;font-family:'DM Sans',sans-serif;font-size:.88rem;letter-spacing:1px;text-transform:uppercase;border-radius:2px;cursor:pointer;transition:all .3s;text-decoration:none;display:inline-block}
  .btn-wa:hover{border-color:var(--gold);color:var(--gold)}

  /* Detail konten */
  .detail-content{padding:4rem 5%;max-width:900px;margin:0 auto}
  .detail-section-title{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);margin-bottom:1rem;padding-bottom:.5rem;border-bottom:2px solid var(--warm)}
  .detail-text{color:#5c3e2e;line-height:1.9;font-size:.95rem;font-weight:300;white-space:pre-line}

  /* Produk terkait */
  .related-section{background:var(--warm);padding:4rem 5%}
  .related-section .section-label{color:var(--terracotta)}

  /* Breadcrumb */
  .breadcrumb{padding:1rem 5%;font-size:.78rem;color:#9a7a65;background:#fff;border-bottom:1px solid var(--warm)}
  .breadcrumb a{color:var(--earth);text-decoration:none}
  .breadcrumb a:hover{color:var(--terracotta)}
  .breadcrumb span{margin:0 .4rem;opacity:.5}

  @media(max-width:700px){
    .detail-hero{flex-direction:column;gap:2rem}
    .detail-img-wrap{max-width:100%}
    .card{width:90%;margin:0 auto}
    .cards-flex{flex-direction:column;align-items:center}
  }
</style>

<!-- BREADCRUMB -->
<div class="breadcrumb">
  <a href="index.php">Beranda</a>
  <span>›</span>
  <a href="produk.php">Produk</a>
  <span>›</span>
  <?= e($produk['nama']) ?>
</div>

<!-- HERO DETAIL -->
<div class="detail-hero">
  <div class="detail-img-wrap">
    <img class="detail-img" src="<?= e($produk['gambar_url']) ?>" alt="<?= e($produk['nama']) ?>">
  </div>

  <div class="detail-info">
    <a href="produk.php" class="detail-back">← Kembali ke Produk</a>

    <?php if ($produk['badge']): ?>
      <div><span class="detail-badge"><?= e($produk['badge']) ?></span></div>
    <?php endif; ?>

    <div class="detail-kategori">✦ <?= e($produk['kategori']) ?></div>
    <h1 class="detail-title"><?= e($produk['nama']) ?></h1>
    <div class="detail-harga"><?= rupiah($produk['harga']) ?></div>
    <p class="detail-deskripsi"><?= e($produk['deskripsi']) ?></p>

    <div class="detail-meta">
      <span class="meta-badge">📦 Stok: <?= (int)$produk['stok'] ?></span>
      <span class="meta-badge">🏷️ <?= e($produk['kategori']) ?></span>
      <span class="meta-badge">🤲 Handmade</span>
    </div>

    <div class="detail-actions">
      <a href="kontak.php" class="btn-pesan">🛒 Pesan Sekarang</a>
      <a href="https://wa.me/6281234567890?text=Halo, saya ingin memesan <?= urlencode($produk['nama']) ?>" class="btn-wa" target="_blank">💬 WhatsApp</a>
      <button class="fav-btn"
        data-fav-slug="<?= e($produk['slug']) ?>"
        data-fav-nama="<?= e($produk['nama']) ?>"
        style="padding:.8rem 1.2rem;font-size:.85rem">♡ Favorit</button>
    </div>
  </div>
</div>

<!-- DESKRIPSI LENGKAP -->
<div class="detail-content">
  <div class="detail-section-title">📋 Deskripsi Lengkap</div>
  <p class="detail-text"><?= e($produk['detail'] ?: $produk['deskripsi']) ?></p>

  <br><br>
  <!-- REVIEW SECTION (JS DOM) -->
  <div class="detail-section-title">⭐ Tulis Ulasan</div>
  <div id="reviewForm" style="margin-top:1rem">
    <div style="display:flex;gap:.8rem;margin-bottom:1rem">
      <input type="text" id="reviewNama" class="search-input" placeholder="Nama Anda" style="max-width:200px">
      <div id="starRating" style="display:flex;gap:.3rem;align-items:center">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <span class="star" data-val="<?= $i ?>" style="font-size:1.5rem;cursor:pointer;color:#ccc;transition:color .2s">★</span>
        <?php endfor; ?>
      </div>
    </div>
    <textarea id="reviewText" rows="3" placeholder="Bagikan pengalaman Anda..." style="width:100%;max-width:580px;border:1.5px solid var(--warm);border-radius:2px;padding:.7rem 1rem;font-family:'DM Sans',sans-serif;font-size:.9rem;outline:none;resize:vertical;margin-bottom:.8rem"></textarea>
    <button onclick="submitReview()" class="btn-pesan" style="background:var(--dark)">Kirim Ulasan</button>
  </div>

  <!-- Tampilkan ulasan dari LocalStorage -->
  <div id="reviewList" style="margin-top:2rem"></div>
</div>

<!-- PRODUK TERKAIT -->
<?php if (!empty($related)): ?>
<div class="related-section">
  <div class="section-label">✦ Kategori yang Sama</div>
  <h2 class="section-title">Produk Terkait</h2>
  <div class="cards-flex">
    <?php foreach ($related as $r): ?>
    <div class="card">
      <div class="card-img-wrap">
        <img class="card-img" src="<?= e($r['gambar_url']) ?>" alt="<?= e($r['nama']) ?>" loading="lazy">
        <?php if ($r['badge']): ?>
          <span class="card-badge"><?= e($r['badge']) ?></span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <div class="card-tag"><?= e($r['kategori']) ?></div>
        <div class="card-title"><?= e($r['nama']) ?></div>
        <div class="card-desc"><?= e($r['deskripsi']) ?></div>
        <div class="card-footer">
          <div class="card-price"><?= rupiah($r['harga']) ?></div>
          <a href="detail.php?slug=<?= e($r['slug']) ?>" class="card-btn">Lihat Detail</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

<script>
// ─────────────────────────────────────────────
// JS: Star Rating (DOM Events)
// ─────────────────────────────────────────────
const PRODUK_SLUG = '<?= e($produk['slug']) ?>';
let selectedStar = 0;

document.querySelectorAll('.star').forEach(star => {
  // Hover effect
  star.addEventListener('mouseover', function () {
    const val = parseInt(this.dataset.val);
    document.querySelectorAll('.star').forEach((s, i) => {
      s.style.color = i < val ? '#D4A853' : '#ccc';
    });
  });
  star.addEventListener('mouseout', function () {
    document.querySelectorAll('.star').forEach((s, i) => {
      s.style.color = i < selectedStar ? '#D4A853' : '#ccc';
    });
  });
  // Click: pilih bintang
  star.addEventListener('click', function () {
    selectedStar = parseInt(this.dataset.val);
    document.querySelectorAll('.star').forEach((s, i) => {
      s.style.color = i < selectedStar ? '#D4A853' : '#ccc';
    });
  });
});

// ─────────────────────────────────────────────
// JS + LocalStorage: Simpan & Tampilkan Ulasan
// ─────────────────────────────────────────────
const REVIEW_KEY = 'review_' + PRODUK_SLUG;

function getReviews() {
  return JSON.parse(localStorage.getItem(REVIEW_KEY) || '[]');
}

function submitReview() {
  const nama  = document.getElementById('reviewNama').value.trim();
  const teks  = document.getElementById('reviewText').value.trim();
  const stars = selectedStar;

  if (!nama)  { showToast('⚠️ Mohon isi nama Anda'); return; }
  if (!teks)  { showToast('⚠️ Mohon isi ulasan Anda'); return; }
  if (!stars) { showToast('⚠️ Berikan bintang dulu ya!'); return; }

  const review = {
    nama, teks, stars,
    tanggal: new Date().toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' })
  };

  const reviews = getReviews();
  reviews.unshift(review);
  localStorage.setItem(REVIEW_KEY, JSON.stringify(reviews));

  // Reset form
  document.getElementById('reviewNama').value = '';
  document.getElementById('reviewText').value = '';
  selectedStar = 0;
  document.querySelectorAll('.star').forEach(s => s.style.color = '#ccc');

  showToast('✅ Ulasan berhasil disimpan!');
  renderReviews();
}

function renderReviews() {
  const reviews = getReviews();
  const list = document.getElementById('reviewList');
  if (reviews.length === 0) { list.innerHTML = ''; return; }

  list.innerHTML = `
    <div style="font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--dark);margin-bottom:1rem;padding-bottom:.5rem;border-bottom:2px solid var(--warm)">
      💬 Ulasan Pembeli (${reviews.length})
    </div>
    ${reviews.map(r => `
      <div style="background:#fff;border-radius:4px;padding:1.2rem 1.4rem;margin-bottom:.8rem;box-shadow:0 2px 10px rgba(44,26,14,.06);border-left:3px solid var(--terracotta)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem">
          <strong style="color:var(--dark);font-size:.9rem">${r.nama}</strong>
          <span style="font-size:.75rem;color:#9a7a65">${r.tanggal}</span>
        </div>
        <div style="color:#D4A853;font-size:1rem;margin-bottom:.4rem">${'★'.repeat(r.stars)}${'☆'.repeat(5-r.stars)}</div>
        <p style="font-size:.88rem;color:#5c3e2e;line-height:1.7;font-weight:300">${r.teks}</p>
      </div>
    `).join('')}`;
}

document.addEventListener('DOMContentLoaded', renderReviews);
</script>
