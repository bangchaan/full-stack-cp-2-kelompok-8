<?php
// =============================================
// kontak.php — Halaman Kontak
// =============================================
require_once 'config.php';
$activePage = 'kontak';
$pageTitle  = 'Kontak';

// ─── Handle form submission (Server-side PHP) ─
$formMsg = '';
$formOk  = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $hp       = trim($_POST['hp']       ?? '');
    $keperluan= trim($_POST['keperluan'] ?? '');
    $pesan    = trim($_POST['pesan']    ?? '');

    if (!$nama || !$pesan) {
        $formMsg = 'Mohon isi minimal nama dan pesan Anda.';
    } else {
        // Simpan ke database (opsional: buat tabel pesan_kontak)
        // Untuk demo, kita hanya tampilkan pesan sukses
        $formOk  = true;
        $formMsg = "Terima kasih, <strong>" . e($nama) . "</strong>! Pesan Anda telah kami terima. Kami akan menghubungi Anda segera. 🙏";
    }
}
?>
<?php include 'includes/navbar.php'; ?>

<style>
  .page-hero{background:linear-gradient(135deg,#3a1f0c 0%,var(--dark) 100%)}
  .contact-wrap{display:flex;flex-wrap:wrap;gap:3rem;align-items:flex-start}
  .contact-info{flex:1;min-width:260px}
  .info-card{width:calc(50% - .5rem);background:#fff;border-radius:4px;padding:1.4rem;box-shadow:0 2px 14px rgba(44,26,14,.07);transition:transform .35s ease,box-shadow .35s ease;cursor:default}
  .info-card:hover{transform:translateY(-5px) scale(1.01);box-shadow:0 10px 30px rgba(44,26,14,.12)}
  .info-icon{font-size:1.6rem;margin-bottom:.6rem}
  .info-label{font-size:.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--terracotta);font-weight:500;margin-bottom:.3rem}
  .info-value{font-size:.9rem;color:var(--dark);font-weight:500}
  .info-sub{font-size:.78rem;color:#7a5c4a;margin-top:.2rem;font-weight:300}
  .social-row{display:flex;gap:.8rem;flex-wrap:wrap}
  .social-btn{display:flex;align-items:center;gap:.5rem;background:var(--dark);color:var(--cream);padding:.6rem 1.1rem;border-radius:2px;text-decoration:none;font-size:.8rem;font-weight:500;transition:background .25s,transform .2s}
  .social-btn:hover{background:var(--terracotta);transform:translateY(-2px)}
  /* Form */
  .contact-form{flex:1;min-width:280px;background:#fff;border-radius:4px;padding:2.4rem;box-shadow:0 6px 30px rgba(44,26,14,.1)}
  .form-title{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);margin-bottom:.4rem}
  .form-subtitle{font-size:.85rem;color:#7a5c4a;margin-bottom:2rem;font-weight:300;line-height:1.6}
  .form-group{margin-bottom:1.4rem}
  label{display:block;font-size:.75rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--earth);margin-bottom:.5rem;font-weight:500}
  input,textarea,select{width:100%;border:1.5px solid var(--warm);border-radius:2px;padding:.75rem 1rem;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--text);background:var(--cream);transition:border-color .25s,box-shadow .25s;outline:none}
  input:focus,textarea:focus,select:focus{border-color:var(--terracotta);box-shadow:0 0 0 3px rgba(192,113,79,.12);background:#fff}
  textarea{resize:vertical;min-height:120px}
  .form-row{display:flex;gap:1rem}
  .form-row .form-group{flex:1}
  .submit-btn{width:100%;background:var(--dark);color:var(--cream);border:none;padding:1rem;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;border-radius:2px;cursor:pointer;transition:background .3s,transform .2s;margin-top:.5rem}
  .submit-btn:hover{background:var(--terracotta);transform:translateY(-2px)}
  .alert{padding:1rem 1.2rem;border-radius:4px;margin-bottom:1.5rem;font-size:.9rem;line-height:1.6}
  .alert-success{background:#e8f5e9;color:#2e7d32;border-left:3px solid #4caf50}
  .alert-error{background:#ffeaea;color:#c62828;border-left:3px solid #ef5350}

  /* Char counter */
  .char-count{font-size:.72rem;color:#9a7a65;text-align:right;margin-top:.3rem}
  @media(max-width:700px){
    .info-card{width:90%;margin:0 auto}
    .cards-flex{flex-direction:column;align-items:center}
    .form-row{flex-direction:column;gap:0}
    .contact-wrap{flex-direction:column}
  }
</style>

<div class="page-hero" style="padding:5rem 5% 4rem;text-align:center">
  <div class="section-label">✦ Hubungi Kami</div>
  <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);color:var(--cream);margin-bottom:.8rem">Mari Berkenalan</h1>
  <p style="color:var(--warm);font-size:1rem;font-weight:300;max-width:500px;margin:0 auto;line-height:1.7">Kami senang mendengar dari Anda — baik untuk pemesanan, kerjasama, maupun sekadar berbagi cerita.</p>
</div>

<section>
  <div class="contact-wrap">

    <!-- INFO KONTAK -->
    <div class="contact-info">
      <div class="section-label">✦ Informasi Kontak</div>
      <h2 class="section-title">Temukan Kami</h2>
      <p style="color:#6b4c38;font-size:.95rem;line-height:1.75;font-weight:300;margin-bottom:2.5rem">Kami siap membantu Anda setiap hari.</p>

      <div class="cards-flex" style="gap:1rem;margin-bottom:2rem">
        <div class="info-card">
          <div class="info-icon">📍</div>
          <div class="info-label">Alamat</div>
          <div class="info-value">Jl. Kerajinan No. 17</div>
          <div class="info-sub">Samarinda, Kalimantan Timur 75117</div>
        </div>
        <div class="info-card">
          <div class="info-icon">📞</div>
          <div class="info-label">Telepon</div>
          <div class="info-value">+62 812 3456 7890</div>
          <div class="info-sub">Senin–Sabtu, 08.00–17.00</div>
        </div>
        <div class="info-card">
          <div class="info-icon">✉️</div>
          <div class="info-label">Email</div>
          <div class="info-value">halo@tanganemas.id</div>
          <div class="info-sub">Kami balas dalam 24 jam</div>
        </div>
        <div class="info-card">
          <div class="info-icon">🕐</div>
          <div class="info-label">Jam Buka</div>
          <div class="info-value">Senin – Sabtu</div>
          <div class="info-sub">08.00 – 17.00 WITA</div>
        </div>
      </div>

      <div class="section-label">✦ Media Sosial</div>
      <div class="social-row" style="margin-top:.8rem">
        <a href="#" class="social-btn">📸 Instagram</a>
        <a href="#" class="social-btn">💬 WhatsApp</a>
        <a href="#" class="social-btn">🛒 Tokopedia</a>
      </div>
    </div>

    <!-- FORM KONTAK (diproses PHP server-side) -->
    <div class="contact-form">
      <div class="form-title">Kirim Pesan</div>
      <div class="form-subtitle">Isi formulir di bawah dan kami akan menghubungi Anda segera.</div>

      <?php if ($formMsg): ?>
        <div class="alert <?= $formOk ? 'alert-success' : 'alert-error' ?>">
          <?= $formMsg ?>
        </div>
      <?php endif; ?>

      <?php if (!$formOk): ?>
      <form method="POST" action="kontak.php" id="kontakForm">
        <div class="form-row">
          <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" placeholder="Nama Anda"
              value="<?= e($_POST['nama'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label for="hp">No. WhatsApp</label>
            <input type="text" id="hp" name="hp" placeholder="+62 ..."
              value="<?= e($_POST['hp'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label for="email">Alamat Email</label>
          <input type="email" id="email" name="email" placeholder="email@anda.com"
            value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label for="keperluan">Keperluan</label>
          <select id="keperluan" name="keperluan">
            <option value="">— Pilih Keperluan —</option>
            <?php
            $keperluan_opts = ['Pemesanan Produk','Kerjasama / Reseller','Custom Order','Pertanyaan Umum'];
            foreach ($keperluan_opts as $opt):
              $sel = ($_POST['keperluan'] ?? '') === $opt ? 'selected' : '';
            ?>
              <option <?= $sel ?>><?= e($opt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="pesan">Pesan *</label>
          <textarea id="pesan" name="pesan" maxlength="500"
            placeholder="Tuliskan pesan atau pertanyaan Anda..."><?= e($_POST['pesan'] ?? '') ?></textarea>
          <div class="char-count"><span id="charCount">0</span>/500 karakter</div>
        </div>
        <button type="submit" class="submit-btn" id="submitBtn">Kirim Pesan ✦</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// ─── Character counter (DOM Event: input) ────
const pesanEl = document.getElementById('pesan');
const charEl  = document.getElementById('charCount');
if (pesanEl) {
  pesanEl.addEventListener('input', function () {
    charEl.textContent = this.value.length;
    charEl.style.color = this.value.length > 450 ? 'var(--terracotta)' : '#9a7a65';
  });
  // Init jika ada nilai dari POST
  if (pesanEl.value) charEl.textContent = pesanEl.value.length;
}

// ─── Form validation (DOM Event: submit) ─────
const form = document.getElementById('kontakForm');
if (form) {
  form.addEventListener('submit', function (e) {
    const nama  = document.getElementById('nama').value.trim();
    const pesan = document.getElementById('pesan').value.trim();
    if (!nama || !pesan) {
      e.preventDefault();
      showToast('⚠️ Nama dan pesan wajib diisi');
      return;
    }
    // Visual loading
    const btn = document.getElementById('submitBtn');
    btn.textContent = 'Mengirim...';
    btn.disabled = true;
  });
}
</script>
