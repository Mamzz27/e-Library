<?php
include 'config.php';
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>";
    exit;
}

$tab = $_GET['tab'] ?? 'cek'; // Default ke tab cek

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas | Batch Mode</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2 class="mb-4 fw-bold">Panel Manajemen Petugas</h2>

        <!-- Navigasi Tab -->
        <ul class="nav nav-pills mb-4 bg-white p-2 rounded shadow-sm">
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'cek' ? 'active' : '' ?>" href="?tab=cek">Cek Peminjaman</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'daftar' ? 'active' : '' ?>" href="?tab=daftar">Daftar Peminjam Aktif</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'riwayat' ? 'active' : '' ?>" href="?tab=riwayat">Riwayat Selesai</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'buku' ? 'active' : '' ?>" href="?tab=buku">Kelola Master Buku</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'denda' ? 'active' : '' ?>" href="?tab=denda">
                    Rekap Denda
                    <span class="badge bg-danger ms-1">Rp</span>
                </a>
            </li>
        </ul>

        <!-- Konten Dinamis -->
        <div class="tab-content">
            <?php
            switch ($tab) {
                case 'cek':
                    include 'partials/tab_cek_pinjam.php';
                    break;
                case 'daftar':
                    include 'partials/tab_daftar_aktif.php';
                    break;
                case 'riwayat':
                    include 'partials/tab_riwayat.php';
                    break;
                case 'buku':
                    include 'partials/tab_kelola_buku.php';
                    break;
                case 'denda':
                    include 'partials/tab_rekap_denda.php';
                    break;
                default:
                    include 'partials/tab_cek_pinjam.php';
                    break;
            }
            ?>
        </div>
    </div>

    <script src="asset/js/bootstrap.bundle.min.js"></script>

</body>

</html>