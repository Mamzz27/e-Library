<?php
include '../config.php';

// Pastikan yang akses adalah petugas atau administrator
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    echo "<script>alert('Akses ditolak!'); window.location='../index.php';</script>";
    exit;
}

if (isset($_POST['bayar_denda']) && isset($_POST['id_kembali'])) {

    $id_kembali  = (int)$_POST['id_kembali'];
    $id_petugas  = (int)$_SESSION['iduser']; // Siapa yang pencet tombol

    if ($id_kembali <= 0) {
        echo "<script>alert('ID tidak valid!'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";
        exit;
    }

    // Ambil data dari tabel pengembalian JOIN peminjaman untuk dapat id_user & total_denda
    $stmt = $conn->prepare("
        SELECT pg.id_kembali, pg.total_denda, pg.status_bayar, p.id_pinjam, p.id_user
        FROM pengembalian pg
        JOIN peminjaman p ON pg.id_pinjam = p.id_pinjam
        WHERE pg.id_kembali = ?
    ");
    $stmt->bind_param("i", $id_kembali);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Data pengembalian tidak ditemukan!'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";
        $stmt->close();
        exit;
    }

    $data = $result->fetch_assoc();
    $stmt->close();

    // Cegah bayar dua kali
    if ($data['status_bayar'] === 'lunas') {
        echo "<script>alert('Denda ini sudah lunas sebelumnya.'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";
        exit;
    }

    $id_pinjam   = (int)$data['id_pinjam'];
    $id_user     = (int)$data['id_user'];
    $total_denda = (float)$data['total_denda'];

    // Jalankan dalam transaksi agar konsisten
    $conn->begin_transaction();

    try {
        // 1. Catat ke riwayat_pembayaran_denda
        //    Kolom: id_pinjam, id_user (anggota), id_petugas (yang proses), total_denda, tanggal_bayar
        $stmt_insert = $conn->prepare("
            INSERT INTO riwayat_pembayaran_denda
                (id_pinjam, id_user, id_petugas, total_denda, tanggal_bayar)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt_insert->bind_param("iiid", $id_pinjam, $id_user, $id_petugas, $total_denda);
        $stmt_insert->execute();
        $stmt_insert->close();

        // 2. Update status_bayar di tabel pengembalian → lunas
        $stmt_update = $conn->prepare("
            UPDATE pengembalian SET status_bayar = 'lunas' WHERE id_kembali = ?
        ");
        $stmt_update->bind_param("i", $id_kembali);
        $stmt_update->execute();
        $stmt_update->close();

        $conn->commit();
        echo "<script>alert('Pembayaran denda berhasil dicatat!'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Gagal: " . addslashes($e->getMessage()) . "'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";
    }

} else {
    echo "<script>alert('Akses tidak valid!'); window.location='../petugas_dashboard.php?tab=riwayat';</script>";
}
?>