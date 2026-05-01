<?php
// =============================================
// galeri.php — Galeri dari database
// =============================================
require_once 'config.php';
$activePage = 'galeri';
$pageTitle  = 'Galeri';

$galeri_list = [];
$res = $conn->query("SELECT * FROM galeri ORDER BY id");
while ($row = $res->fetch_assoc()) $galeri_list[] = $row;

// Ambil semua kategori galeri
$kat_galeri = [];
$res2 = $conn->query("SELECT DISTINCT kategori FROM galeri ORDER BY kategori");
while ($row = $res2->fetch_assoc()) $kat_galeri[] = $row['kategori'];
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .page-hero{background:linear-gradient(135deg,var(--earth) 0%,var(--dark) 60%,#1a0e06 100%)}
  .gallery-card{width:calc(50% - .6rem);border-radius:4px;overflow:hidden;position:relative;cursor:pointer;box-shadow:0 4px 18px rgba(44,26,14,.1);transition:transform .4s cubic-bezier(.25,.46,.45,.94),box-shadow .4s ease}
  .gallery-card:hover{transform:translateY(-8px) scale(1.02);box-shadow:0 18px 50px rgba(44,26,14,.22)}
  .gallery-card.tall{aspect-ratio:3/4}
  .gallery-card.wide{aspect-ratio:4/3}
  .gallery-img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s ease}
  .gallery-card:hover .gallery-img{transform:scale(1.08)}
  .gallery-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(44,26,14,.85) 0%,transparent 55%);opacity:0;transition:opacity .4s ease;display:flex;align-items:flex-end;padding:1.5rem}
  .gallery-card:hover .gallery-overlay{opacity:1}
  .gallery-tag{font-size:.65rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-bottom:.3rem}
  .gallery-title{font-family:'Playfair Display',serif;color:var(--cream);font-size:1.05rem}
  .filter-bar{background:#fff;padding:1.2rem 5%;display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;border-bottom:1px solid var(--warm)}
  @media(max-width:700px){
    .gallery-card{width:90%;margin:0 auto;aspect-ratio:4/3!important}
    .cards-flex{flex-direction:column;align-items:center}
    .gallery-overlay{opacity:1}
  }
</style>

<div class="page-hero" style="padding:5rem 5% 4rem;text-align:center">
  <div class="section-label">✦ Keindahan dalam Gambar</div>
  <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);color:var(--cream);margin-bottom:.8rem">Galeri Kerajinan</h1>
  <p style="color:var(--warm);font-size:1rem;font-weight:300;max-width:500px;margin:0 auto;line-height:1.7">Setiap foto menceritakan keindahan proses, detail, dan keunikan setiap karya kerajinan tangan Nusantara.</p>
</div>

<!-- Filter Galeri (JS) -->
<div class="filter-bar">
  <span style="font-size:.8rem;letter-spacing:1px;text-transform:uppercase;color:var(--earth);font-weight:500;margin-right:.5rem">Filter:</span>
  <button class="filter-btn active" data-kat="semua">Semua</button>
  <?php foreach ($kat_galeri as $k): ?>
    <button class="filter-btn" data-kat="<?= e(strtolower($k)) ?>"><?= e($k) ?></button>
  <?php endforeach; ?>
</div>

<section>
  <div class="section-label">✦ Koleksi Foto</div>
  <h2 class="section-title">Karya dalam Bingkai</h2>
  <p class="section-desc">Jelajahi keindahan kerajinan tangan kami — dari proses pembuatan hingga hasil akhir yang memukau.</p>

  <div class="cards-flex" id="galeriGrid" style="gap:1.2rem">
    <?php foreach ($galeri_list as $g): ?>
    <div class="gallery-card <?= e($g['ukuran']) ?>"
      data-kat="<?= e(strtolower($g['kategori'])) ?>">
      <img class="gallery-img" src="<?= e($g['gambar_url']) ?>" alt="<?= e($g['judul']) ?>" loading="lazy">
      <div class="gallery-overlay">
        <div>
          <div class="gallery-tag"><?= e($g['kategori']) ?></div>
          <div class="gallery-title"><?= e($g['judul']) ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Filter galeri (DOM Events: click)
document.querySelectorAll('[data-kat]').forEach(btn => {
  btn.addEventListener('click', function () {
    document.querySelectorAll('[data-kat]').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const kat = this.dataset.kat;
    document.querySelectorAll('#galeriGrid .gallery-card').forEach(card => {
      card.style.display = (kat === 'semua' || card.dataset.kat === kat) ? '' : 'none';
    });
  });
});
</script>
