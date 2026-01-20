-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Jan 2026 pada 12.46
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_alvin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasi`
--

CREATE TABLE `destinasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasi`
--

INSERT INTO `destinasi` (`id`, `nama`, `lokasi`, `harga`, `deskripsi`, `gambar`, `status`) VALUES
(19, 'Gunung Merapi', 'Sleman, Yogyakarta', 50000, 'Nikmati pemandangan gunung berapi aktif dari dekat dengan Jeep Tour yang menantang.', 'merapi.jpeg', 'aktif'),
(20, 'Pantai Parangtritis', 'Bantul, Yogyakarta', 35000, 'Pantai legendaris dengan ombak besar dan pasir hitam yang eksotis.', 'parangtritis.jpg', 'aktif'),
(21, 'Obelix Sea View', 'Gunungkidul, Yogyakarta', 60000, 'Kawasan peristirahatan di langit jogja sambil menikmati indahnya lautan', 'obelix.jpg', 'aktif'),
(22, 'Goa Pindul', 'Gunungkidul, Yogyakarta', 85000, 'Petualangan tubing di sungai bawah tanah dengan stalaktit dan stalagmit yang menakjubkan.', 'goa_pindul.jpg', 'aktif'),
(23, 'Pantai Indrayanti', 'Gunungkidul, Yogyakarta', 40000, 'Pantai dengan pasir putih dan air biru jernih yang sempurna untuk bersantai.', 'pantai-indrayanti.jpg', 'aktif'),
(24, 'Hutan Pinus Mangunan', 'Bantul, Yogyakarta', 35000, 'Hutan pinus yang asri dengan spot foto instagramable dan udara segar.', 'hutan-pinus.jpg', 'aktif'),
(25, 'Obelix Village', 'Jalan Kaliuran', 25000, 'Ada Banyak Spot Foto Menarik Yang Instagramable', 'img-9322-6625e52ade948f7d85264282.jpg', 'aktif'),
(26, 'Kampung Wisata Taman Sari', 'Yogyakarta Kota', 25000, 'Bekas taman kerajaan dari abad ke-18 dengan kompleks pemandian bertingkat dan arsitektur yang indah.', 'unnamed.jpg', 'aktif'),
(27, 'Gembira Loka Zoo', 'Bantul, Yogyakarta', 80000, 'Dibuka pada 1956, kebun binatang 21 hektare dengan kolam sentuh, memberi makan hewan, naik gajah & unta.', 'unnamed (1).jpg', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('belum_dibaca','sudah_dibaca') DEFAULT 'belum_dibaca'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `subject`, `pesan`, `tanggal_kirim`, `status`) VALUES
(1, 'Budi Santoso', 'budi@gmail.com', 'Pertanyaan tentang promo', 'Selamat siang admin, saya ingin bertanya apakah ada promo untuk kunjungan grup 10 orang ke Goa Pindul bulan depan? Terima kasih.', '2024-11-10 03:30:00', 'sudah_dibaca'),
(4, 'Rudi Hartono', 'rudi.hartono@mail.com', 'Tanya jadwal', 'Apakah masih ada jadwal kunjungan ke Kalibiru untuk tanggal 25 Desember?', '2024-12-01 01:00:00', 'sudah_dibaca'),
(5, 'gipa', 'gipa@gmail.com', 'Laporan kendala', 'Saya mengalami kesulitan saat melakukan pemesanan tiket. Mohon bantuannya.', '2025-01-15 10:25:00', 'sudah_dibaca');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `kode_booking` varchar(30) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `tanggal_kunjungan` date DEFAULT NULL,
  `jumlah_tiket` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `destinasi` varchar(255) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('menunggu_pembayaran','menunggu_verifikasi','terverifikasi','dibatalkan') DEFAULT 'menunggu_pembayaran',
  `alasan_pembatalan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `kode_booking`, `name`, `email`, `telepon`, `tanggal_kunjungan`, `jumlah_tiket`, `total_harga`, `destinasi`, `metode_pembayaran`, `bukti_pembayaran`, `status`, `alasan_pembatalan`, `created_at`) VALUES
(64, 'JNG-20260120-001', 'alvin', 'alvin123@gmail.com', '0813234567890', '2026-01-21', 1, 80000, 'Gembira Loka Zoo', 'GOPAY (E-Wallet)', NULL, 'terverifikasi', NULL, '2026-01-20 10:55:33'),
(65, 'JNG-20260120-002', 'alvin', 'alvin123@gmail.com', '0813234567890', '2026-01-21', 1, 80000, 'Gembira Loka Zoo', 'GOPAY (E-Wallet)', 'bukti_JNG-20260120-002_1768909437.jpg', 'terverifikasi', NULL, '2026-01-20 11:43:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengunjung`
--

CREATE TABLE `pengunjung` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengunjung`
--

INSERT INTO `pengunjung` (`id`, `nama`, `email`, `password`, `telepon`, `tanggal_daftar`, `status`) VALUES
(20, 'alvin', 'alvin123@gmail.com', '$2y$10$0Cgk97HeP63VybprsgrI9eMjQBdsvLpemEogcZXmQEA3yuMg36pIO', '0813234567890', '2026-01-19 17:00:00', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `tanggal_daftar` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`id`, `nama`, `email`, `username`, `password`, `role`, `status`, `tanggal_daftar`) VALUES
(6, 'Alvin Alfido', 'alvin1234@gmail.com', 'alvin', '$2y$10$4PTPmDVuRBSykOeTieM3Lu61430utg.TXa70YmOLjJ9TE3t3pjMHa', 'admin', 'aktif', '2025-06-23 00:25:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`);

--
-- Indeks untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT untuk tabel `pengunjung`
--
ALTER TABLE `pengunjung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
