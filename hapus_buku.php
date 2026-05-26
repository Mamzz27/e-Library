<?php
include 'config.php';

// Proteksi akses
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Validasi: Cek apakah ada unit fisik dari buku ini yang sedang DIPINJAM
    $cek_pinjam = mysqli_query($conn, "SELECT id_fisik FROM buku_fisik 
                                       WHERE id_buku = '$id_buku' AND status = 'dipinjam'");

    if (mysqli_num_rows($cek_pinjam) > 0) {
        // Jika ada buku yang belum kembali, cegah penghapusan master
        echo "<script>
                alert('Gagal menghapus! Masih ada unit fisik buku ini yang sedang dipinjam siswa. Pastikan semua buku kembali dulu.'); 
                window.location='petugas_dashboard.php?tab=buku';
              </script>";
        exit;
    }

    // 2. Jika aman, proses hapus
    // Karena id_buku di tabel buku_fisik adalah FOREIGN KEY dengan ON DELETE SET NULL/CASCADE,
    // maka data unit fisiknya akan ikut terkelola otomatis oleh database.

    // Opsional: Hapus file gambar sampul dari folder img agar tidak menumpuk
    $query_gambar = mysqli_query($conn, "SELECT gambar_sampul FROM buku WHERE id_buku = '$id_buku'");
    $data_buku = mysqli_fetch_assoc($query_gambar);
    if ($data_buku['gambar_sampul'] != 'default.jpg') {
        unlink("img/" . $data_buku['gambar_sampul']);
    }

    $hapus = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id_buku'");

    if ($hapus) {
        echo "<script>alert('Master buku dan seluruh unit fisiknya berhasil dihapus.'); window.location='petugas_dashboard.php?tab=buku';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data buku.'); window.location='petugas_dashboard.php?tab=buku';</script>";
    }
} else {
    header("Location: petugas_dashboard.php?tab=buku");
}
