<?php
// =============================================
// pengrajin.php — Data pengrajin dari MySQL
// =============================================
require_once 'config.php';
$activePage = 'pengrajin';
$pageTitle  = 'Pengrajin';

$pengrajin_list = [];
$res = $conn->query("SELECT * FROM pengrajin ORDER BY pengalaman DESC");
while ($row = $res->fetch_assoc()) $pengrajin_list[] = $row;
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .page-hero{background:linear-gradient(135deg,#4a2c1a 0%,var(--dark) 100%)}
  .pengrajin-card{width:calc(50% - .75rem);background:#fff;border-radius:4px;overflow:hidden;display:flex;box-shadow:0 4px 20px rgba(44,26,14,.08);transition:transform .4s cubic-bezier(.25,.46,.45,.94),box-shadow .4s ease;cursor:pointer}
  .pengrajin-card:hover{transform:translateY(-7px) scale(1.012);box-shadow:0 16px 44px rgba(44,26,14,.16)}
  .pengrajin-img-wrap{width:130px;min-width:130px;overflow:hidden}
  .pengrajin-img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s ease}
  .pengrajin-card:hover .pengrajin-img{transform:scale(1.08)}
  .pengrajin-body{padding:1.4rem;flex:1}
  .pengrajin-asal{font-size:.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--terracotta);font-weight:500;margin-bottom:.4rem}
  .pengrajin-name{font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--dark);margin-bottom:.5rem}
  .pengrajin-keahlian{font-size:.8rem;background:var(--warm);color:var(--earth);padding:.2rem .6rem;border-radius:2px;display:inline-block;margin-bottom:.7rem;font-weight:500}
  .pengrajin-desc{font-size:.83rem;color:#7a5c4a;line-height:1.65;font-weight:300}
  .pengrajin-exp{margin-top:.8rem;font-size:.78rem;color:var(--gold);font-weight:500}
  /* Kutipan */
  .story-section{background:var(--dark)}
  .story-section .section-label{color:var(--gold)}
  .story-section .section-title{color:var(--cream)}
  .story-cards{display:flex;flex-wrap:wrap;gap:1.5rem}
  .story-card{width:calc(50% - .75rem);border:1px solid rgba(212,168,83,.15);border-radius:4px;padding:2rem;transition:border-color .3s,transform .4s,background .3s}
  .story-card:hover{border-color:var(--gold);background:rgba(212,168,83,.05);transform:translateY(-5px)}
  .story-quote{font-family:'Playfair Display',serif;font-style:italic;font-size:1rem;color:var(--cream);line-height:1.7;margin-bottom:1rem}
  .story-author{font-size:.78rem;color:var(--gold);font-weight:500;letter-spacing:1px}
  .story-icon{font-size:1.5rem;margin-bottom:1rem}

  /* Search pengrajin */
  .search-wrap{margin-bottom:2rem}
  @media(max-width:700px){
    .pengrajin-card,.story-card{width:90%;margin:0 auto;flex-direction:column}
    .pengrajin-img-wrap{width:100%;height:180px}
    .cards-flex,.story-cards{flex-direction:column;align-items:center}
  }
</style>

<div class="page-hero" style="padding:5rem 5% 4rem;text-align:center">
  <div class="section-label">✦ Wajah di Balik Karya</div>
  <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);color:var(--cream);margin-bottom:.8rem">Para Pengrajin Kami</h1>
  <p style="color:var(--warm);font-size:1rem;font-weight:300;max-width:520px;margin:0 auto;line-height:1.7">Kenali tangan-tangan terampil yang menciptakan setiap karya indah. Mereka adalah jantung dari Tangan Emas.</p>
</div>

<section>
  <div class="section-label">✦ Mitra Pengrajin</div>
  <h2 class="section-title">Pengrajin Terampil Nusantara</h2>
  <p class="section-desc">Kami bermitra dengan pengrajin pilihan dari berbagai penjuru Indonesia yang telah mewarisi keahlian turun-temurun.</p>

  <!-- Search real-time pengrajin (DOM Event) -->
  <div class="search-wrap">
    <input type="text" id="searchPengrajin" class="search-input"
      placeholder="🔍 Cari pengrajin atau keahlian..."
      style="max-width:340px" autocomplete="off">
  </div>

  <div class="cards-flex" id="pengrajinGrid">
    <?php foreach ($pengrajin_list as $p): ?>
    <div class="pengrajin-card"
      data-nama="<?= e(strtolower($p['nama'])) ?>"
      data-keahlian="<?= e(strtolower($p['keahlian'])) ?>"
      data-asal="<?= e(strtolower($p['asal'])) ?>">
      <div class="pengrajin-img-wrap">
        <img class="pengrajin-img" src="<?= e($p['gambar_url']) ?>" alt="<?= e($p['nama']) ?>" loading="lazy">
      </div>
      <div class="pengrajin-body">
        <div class="pengrajin-asal">📍 <?= e($p['asal']) ?></div>
        <div class="pengrajin-name"><?= e($p['nama']) ?></div>
        <span class="pengrajin-keahlian"><?= e($p['keahlian']) ?></span>
        <div class="pengrajin-desc"><?= e($p['bio']) ?></div>
        <div class="pengrajin-exp">⭐ <?= (int)$p['pengalaman'] ?> tahun pengalaman</div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div id="noPengrajin" style="display:none;text-align:center;padding:3rem 0;color:#9a7a65">
    <div style="font-size:2rem;margin-bottom:.5rem">🔍</div>
    Pengrajin tidak ditemukan.
  </div>
</section>

<!-- KUTIPAN dari DB -->
<section class="story-section">
  <div class="section-label">✦ Kisah Mereka</div>
  <h2 class="section-title" style="color:var(--cream);margin-bottom:.5rem">Cerita dari Hati</h2>
  <p style="color:var(--warm);font-weight:300;margin-bottom:3rem;max-width:500px">Setiap pengrajin memiliki kisah yang menggerakkan.</p>
  <div class="story-cards">
    <?php
    $icons = ['🌿','🪵','🧵','🏺'];
    foreach ($pengrajin_list as $i => $p): ?>
    <div class="story-card">
      <div class="story-icon"><?= $icons[$i % count($icons)] ?></div>
      <div class="story-quote">"<?= e($p['kutipan']) ?>"</div>
      <div class="story-author">— <?= e($p['nama']) ?>, <?= e($p['keahlian']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Event Listener: pencarian pengrajin real-time
document.getElementById('searchPengrajin').addEventListener('input', function () {
  const q = this.value.toLowerCase().trim();
  const cards = document.querySelectorAll('#pengrajinGrid .pengrajin-card');
  let visible = 0;
  cards.forEach(card => {
    const match = !q
      || card.dataset.nama.includes(q)
      || card.dataset.keahlian.includes(q)
      || card.dataset.asal.includes(q);
    card.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  document.getElementById('noPengrajin').style.display = visible === 0 ? '' : 'none';
});
</script>
