-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 03:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tangan_emas`
--

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `gambar_url` varchar(500) DEFAULT NULL,
  `ukuran` enum('wide','tall') DEFAULT 'wide',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `kategori`, `gambar_url`, `ukuran`, `created_at`) VALUES
(1, 'Tas Rotan Kalimantan', 'Anyaman', 'https://dekranasda.kalbarprov.go.id/uploads/products/IMG-20211119-WA0025.jpg', 'wide', '2026-04-30 12:48:43'),
(2, 'Koleksi Gerabah Lombok', 'Gerabah', 'https://cdn1-production-assets-kly.akamaized.net/medias/1062323/big/056910200_1448078561-ban2.jpg', 'wide', '2026-04-30 12:48:43'),
(3, 'Tenun Ikat NTT', 'Tenun', 'https://cnc-magazine.oramiland.com/parenting/images/kain-khas-ntt.width-800.format-webp.webp', 'tall', '2026-04-30 12:48:43'),
(4, 'Ukiran Jati Jepara', 'Ukiran Kayu', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTnMEjqCVh5OvjTOTUapLq8aw_2Y3jwsQIHZA&s', 'tall', '2026-04-30 12:48:43'),
(5, 'Batik Tulis Solo', 'Batik', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTo3ak17Bql5Z-1RMlCWixbLGJtRxQtYbuMw&s', 'wide', '2026-04-30 12:48:43'),
(6, 'Anyaman Bambu Jawa', 'Anyaman', 'https://awsimages.detik.net.id/community/media/visual/2018/01/15/c313507e-2900-4a1d-8338-3a84c1ceacc7_43.jpeg?w=600&q=90', 'wide', '2026-04-30 12:48:43');

-- --------------------------------------------------------

--
-- Table structure for table `pengrajin`
--

CREATE TABLE `pengrajin` (
  `id` int(11) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `asal` varchar(200) NOT NULL,
  `keahlian` varchar(200) NOT NULL,
  `pengalaman` int(11) NOT NULL COMMENT 'tahun',
  `bio` text DEFAULT NULL,
  `kutipan` text DEFAULT NULL,
  `gambar_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengrajin`
--

INSERT INTO `pengrajin` (`id`, `slug`, `nama`, `asal`, `keahlian`, `pengalaman`, `bio`, `kutipan`, `gambar_url`, `created_at`) VALUES
(1, 'ibu-sartini', 'Ibu Sartini', 'Kalimantan Timur', 'Anyaman Rotan', 32, 'Pengrajin anyaman rotan dengan teknik turun-temurun dari suku Dayak. Telah menganyam sejak usia 15 tahun dan kini mengajarkan keahliannya kepada puluhan perempuan muda di kampungnya. Karyanya pernah dipamerkan di Jakarta Craft Fair 2019.', 'Saya belajar menganyam dari nenek saya waktu kecil. Setiap anyaman itu seperti percakapan dengan leluhur kita.', 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=400&q=80', '2026-04-30 12:48:43'),
(2, 'pak-wagiman', 'Pak Wagiman', 'Jepara, Jawa Tengah', 'Ukiran Kayu Jati', 28, 'Maestro ukir kayu dari Jepara, kota ukir dunia. Karyanya telah diekspor ke berbagai negara di Eropa dan Amerika. Pak Wagiman merupakan pengukir generasi ketiga dalam keluarganya dan telah meraih penghargaan Pengrajin Unggulan Nasional tahun 2021.', 'Kayu jati adalah hidup saya. Saya tidak hanya mengukir kayu, saya bercerita kepada dunia tentang keindahan Jawa.', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', '2026-04-30 12:48:43'),
(3, 'ibu-marlina', 'Ibu Marlina', 'Ende, NTT', 'Tenun Ikat', 40, 'Penenun ikat tradisional NTT yang menjaga keaslian motif dan pewarna alami dari tanaman lokal. Beliau adalah salah satu dari sedikit pengrajin yang masih menguasai teknik pewarnaan alam secara lengkap. UNESCO pernah mendokumentasikan keahliannya sebagai warisan budaya tak benda.', 'Motif tenun kami bukan sekadar hiasan, ada doa dan harapan yang ditenun bersama benang-benang ini.', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80', '2026-04-30 12:48:43'),
(4, 'pak-rusdi', 'Pak Rusdi', 'Lombok, NTB', 'Gerabah & Keramik', 22, 'Pembuat gerabah tradisional Lombok yang mempertahankan teknik leluhur Sasak dalam setiap karyanya. Pak Rusdi juga aktif melatih pemuda setempat dan mendirikan sanggar kerajinan yang kini memiliki 15 anggota aktif.', 'Tanah liat itu seperti kanvas saya. Dari tanah yang biasa, lahir sesuatu yang bisa bertahan ratusan tahun.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', '2026-04-30 12:48:43');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `badge` varchar(50) DEFAULT NULL,
  `gambar_url` varchar(500) DEFAULT NULL,
  `stok` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `slug`, `nama`, `kategori`, `deskripsi`, `detail`, `harga`, `badge`, `gambar_url`, `stok`, `created_at`) VALUES
(1, 'tas-anyaman-rotan-premium', 'Tas Anyaman Rotan Premium', 'Anyaman', 'Tas elegan anyaman rotan asli Kalimantan, finishing alami, tahan lama, dan cocok untuk berbagai kesempatan.', 'Dibuat dari rotan pilihan yang dipanen secara berkelanjutan dari hutan Kalimantan Timur. Proses anyaman menggunakan teknik tradisional suku Dayak yang telah diwariskan selama berabad-abad. Finishing menggunakan minyak alami untuk melindungi dan memperindah serat rotan. Setiap tas merupakan karya unik dengan sedikit variasi alami yang menunjukkan keaslian handmade. Ukuran: 30cm x 15cm x 25cm. Tali: rotan dilapisi kulit sintetis.', 285000, 'Terlaris', 'https://cf.shopee.co.id/file/sg-11134201-821f6-mghj0idw0mx65d', 25, '2026-04-30 12:48:43'),
(2, 'gerabah-dekoratif-motif-batik', 'Gerabah Dekoratif Motif Batik', 'Gerabah', 'Gerabah tanah liat pilihan dengan ukiran motif batik kawung, dibakar tradisional, cocok sebagai dekorasi ruangan.', 'Gerabah dibuat dari tanah liat pilihan dari daerah Lombok yang memiliki tekstur halus dan kekuatan tinggi setelah pembakaran. Motif batik kawung diukir secara manual oleh pengrajin berpengalaman menggunakan alat ukir tradisional. Proses pembakaran dilakukan dalam tungku tradisional selama 8 jam pada suhu 900°C untuk menghasilkan kekerasan optimal. Warna natural cokelat keemasan adalah hasil alami dari proses pembakaran, tanpa pewarna kimia. Cocok sebagai vas bunga, tempat pensil, atau dekorasi meja. Tinggi: 20cm, Diameter: 12cm.', 175000, NULL, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQblagjFxrapRdopktywKje8NrPlrq2_DGXg&s', 18, '2026-04-30 12:48:43'),
(3, 'selendang-tenun-ikat-ntt', 'Selendang Tenun Ikat NTT', 'Tenun', 'Selendang tenun ikat khas Nusa Tenggara Timur dengan pola tradisional eksklusif, pewarna alam yang ramah lingkungan.', 'Selendang tenun ikat ini merupakan karya autentik dari penenun Ende, Nusa Tenggara Timur. Dibuat menggunakan alat tenun bukan mesin (ATBM) tradisional yang membutuhkan waktu 2–3 minggu untuk satu lembar kain. Pewarnaan menggunakan bahan alami dari tanaman lokal: indigo untuk warna biru, kulit kayu mahoni untuk cokelat, dan kunyit untuk kuning. Motif yang digunakan adalah motif leluhur yang memiliki makna spiritual dan budaya dalam adat NTT. Ukuran: 200cm x 60cm. Perawatan: cuci tangan dengan air dingin.', 450000, 'Baru', 'https://i.pinimg.com/736x/b0/d0/15/b0d015336c358984e33ecb76a7d16429.jpg', 12, '2026-04-30 12:48:43'),
(4, 'bingkai-foto-ukiran-jati', 'Bingkai Foto Ukiran Jati', 'Ukiran Kayu', 'Bingkai foto dari kayu jati Jawa dengan ukiran motif flora khas Jawa Tengah, finishing natural minyak jati.', 'Bingkai foto mewah dari kayu jati tua berusia minimal 20 tahun yang dipilih untuk kestabilan dan keindahan serat kayu. Ukiran motif flora khas Jawa Tengah (bunga lotus dan sulur daun) dikerjakan oleh pengukir Jepara berpengalaman menggunakan pahat tangan. Finishing menggunakan minyak jati (teak oil) murni yang meresap ke dalam serat kayu, menonjolkan keindahan alami serat jati tanpa menutupinya. Tahan lama, anti rayap alami. Ukuran: 20cm x 25cm (fits foto 13cm x 18cm). Dapat diletakkan berdiri atau digantung.', 320000, NULL, 'https://filebroker-cdn.lazada.co.id/kf/Sd88e2b7a7a9c494cac0956c1573c55c7o.jpg', 20, '2026-04-30 12:48:43'),
(5, 'batik-tulis-motif-parang', 'Batik Tulis Motif Parang', 'Batik', 'Kain batik tulis tangan motif Parang asli Solo, dibuat dengan malam dan canting tradisional.', 'Batik tulis autentik dari Solo (Surakarta) yang dibuat sepenuhnya dengan tangan oleh pengrajin batik bersertifikat. Motif Parang adalah salah satu motif batik tertua dan paling sakral dalam budaya Jawa, melambangkan kekuatan dan keberanian. Proses pembuatan menggunakan canting (alat tulis batik tradisional) dan malam (lilin batik) yang ditorehkan satu per satu di atas kain mori berkualitas tinggi. Pewarnaan menggunakan naphtol dan indigosol food-grade. Proses total: 14–21 hari per lembar. Panjang: 250cm, Lebar: 110cm. Tersedia sertifikat keaslian.', 750000, NULL, 'https://blog.knitto.co.id/wp-content/uploads/2025/06/Motif-Parang-Curigo.webp', 8, '2026-04-30 12:48:43'),
(6, 'keranjang-anyaman-bambu', 'Keranjang Anyaman Bambu', 'Anyaman', 'Keranjang serbaguna anyaman bambu pilihan, kuat, ringan, dan ramah lingkungan.', 'Keranjang anyaman dari bambu apus pilihan yang dipanen dari perkebunan bambu organik di Jawa Barat. Bambu diproses secara alami — direndam air sungai selama 2 minggu untuk menghilangkan zat pati, lalu dikeringkan di bawah sinar matahari. Teknik anyaman menggunakan pola silang ganda yang menghasilkan struktur kuat namun fleksibel. Finishing menggunakan cat air berbahan dasar air (water-based) yang aman dan ramah lingkungan. Cocok untuk keranjang laundry, belanja, atau dekorasi rumah. Ukuran: 35cm x 35cm x 40cm. Berat: 400 gram.', 120000, 'Promo', 'https://gw.alicdn.com/imgextra/O1CN015qiBsh275ipmRLeET_!!6000000007746-0-yinhe.jpg_540x540.jpg', 40, '2026-04-30 12:48:43');

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id`, `nama`, `kota`, `isi`, `created_at`) VALUES
(1, 'Rahayu', 'Jakarta', 'Tasnya cantik banget dan bahan rotan-nya terasa kuat dan premium. Sudah saya pakai ke banyak acara dan selalu dapat pujian!', '2026-04-30 12:48:43'),
(2, 'Dimas', 'Surabaya', 'Kain tenunnya luar biasa, warnanya alami dan motifnya detail sekali. Saya beli 3 dan akan beli lagi. Pengiriman juga cepat!', '2026-04-30 12:48:43'),
(3, 'Sinta', 'Bandung', 'Gerabah yang saya beli menjadi centerpiece di ruang tamu saya. Banyak tamu yang bertanya beli di mana. Kualitas luar biasa!', '2026-04-30 12:48:43'),
(4, 'Budi', 'Yogyakarta', 'Senang bisa mendukung pengrajin lokal sekaligus mendapatkan produk berkualitas tinggi. Ini belanja yang penuh makna.', '2026-04-30 12:48:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengrajin`
--
ALTER TABLE `pengrajin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengrajin`
--
ALTER TABLE `pengrajin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
