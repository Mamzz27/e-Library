<?php
include 'config.php';

// Pastikan yang akses sudah login
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add_to_cart'])) {
    $id_user = $_SESSION['iduser'];
    $id_buku = (int)$_POST['id_buku'];

    // Validasi id_buku
    if ($id_buku <= 0) {
        echo "<script>alert('ID buku tidak valid!'); window.location='katalog.php';</script>";
        exit;
    }

    // Cek dulu apakah buku ini sudah ada di keranjang user tersebut dengan prepared statement
    $stmt = $conn->prepare("SELECT id FROM keranjang WHERE id_user = ? AND id_buku = ?");
    $stmt->bind_param("ii", $id_user, $id_buku);
    $stmt->execute();
    $cek = $stmt->get_result();

    if ($cek->num_rows == 0) {
        // Jika belum ada, masukkan ke keranjang dengan prepared statement
        $insert = $conn->prepare("INSERT INTO keranjang (id_user, id_buku) VALUES (?, ?)");
        $insert->bind_param("ii", $id_user, $id_buku);

        if ($insert->execute()) {
            echo "<script>alert('Buku berhasil ditambahkan ke daftar pinjam!'); window.location='katalog.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan buku: " . addslashes($insert->error) . "'); window.location='katalog.php';</script>";
        }
        $insert->close();
    } else {
        echo "<script>alert('Buku sudah ada di daftar pinjam.'); window.location='katalog.php';</script>";
    }
    $stmt->close();
}

// Handler untuk "Pinjam Langsung" (Direct Borrow)
if (isset($_POST['direct_borrow'])) {
    $id_user = $_SESSION['iduser'];
    $id_buku = (int)$_POST['id_buku'];

    // Validasi id_buku
    if ($id_buku <= 0) {
        echo "<script>alert('ID buku tidak valid!'); window.location='katalog.php';</script>";
        exit;
    }

    // Cek apakah buku sudah ada di keranjang
    $stmt = $conn->prepare("SELECT id FROM keranjang WHERE id_user = ? AND id_buku = ?");
    $stmt->bind_param("ii", $id_user, $id_buku);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika belum ada di keranjang, masukkan dulu
    if ($result->num_rows == 0) {
        $insert = $conn->prepare("INSERT INTO keranjang (id_user, id_buku) VALUES (?, ?)");
        $insert->bind_param("ii", $id_user, $id_buku);

        if (!$insert->execute()) {
            echo "<script>alert('Gagal menambahkan ke keranjang: " . addslashes($insert->error) . "'); window.location='katalog.php';</script>";
            exit;
        }
        $insert->close();
    }

    $stmt->close();

    // Redirect ke halaman checkout untuk memilih durasi peminjaman
    header("Location: keranjang.php?action=checkout");
    exit;
}
