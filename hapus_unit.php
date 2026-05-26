<?php
include 'config.php';

// Proteksi akses petugas
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id_fisik']) && isset($_GET['id_buku'])) {
    $id_fisik = mysqli_real_escape_string($conn, $_GET['id_fisik']);
    $id_buku  = mysqli_real_escape_string($conn, $_GET['id_buku']);

    // Validasi: Pastikan buku tidak sedang dipinjam sebelum dihapus
    $cek_status = mysqli_query($conn, "SELECT status FROM buku_fisik WHERE id_fisik = '$id_fisik'");
    $data = mysqli_fetch_assoc($cek_status);

    if ($data['status'] == 'tersedia') {
        $query_hapus = mysqli_query($conn, "DELETE FROM buku_fisik WHERE id_fisik = '$id_fisik'");

        if ($query_hapus) {
            echo "<script>alert('Unit $id_fisik berhasil dihapus.'); window.location='kelola_unit.php?id=$id_buku';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data.'); window.location='kelola_unit.php?id=$id_buku';</script>";
        }
    } else {
        echo "<script>alert('Gagal: Buku sedang dipinjam dan tidak boleh dihapus!'); window.location='kelola_unit.php?id=$id_buku';</script>";
    }
} else {
    header("Location: petugas_dashboard.php?tab=buku");
}
