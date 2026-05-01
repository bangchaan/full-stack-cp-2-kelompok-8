# 🌿 Tangan Emas — Web Dinamis PHP + MySQL

Website UMKM Kerajinan Tangan yang dikonversi dari HTML statis menjadi aplikasi web dinamis.

---

## 📁 Struktur File

```
tangan-emas/
├── config.php              # Konfigurasi koneksi database
├── index.php               # Beranda (produk + testimoni dari DB)
├── produk.php              # Katalog produk dengan search & filter JS
├── detail.php              # Halaman detail produk (slug-based)
├── pengrajin.php           # Daftar pengrajin dari DB
├── galeri.php              # Galeri foto dari DB
├── kontak.php              # Form kontak (diproses PHP)
├── database.sql            # Script SQL: CREATE TABLE + INSERT data
└── includes/
    ├── navbar.php          # Navbar sticky + CSS global
    └── footer.php          # Footer + JavaScript global (LocalStorage, Toast)
```

---

## 🚀 Cara Setup

### 1. Persyaratan
- PHP 7.4+ atau 8.x
- MySQL 5.7+ atau MariaDB
- Web server: Apache (XAMPP/LAMPP) atau Nginx

### 2. Import Database
```bash
# Buka phpMyAdmin atau MySQL CLI
mysql -u root -p < database.sql
```
Atau buka phpMyAdmin → Import → pilih file `database.sql`

### 3. Konfigurasi Koneksi
Edit file `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // username MySQL Anda
define('DB_PASS', '');           // password MySQL Anda
define('DB_NAME', 'tangan_emas');
```

### 4. Jalankan
Letakkan folder `tangan-emas/` di dalam:
- XAMPP: `C:/xampp/htdocs/tangan-emas/`
- LAMPP: `/opt/lampp/htdocs/tangan-emas/`

Akses di browser: `http://localhost/tangan-emas/`

---

## ⚙️ Fitur Teknis

### 🖥️ Server-Side (PHP + MySQL)
| Fitur | File | Keterangan |
|---|---|---|
| Tampilkan produk dari DB | `index.php`, `produk.php` | Query `SELECT * FROM produk` |
| Detail produk by slug | `detail.php?slug=...` | Query dengan `WHERE slug = ?` (prepared statement) |
| Tampilkan pengrajin | `pengrajin.php` | Query `SELECT * FROM pengrajin` |
| Galeri dari DB | `galeri.php` | Query `SELECT * FROM galeri` |
| Proses form kontak | `kontak.php` | Validasi PHP server-side |
| Kategori dinamis | `produk.php` | `SELECT DISTINCT kategori` |
| Produk terkait | `detail.php` | Query berdasarkan kategori yang sama |

### 🌐 Client-Side (JavaScript)
| Fitur | File | Event |
|---|---|---|
| Pencarian real-time | `produk.php`, `pengrajin.php` | `input` event listener |
| Filter kategori | `produk.php`, `galeri.php` | `click` event listener |
| Simpan Favorit | semua halaman | `click` + LocalStorage |
| Tampilkan favorit | `index.php` | DOM manipulation |
| Star rating ulasan | `detail.php` | `mouseover`, `click` |
| Simpan ulasan | `detail.php` | LocalStorage per slug |
| Toast notification | global (footer.php) | Dipicu JS function |
| Character counter | `kontak.php` | `input` event listener |
| Validasi form | `kontak.php` | `submit` event listener |

### 💾 Local Storage
| Key | Isi | Digunakan di |
|---|---|---|
| `tangan_emas_favorit` | Array slug produk favorit | Semua halaman |
| `review_{slug}` | Array objek ulasan per produk | `detail.php` |

---

## 🔗 Contoh URL Halaman Detail
```
http://localhost/tangan-emas/detail.php?slug=tas-anyaman-rotan-premium
http://localhost/tangan-emas/detail.php?slug=gerabah-dekoratif-motif-batik
http://localhost/tangan-emas/detail.php?slug=selendang-tenun-ikat-ntt
http://localhost/tangan-emas/detail.php?slug=bingkai-foto-ukiran-jati
http://localhost/tangan-emas/detail.php?slug=batik-tulis-motif-parang
http://localhost/tangan-emas/detail.php?slug=keranjang-anyaman-bambu
```

---

## 🎯 Pemenuhan Nilai

| Kriteria | Implementasi | Bobot |
|---|---|---|
| **DOM & Events** | `input`, `click`, `mouseover`, `submit` event listeners tanpa reload | 20% |
| **Local Storage** | Favorit + ulasan tersimpan di browser | 10% |
| **Tampilkan dari DB** | Semua konten dari MySQL via PHP | 70% |
| **Halaman Detail by Slug** | `detail.php?slug=...` dengan prepared statement | ✓ |
