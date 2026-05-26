-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 14 Apr 2026 pada 06.24
-- Versi server: 8.0.42
-- Versi PHP: 8.2.28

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
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` int NOT NULL,
  `judul` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `penulis` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `penerbit` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_terbit` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gambar_sampul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `gambar_sampul`, `deskripsi`) VALUES
(1, 'Pemrograman Dasar PHP', 'Andi Nugroho', 'Informatika Press', '2018-01-01', 'img/buku/sampul1.jpeg', 'Pada zaman sekarang, pemrograman web semakin diminati oleh banyak orang. Salah satu bahasa pemrograman yang digunakan pada web development adalah bahasa PHP. buku ini akan mengupas secara tuntas bagaiman struktur kode PHP, logika, dan tutorial dasar yang dapat membantu Anda lebih mudah memahami bahasa PHP.'),
(2, 'Belajar MySQL Cepat', 'Rizky Pratama', 'Media Data', '2019-01-01', '', ''),
(3, 'Algoritma dan Logika', 'Siti Rahmawati', 'Cerdas Ilmu', '2017-01-01', '', ''),
(4, 'Dasar Web Development', 'Budi Santoso', 'Tekno Media', '2020-01-01', '', ''),
(5, 'Java untuk Pemula', 'Ahmad Fauzi', 'Coding Books', '2021-01-01', '', ''),
(6, 'Struktur Data', 'Dimas Pratama', 'Informatika Press', '2016-01-01', '', ''),
(7, 'Pemrograman Python', 'Lutfi Maulana', 'Tekno Media', '2022-01-01', '', ''),
(8, 'HTML & CSS Modern', 'Citra Lestari', 'Media Data', '2020-01-01', '', ''),
(9, 'Belajar JavaScript', 'Galang Ramadhan', 'Coding Books', '2021-01-01', '', ''),
(10, 'Framework Laravel', 'Fajar Hidayat', 'Informatika Press', '2023-01-01', '', ''),
(11, 'Basis Data Lanjut', 'Indra Wijaya', 'Cerdas Ilmu', '2019-01-01', '', ''),
(12, 'Keamanan Sistem', 'Randi Kurniawan', 'Tekno Media', '2018-01-01', '', ''),
(13, 'Jaringan Komputer', 'Wahyu Setiawan', 'Media Data', '2017-01-01', '', ''),
(14, 'Sistem Operasi', 'Yoga Pradana', 'Informatika Press', '2016-01-01', '', ''),
(15, 'Kecerdasan Buatan', 'Kevin Hartono', 'Coding Books', '2022-01-01', '', ''),
(16, 'Machine Learning', 'Aditya Surya', 'Tekno Media', '2023-01-01', '', ''),
(17, 'Deep Learning', 'Bella Kartika', 'Cerdas Ilmu', '2024-01-01', '', ''),
(18, 'Pemrograman Mobile', 'Vina Oktaviani', 'Media Data', '2021-01-01', '', ''),
(19, 'Android Studio Guide', 'Oki Firmansyah', 'Coding Books', '2020-01-01', '', ''),
(20, 'Flutter untuk Semua', 'Putri Rahmah', 'Informatika Press', '2022-01-01', '', ''),
(21, 'Cloud Computing', 'Taufik Akbar', 'Tekno Media', '2023-01-01', '', ''),
(22, 'Internet of Things', 'Umar Faruq', 'Media Data', '2022-01-01', '', ''),
(23, 'Cyber Security', 'Rizal Fikri', 'Cerdas Ilmu', '2021-01-01', '', ''),
(24, 'Big Data Analytics', 'Nisa Khairunnisa', 'Informatika Press', '2024-01-01', '', ''),
(25, 'Blockchain Dasar', 'Wildan Hakim', 'Coding Books', '2023-01-01', '', ''),
(26, 'Rekayasa Perangkat Lunak', 'Salsa Nabila', 'Tekno Media', '2019-01-01', '', ''),
(27, 'Analisis Sistem', 'Hani Safitri', 'Media Data', '2018-01-01', '', ''),
(28, 'Manajemen Proyek TI', 'Joko Saputra', 'Cerdas Ilmu', '2020-01-01', '', ''),
(29, 'UI UX Design', 'Maya Sari', 'Coding Books', '2021-01-01', '', ''),
(30, 'Etika Profesi IT', 'Dewi Anggraini', 'Informatika Press', '2017-01-01', '', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
