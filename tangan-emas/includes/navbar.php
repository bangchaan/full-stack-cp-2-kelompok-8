<?php
// includes/navbar.php — Shared navbar & CSS
// $activePage harus di-set sebelum include file ini
// contoh: $activePage = 'produk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= e($pageTitle ?? 'Tangan Emas') ?> — Tangan Emas</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --cream:#F5EFE6; --warm:#E8D5B7; --terracotta:#C0714F;
      --earth:#8B5E3C; --dark:#2C1A0E; --gold:#D4A853; --text:#3D2B1F;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);overflow-x:hidden}

    /* ── NAVBAR ── */
    nav{position:sticky;top:0;z-index:1000;background:var(--dark);display:flex;align-items:center;justify-content:space-between;padding:0 5%;height:68px;box-shadow:0 2px 20px rgba(0,0,0,.35)}
    .nav-logo{font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--gold);text-decoration:none}
    .nav-logo span{color:var(--cream);font-style:italic}
    .nav-links{display:flex;gap:2.2rem;list-style:none}
    .nav-links a{font-size:.88rem;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;color:var(--warm);text-decoration:none;position:relative;padding-bottom:4px;transition:color .3s}
    .nav-links a::after{content:'';position:absolute;bottom:0;left:0;width:0;height:2px;background:var(--gold);transition:width .3s ease}
    .nav-links a:hover{color:var(--gold)}
    .nav-links a:hover::after,.nav-links a.active::after{width:100%}
    .nav-links a.active{color:var(--gold)}
    .hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:6px}
    .hamburger span{display:block;width:25px;height:2px;background:var(--warm);border-radius:2px;transition:all .3s}
    .mobile-menu{display:none;flex-direction:column;background:var(--dark);padding:1rem 5%;gap:0}
    .mobile-menu a{color:var(--warm);text-decoration:none;font-size:.9rem;font-weight:500;letter-spacing:1px;text-transform:uppercase;padding:.9rem 0;border-bottom:1px solid rgba(255,255,255,.07);transition:color .2s}
    .mobile-menu a:hover,.mobile-menu a.active{color:var(--gold)}
    .mobile-menu.open{display:flex}

    /* ── UTILITIES ── */
    .section-label{font-size:.72rem;letter-spacing:3px;text-transform:uppercase;color:var(--terracotta);margin-bottom:.6rem;font-weight:500}
    .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.6rem,3vw,2.4rem);color:var(--dark);margin-bottom:.5rem}
    .section-desc{color:#6b4c38;font-size:.95rem;line-height:1.75;max-width:540px;font-weight:300;margin-bottom:3rem}
    .page-hero{padding:5rem 5% 4rem;text-align:center}
    .page-hero h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3.2rem);color:var(--cream);margin-bottom:.8rem}
    .page-hero p{color:var(--warm);font-size:1rem;font-weight:300;max-width:520px;margin:0 auto;line-height:1.7}
    section{padding:4.5rem 5%}

    /* ── CARDS FLEXBOX ── */
    .cards-flex{display:flex;flex-wrap:wrap;gap:1.5rem}
    .card{width:calc(50% - .75rem);background:#fff;border-radius:4px;overflow:hidden;box-shadow:0 4px 20px rgba(44,26,14,.08);transition:transform .4s cubic-bezier(.25,.46,.45,.94),box-shadow .4s ease;cursor:pointer}
    .card:hover{transform:translateY(-8px) scale(1.015);box-shadow:0 16px 48px rgba(44,26,14,.18)}
    .card-img-wrap{overflow:hidden;position:relative}
    .card-img{width:100%;height:240px;object-fit:cover;display:block;transition:transform .5s ease}
    .card:hover .card-img{transform:scale(1.06)}
    .card-badge{position:absolute;top:12px;left:12px;background:var(--terracotta);color:#fff;font-size:.65rem;letter-spacing:1.5px;text-transform:uppercase;padding:.25rem .7rem;border-radius:2px}
    .card-body{padding:1.4rem 1.6rem 1.8rem}
    .card-tag{font-size:.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--terracotta);font-weight:500;margin-bottom:.5rem}
    .card-title{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--dark);margin-bottom:.6rem;line-height:1.3}
    .card-desc{font-size:.85rem;color:#7a5c4a;line-height:1.7;font-weight:300}
    .card-footer{display:flex;justify-content:space-between;align-items:center;margin-top:1.2rem}
    .card-price{font-size:1rem;font-weight:500;color:var(--earth)}
    .card-btn{background:var(--dark);color:var(--cream);border:none;padding:.45rem 1rem;font-family:'DM Sans',sans-serif;font-size:.75rem;letter-spacing:1px;text-transform:uppercase;border-radius:2px;cursor:pointer;transition:background .25s;text-decoration:none;display:inline-block}
    .card-btn:hover{background:var(--terracotta)}
    .fav-btn{background:transparent;border:1.5px solid var(--warm);color:var(--earth);padding:.4rem .8rem;font-size:.75rem;border-radius:2px;cursor:pointer;transition:all .25s;margin-left:.4rem}
    .fav-btn.saved{background:var(--gold);border-color:var(--gold);color:var(--dark)}
    .fav-btn:hover{border-color:var(--gold);color:var(--gold)}

    /* ── FOOTER ── */
    footer{background:var(--dark);color:var(--warm);padding:3rem 5%;text-align:center}
    footer .logo{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--gold);margin-bottom:.6rem}
    footer p{font-size:.82rem;opacity:.6;margin-top:.4rem}
    footer .footer-links{display:flex;justify-content:center;gap:1.5rem;margin:1.2rem 0;flex-wrap:wrap}
    footer .footer-links a{color:var(--warm);text-decoration:none;font-size:.82rem;opacity:.7;transition:opacity .2s,color .2s}
    footer .footer-links a:hover{opacity:1;color:var(--gold)}

    /* ── TOAST NOTIFICATION ── */
    #toast{position:fixed;bottom:2rem;right:2rem;background:var(--dark);color:var(--cream);padding:.8rem 1.4rem;border-radius:4px;font-size:.85rem;border-left:3px solid var(--gold);box-shadow:0 8px 24px rgba(0,0,0,.3);opacity:0;transform:translateY(10px);transition:opacity .3s,transform .3s;z-index:9999;pointer-events:none}
    #toast.show{opacity:1;transform:translateY(0)}

    /* ── SEARCH BAR ── */
    .search-bar{display:flex;gap:.8rem;align-items:center;margin-bottom:2rem;flex-wrap:wrap}
    .search-input{flex:1;min-width:220px;border:1.5px solid var(--warm);border-radius:2px;padding:.7rem 1rem;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--text);background:#fff;outline:none;transition:border-color .25s}
    .search-input:focus{border-color:var(--terracotta)}
    .filter-btn{background:transparent;border:1.5px solid var(--warm);color:var(--text);padding:.4rem 1rem;font-family:'DM Sans',sans-serif;font-size:.8rem;border-radius:2px;cursor:pointer;transition:all .25s}
    .filter-btn:hover,.filter-btn.active{background:var(--terracotta);border-color:var(--terracotta);color:#fff}

    /* ── FAVORIT COUNTER ── */
    .fav-counter{display:inline-flex;align-items:center;gap:.4rem;background:rgba(212,168,83,.1);border:1px solid var(--gold);color:var(--gold);padding:.3rem .8rem;border-radius:2px;font-size:.78rem;font-weight:500;letter-spacing:1px}

    @media(max-width:700px){
      .nav-links{display:none}
      .hamburger{display:flex}
      .card{width:90%;margin:0 auto}
      .cards-flex{flex-direction:column;align-items:center}
    }
  </style>
</head>
<body>

<nav>
  <a class="nav-logo" href="index.php">Tangan <span>Emas</span></a>
  <ul class="nav-links">
    <li><a href="index.php"     class="<?= ($activePage??'')=='beranda' ?'active':'' ?>">Beranda</a></li>
    <li><a href="produk.php"    class="<?= ($activePage??'')=='produk'  ?'active':'' ?>">Produk</a></li>
    <li><a href="pengrajin.php" class="<?= ($activePage??'')=='pengrajin'?'active':'' ?>">Pengrajin</a></li>
    <li><a href="galeri.php"    class="<?= ($activePage??'')=='galeri'  ?'active':'' ?>">Galeri</a></li>
    <li><a href="kontak.php"    class="<?= ($activePage??'')=='kontak'  ?'active':'' ?>">Kontak</a></li>
  </ul>
  <div class="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
</nav>
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"     class="<?= ($activePage??'')=='beranda' ?'active':'' ?>">Beranda</a>
  <a href="produk.php"    class="<?= ($activePage??'')=='produk'  ?'active':'' ?>">Produk</a>
  <a href="pengrajin.php" class="<?= ($activePage??'')=='pengrajin'?'active':'' ?>">Pengrajin</a>
  <a href="galeri.php"    class="<?= ($activePage??'')=='galeri'  ?'active':'' ?>">Galeri</a>
  <a href="kontak.php"    class="<?= ($activePage??'')=='kontak'  ?'active':'' ?>">Kontak</a>
</div>

<!-- TOAST NOTIFICATION (JS) -->
<div id="toast"></div>
