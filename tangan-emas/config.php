<?php
// =============================================
// config.php — Konfigurasi Koneksi Database
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Ganti sesuai user MySQL Anda
define('DB_PASS', '');           // Ganti sesuai password MySQL Anda
define('DB_NAME', 'tangan_emas');
define('DB_CHARSET', 'utf8mb4');

// ─── Buat koneksi MySQLi ───────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset(DB_CHARSET);

if ($conn->connect_error) {
    die(json_encode([
        'error' => true,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]));
}

// ─── Helper: format rupiah ─────────────────
function rupiah(int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// ─── Helper: sanitize output ───────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── Helper: buat slug dari string ─────────
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}
