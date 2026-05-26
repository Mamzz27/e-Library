-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Bulan Mei 2026 pada 08.15
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e_library_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_fisik`
--

CREATE TABLE `buku_fisik` (
  `id_fisik` varchar(100) NOT NULL,
  `id_buku` int(11) DEFAULT NULL,
  `gambar_barcode` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','dipinjam','hilang') DEFAULT NULL,
  `kondisi` enum('baru','baik','cukup','rusak_ringan','rusak_berat') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku_fisik`
--

INSERT INTO `buku_fisik` (`id_fisik`, `id_buku`, `gambar_barcode`, `status`, `kondisi`) VALUES
('ANA-27-001', 27, NULL, 'tersedia', 'baru'),
('INV-001-A', 1, NULL, 'tersedia', ''),
('INV-001-B', 1, NULL, 'dipinjam', 'baik'),
('INV-001-C', 1, NULL, 'tersedia', 'baik'),
('INV-002-A', 2, NULL, 'tersedia', ''),
('INV-002-B', 2, NULL, 'tersedia', 'cukup'),
('INV-003-A', 3, NULL, 'tersedia', ''),
('INV-003-B', 3, NULL, 'tersedia', 'baik'),
('INV-004-A', 4, NULL, 'tersedia', ''),
('INV-005-A', 5, NULL, 'tersedia', 'rusak_ringan'),
('INV-005-B', 5, NULL, 'tersedia', 'baik'),
('PTD/ADL/I/0003', 3, NULL, 'dipinjam', 'baru'),
('PTD/ADL/IX/0005', 3, NULL, 'hilang', 'cukup'),
('PTD/ADL/V/0001', 3, NULL, 'tersedia', ''),
('PTD/ADL/VII/0002', 3, NULL, 'tersedia', 'baik'),
('PTD/ADL/XI/0004', 3, NULL, 'tersedia', 'baik'),
('PTD/ADL/XI/0006', 3, NULL, 'dipinjam', 'baru'),
('PTD/ANS/II/0002', 27, NULL, 'dipinjam', 'rusak_berat'),
('PTD/ANS/IX/0003', 27, NULL, 'tersedia', 'baru'),
('PTD/ANS/V/0001', 27, NULL, 'dipinjam', 'rusak_berat'),
('PTD/ANS/XII/0004', 27, NULL, 'tersedia', 'rusak_ringan'),
('PTD/ASG/II/0001', 19, NULL, 'tersedia', 'baru'),
('PTD/ASG/IV/0003', 19, NULL, 'tersedia', 'baru'),
('PTD/ASG/IX/0002', 19, NULL, 'dipinjam', 'baru'),
('PTD/BCD/I/0004', 25, NULL, 'tersedia', 'baik'),
('PTD/BCD/II/0001', 25, NULL, 'tersedia', 'baik'),
('PTD/BCD/VII/0002', 25, NULL, 'dipinjam', 'rusak_berat'),
('PTD/BCD/XI/0003', 25, NULL, 'tersedia', 'rusak_berat'),
('PTD/BDA/IV/0001', 24, NULL, 'tersedia', 'baru'),
('PTD/BDA/VI/0003', 24, NULL, 'tersedia', 'rusak_berat'),
('PTD/BDA/X/0002', 24, NULL, 'dipinjam', 'baik'),
('PTD/BDL/II/0001', 11, NULL, 'tersedia', 'rusak_berat'),
('PTD/BDL/IV/0004', 11, NULL, 'tersedia', 'rusak_ringan'),
('PTD/BDL/IX/0003', 11, NULL, 'hilang', 'baik'),
('PTD/BDL/V/0002', 11, NULL, 'tersedia', 'rusak_ringan'),
('PTD/BJS/I/0002', 9, NULL, 'dipinjam', 'rusak_berat'),
('PTD/BJS/IX/0003', 9, NULL, 'tersedia', 'cukup'),
('PTD/BJS/V/0001', 9, NULL, 'tersedia', 'baru'),
('PTD/BMC/X/0001', 2, NULL, 'dipinjam', 'baik'),
('PTD/BMC/X/0002', 2, NULL, 'dipinjam', 'rusak_ringan'),
('PTD/BMC/X/0003', 2, NULL, 'dipinjam', 'cukup'),
('PTD/CLC/II/0002', 21, NULL, 'dipinjam', 'cukup'),
('PTD/CLC/IX/0003', 21, NULL, 'tersedia', 'baik'),
('PTD/CLC/V/0001', 21, NULL, 'tersedia', 'baik'),
('PTD/CLC/XII/0004', 21, NULL, 'tersedia', 'cukup'),
('PTD/CSY/I/0001', 23, NULL, 'tersedia', 'baru'),
('PTD/CSY/V/0004', 23, NULL, 'hilang', 'baru'),
('PTD/CSY/VI/0002', 23, NULL, 'dipinjam', 'rusak_ringan'),
('PTD/CSY/X/0003', 23, NULL, 'tersedia', 'baru'),
('PTD/DLN/II/0003', 17, NULL, 'tersedia', 'cukup'),
('PTD/DLN/IV/0001', 17, NULL, 'tersedia', 'cukup'),
('PTD/DLN/VIII/0002', 17, NULL, 'dipinjam', 'rusak_berat'),
('PTD/DWD/II/0002', 4, NULL, 'dipinjam', 'cukup'),
('PTD/DWD/VI/0001', 4, NULL, 'tersedia', 'baru'),
('PTD/DWD/X/0003', 4, NULL, 'dipinjam', 'rusak_ringan'),
('PTD/EPI/II/0002', 30, NULL, 'dipinjam', 'rusak_berat'),
('PTD/EPI/V/0001', 30, NULL, 'tersedia', 'baru'),
('PTD/EPI/VII/0004', 30, NULL, 'tersedia', 'rusak_ringan'),
('PTD/EPI/X/0003', 30, NULL, 'tersedia', 'baru'),
('PTD/FLR/I/0004', 10, NULL, 'tersedia', 'rusak_berat'),
('PTD/FLR/III/0002', 10, NULL, 'dipinjam', 'cukup'),
('PTD/FLR/VIII/0001', 10, NULL, 'tersedia', 'rusak_berat'),
('PTD/FLR/X/0003', 10, NULL, 'tersedia', 'cukup'),
('PTD/FUS/I/0004', 20, NULL, 'hilang', 'rusak_berat'),
('PTD/FUS/III/0002', 20, NULL, 'dipinjam', 'baik'),
('PTD/FUS/VII/0001', 20, NULL, 'tersedia', 'baru'),
('PTD/FUS/XI/0003', 20, NULL, 'tersedia', 'baru'),
('PTD/HCM/II/0001', 8, NULL, 'tersedia', 'baik'),
('PTD/HCM/V/0002', 8, NULL, 'dipinjam', 'cukup'),
('PTD/HCM/XII/0003', 8, NULL, 'dipinjam', 'baru'),
('PTD/IOT/III/0001', 22, NULL, 'tersedia', 'baik'),
('PTD/IOT/V/0002', 22, NULL, 'dipinjam', 'baru'),
('PTD/IOT/VIII/0003', 22, NULL, 'tersedia', 'rusak_ringan'),
('PTD/JKP/II/0002', 13, NULL, 'dipinjam', 'cukup'),
('PTD/JKP/V/0001', 13, NULL, 'tersedia', 'rusak_ringan'),
('PTD/JKP/X/0003', 13, NULL, 'tersedia', 'cukup'),
('PTD/JUP/III/0004', 5, NULL, 'hilang', 'baik'),
('PTD/JUP/IV/0002', 5, NULL, 'dipinjam', 'cukup'),
('PTD/JUP/VIII/0001', 5, NULL, 'tersedia', 'cukup'),
('PTD/JUP/XI/0003', 5, NULL, 'tersedia', 'baik'),
('PTD/KBT/III/0002', 15, NULL, 'dipinjam', 'cukup'),
('PTD/KBT/V/0001', 15, NULL, 'tersedia', 'baru'),
('PTD/KBT/XI/0003', 15, NULL, 'tersedia', 'rusak_berat'),
('PTD/KSM/I/0004', 12, NULL, 'tersedia', 'baik'),
('PTD/KSM/III/0003', 12, NULL, 'tersedia', 'rusak_berat'),
('PTD/KSM/VI/0001', 12, NULL, 'tersedia', 'baik'),
('PTD/KSM/X/0002', 12, NULL, 'dipinjam', 'baik'),
('PTD/MLG/I/0004', 16, NULL, 'hilang', 'rusak_ringan'),
('PTD/MLG/III/0001', 16, NULL, 'tersedia', 'rusak_ringan'),
('PTD/MLG/VII/0002', 16, NULL, 'dipinjam', 'cukup'),
('PTD/MLG/X/0003', 16, NULL, 'tersedia', 'rusak_berat'),
('PTD/MPT/I/0003', 28, NULL, 'tersedia', 'baik'),
('PTD/MPT/IV/0001', 28, NULL, 'tersedia', 'cukup'),
('PTD/MPT/VII/0002', 28, NULL, 'dipinjam', 'baru'),
('PTD/PDPHP/I/0004', 1, NULL, 'hilang', 'baik'),
('PTD/PDPHP/II/0002', 1, NULL, 'dipinjam', 'baru'),
('PTD/PDPHP/IV/0001', 1, NULL, 'dipinjam', 'cukup'),
('PTD/PDPHP/VIII/0003', 1, NULL, 'dipinjam', ''),
('PTD/PMB/I/0002', 18, NULL, 'dipinjam', 'cukup'),
('PTD/PMB/V/0004', 18, NULL, 'tersedia', 'baru'),
('PTD/PMB/VI/0001', 18, NULL, 'tersedia', 'baik'),
('PTD/PMB/X/0003', 18, NULL, 'tersedia', 'rusak_berat'),
('PTD/PPY/I/0005', 7, NULL, 'tersedia', 'cukup'),
('PTD/PPY/III/0001', 7, NULL, 'tersedia', 'baik'),
('PTD/PPY/VI/0004', 7, NULL, 'hilang', 'rusak_ringan'),
('PTD/PPY/VIII/0002', 7, NULL, 'dipinjam', 'rusak_ringan'),
('PTD/PPY/X/0003', 7, NULL, 'tersedia', 'rusak_ringan'),
('PTD/RPL/III/0002', 26, NULL, 'dipinjam', 'baik'),
('PTD/RPL/VI/0001', 26, NULL, 'tersedia', 'cukup'),
('PTD/RPL/X/0003', 26, NULL, 'tersedia', 'baik'),
('PTD/SDT/I/0001', 6, NULL, 'dipinjam', 'baik'),
('PTD/SDT/V/0002', 6, NULL, 'dipinjam', 'rusak_berat'),
('PTD/SDT/VII/0003', 6, NULL, 'tersedia', 'rusak_berat'),
('PTD/SOP/I/0001', 14, NULL, 'tersedia', 'cukup'),
('PTD/SOP/VI/0002', 14, NULL, 'dipinjam', 'rusak_berat'),
('PTD/SOP/VIII/0004', 14, NULL, 'tersedia', 'rusak_ringan'),
('PTD/SOP/X/0003', 14, NULL, 'hilang', 'rusak_berat'),
('PTD/UIX/I/0004', 29, NULL, 'hilang', 'rusak_ringan'),
('PTD/UIX/III/0001', 29, NULL, 'tersedia', 'cukup'),
('PTD/UIX/VI/0002', 29, NULL, 'dipinjam', 'baik'),
('PTD/UIX/X/0003', 29, NULL, 'tersedia', 'rusak_berat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_siswa`
--

CREATE TABLE `data_siswa` (
  `nisn` varchar(13) NOT NULL,
  `nama_lengkap` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_siswa`
--

INSERT INTO `data_siswa` (`nisn`, `nama_lengkap`) VALUES
('0012345001', 'Aldi Firmansyah'),
('0012345002', 'Bunga Ramadhani'),
('0012345003', 'Cahyo Nugroho'),
('0012345004', 'Dina Pertiwi'),
('0012345005', 'Eko Prasetyo'),
('0012345006', 'Fitria Rahayu'),
('0012345007', 'Galang Ramadhan'),
('0012345008', 'Hani Safitri'),
('0012345009', 'Indra Wijaya'),
('0012345010', 'Joko Saputra'),
('0012345011', 'Kevin Hartono'),
('0012345012', 'Lina Marlina'),
('0012345013', 'Maya Sari'),
('0012345014', 'Nisa Khairunnisa'),
('0012345015', 'Oki Firmansyah'),
('0012345016', 'Putri Rahmah'),
('0012345017', 'Randi Kurniawan'),
('0012345018', 'Salsa Nabila'),
('0012345019', 'Taufik Akbar'),
('0012345020', 'Umar Faruq'),
('0012345021', 'Vina Oktaviani'),
('0012345022', 'Wahyu Setiawan'),
('0012345023', 'Xena Aulia'),
('0012345024', 'Yoga Pradana'),
('0012345025', 'Zahra Nabila'),
('0012345026', 'Aditya Surya'),
('0012345027', 'Bella Kartika'),
('0012345028', 'Candra Kusuma'),
('0012345029', 'Dimas Pratama'),
('0012345030', 'Elsa Permata'),
('0012345031', 'Fajar Hidayat'),
('0012345032', 'Gita Puspita'),
('0012345033', 'Hendra Gunawan'),
('0012345034', 'Ika Nurjanah'),
('0012345035', 'Johan Pratama'),
('0012345036', 'Kartika Dewi'),
('0012345037', 'Lutfi Maulana'),
('0012345038', 'Mega Wulandari'),
('0012345039', 'Nanda Putra'),
('0012345040', 'Olivia Putri'),
('0012345041', 'Panji Setiawan'),
('0012345042', 'Qori Amalia'),
('0012345043', 'Rizky Pratama'),
('0012345044', 'Siti Rahmawati'),
('0012345045', 'Teguh Santoso'),
('0012345046', 'Ulfa Hasanah'),
('0012345047', 'Vicky Maulana'),
('0012345048', 'Winda Sari'),
('0012345049', 'Yusuf Hidayat'),
('0012345050', 'Zulfa Amira'),
('1', 'Administrator');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pinjam`
--

CREATE TABLE `detail_pinjam` (
  `id_detail` int(11) NOT NULL,
  `id_pinjam` int(11) DEFAULT NULL,
  `id_fisik` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pinjam`
--

INSERT INTO `detail_pinjam` (`id_detail`, `id_pinjam`, `id_fisik`) VALUES
(8, 6, 'PTD/ADL/I/0003'),
(9, 7, 'PTD/ADL/V/0001'),
(10, 8, 'INV-001-A'),
(11, 8, 'INV-002-A'),
(12, 9, 'INV-003-A'),
(13, 10, 'INV-004-A'),
(14, 11, 'INV-001-B'),
(15, 12, 'INV-005-A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_buku` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id`, `id_user`, `id_buku`) VALUES
(9, 11, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tanggal_pinjam` datetime DEFAULT NULL,
  `tanggal_jatuhtempo` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `id_user`, `tanggal_pinjam`, `tanggal_jatuhtempo`, `tanggal_kembali`) VALUES
(6, 11, '2026-05-19 08:39:34', '2026-05-20', NULL),
(7, 11, '2026-05-20 04:50:55', '2026-05-21', '2026-05-20'),
(8, 11, '2026-05-02 00:00:00', '2026-05-05', '2026-05-20'),
(9, 13, '2026-05-12 00:00:00', '2026-05-15', '2026-05-20'),
(10, 14, '2026-05-16 00:00:00', '2026-05-19', '2026-05-20'),
(11, 15, '2026-05-16 00:00:00', '2026-05-23', NULL),
(12, 16, '2026-04-30 00:00:00', '2026-05-07', '2026-05-14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_parameter` varchar(50) DEFAULT NULL,
  `nilai_parameter` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_parameter`, `nilai_parameter`) VALUES
(1, 'denda_per_hari', '10000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_kembali` int(11) NOT NULL,
  `id_pinjam` int(11) DEFAULT NULL,
  `hari_telat` int(11) DEFAULT 0,
  `total_denda` decimal(10,2) DEFAULT 0.00,
  `status_bayar` enum('belum_bayar','lunas') DEFAULT 'belum_bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id_kembali`, `id_pinjam`, `hari_telat`, `total_denda`, `status_bayar`) VALUES
(3, 12, 7, 70000.00, 'lunas'),
(4, 8, 15, 150000.00, 'lunas'),
(5, 7, 0, 0.00, 'lunas'),
(6, 9, 5, 50000.00, 'lunas'),
(7, 10, 1, 10000.00, 'lunas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_pembayaran_denda`
--

CREATE TABLE `riwayat_pembayaran_denda` (
  `id_bayar` int(11) NOT NULL,
  `id_pinjam` int(11) NOT NULL COMMENT 'Transaksi peminjaman yang dikenai denda',
  `id_user` int(11) NOT NULL COMMENT 'Anggota / siswa yang bayar denda',
  `id_petugas` int(11) NOT NULL COMMENT 'Petugas yang memproses pembayaran',
  `total_denda` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Jumlah yang dibayarkan',
  `tanggal_bayar` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Waktu saat petugas pencet Bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_pembayaran_denda`
--

INSERT INTO `riwayat_pembayaran_denda` (`id_bayar`, `id_pinjam`, `id_user`, `id_petugas`, `total_denda`, `tanggal_bayar`) VALUES
(1, 12, 16, 18, 14000.00, '2026-05-14 09:52:02'),
(2, 9, 13, 11, 50000.00, '2026-05-20 10:06:54'),
(3, 8, 11, 20, 150000.00, '2026-05-20 10:14:26'),
(4, 10, 14, 20, 10000.00, '2026-05-20 10:19:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `iduser` int(11) NOT NULL,
  `nisn` varchar(13) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('administrator','petugas','anggota') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`iduser`, `nisn`, `username`, `email`, `password`, `role`) VALUES
(11, '0012345001', 'aldi_f', 'andi123@gmail.com', '$2y$10$hRbSAuSjuwcWEpkOBB/ftOChlJwoWp1oDccuhKtThhxZ1LFDnO8Bm', 'administrator'),
(13, '0012345002', 'bunga_r', 'bunga@siswa.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota'),
(14, '0012345003', 'cahyo_n', 'cahyo@siswa.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota'),
(15, '0012345004', 'dina_p', 'dina@siswa.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota'),
(16, '0012345005', 'eko_prs', 'eko@siswa.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'anggota'),
(18, NULL, 'petugas_budi', 'budi@perpus.sch.id', '$2y$10$LNbJKsin93MOxgvFcGp4teU0yl0LJNth9pLb4FpaudfZHqy5BQea2', 'petugas'),
(19, NULL, 'petugas_sari', 'sari@perpus.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petugas'),
(20, NULL, 'petugas_ani', 'ani.perpus@gmail.com', '$2y$10$LNbJKsin93MOxgvFcGp4teU0yl0LJNth9pLb4FpaudfZHqy5BQea2', 'petugas'),
(21, NULL, 'petugas_budi', 'budi.perpus@gmail.com', '$2y$10$LNbJKsin93MOxgvFcGp4teU0yl0LJNth9pLb4FpaudfZHqy5BQea2', 'petugas'),
(22, NULL, 'petugas_citra', 'citra.perpus@gmail.com', '$2y$10$LNbJKsin93MOxgvFcGp4teU0yl0LJNth9pLb4FpaudfZHqy5BQea2', 'petugas');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku_fisik`
--
ALTER TABLE `buku_fisik`
  ADD PRIMARY KEY (`id_fisik`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `data_siswa`
--
ALTER TABLE `data_siswa`
  ADD PRIMARY KEY (`nisn`);

--
-- Indeks untuk tabel `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pinjam` (`id_pinjam`),
  ADD KEY `id_fisik` (`id_fisik`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `peminjaman_ibfk_1` (`id_user`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_parameter` (`nama_parameter`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_kembali`),
  ADD KEY `id_pinjam` (`id_pinjam`);

--
-- Indeks untuk tabel `riwayat_pembayaran_denda`
--
ALTER TABLE `riwayat_pembayaran_denda`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `fk_rpd_pinjam` (`id_pinjam`),
  ADD KEY `fk_rpd_user` (`id_user`),
  ADD KEY `fk_rpd_petugas` (`id_petugas`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`iduser`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_kembali` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `riwayat_pembayaran_denda`
--
ALTER TABLE `riwayat_pembayaran_denda`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku_fisik`
--
ALTER TABLE `buku_fisik`
  ADD CONSTRAINT `buku_fisik_ibfk_1` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD CONSTRAINT `detail_pinjam_ibfk_1` FOREIGN KEY (`id_pinjam`) REFERENCES `peminjaman` (`id_pinjam`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_pinjam_ibfk_2` FOREIGN KEY (`id_fisik`) REFERENCES `buku_fisik` (`id_fisik`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`iduser`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_pinjam`) REFERENCES `peminjaman` (`id_pinjam`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_pembayaran_denda`
--
ALTER TABLE `riwayat_pembayaran_denda`
  ADD CONSTRAINT `fk_rpd_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `users` (`iduser`),
  ADD CONSTRAINT `fk_rpd_pinjam` FOREIGN KEY (`id_pinjam`) REFERENCES `peminjaman` (`id_pinjam`),
  ADD CONSTRAINT `fk_rpd_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`iduser`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`nisn`) REFERENCES `data_siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
