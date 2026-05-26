<?php
include 'config.php';

// Proteksi akses
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    header("Location: index.php");
    exit;
}

// Ambil ID Buku
if (!isset($_GET['id'])) {
    header("Location: petugas_dashboard.php?tab=buku");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);

// 1. Ambil data lama buku
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='petugas_dashboard.php?tab=buku';</script>";
    exit;
}

// 2. Proses Update Data
if (isset($_POST['update_buku'])) {
    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis    = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit   = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun      = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $gambar_lama = $data['gambar_sampul'];
    $gambar_baru = $_FILES['gambar_sampul']['name'];

    if ($gambar_baru != "") {
        // Jika upload gambar baru
        $nama_file_baru = time() . "_" . $gambar_baru;
        move_uploaded_file($_FILES['gambar_sampul']['tmp_name'], 'img/buku/' . $nama_file_baru);
        
        // Hapus gambar lama dari folder (kecuali default.jpg)
        if ($gambar_lama != "default.jpg" && file_exists("img/buku/" . $gambar_lama)) {
            unlink("img/buku/" . $gambar_lama);
        }
        $gambar_final = $nama_file_baru;
    } else {
        // Jika tidak ganti gambar, pakai yang lama
        $gambar_final = $gambar_lama;
    }

    $sql_update = "UPDATE buku SET 
                    judul = '$judul', 
                    penulis = '$penulis', 
                    penerbit = '$penerbit', 
                    tahun_terbit = '$tahun', 
                    gambar_sampul = '$gambar_final', 
                    deskripsi = '$deskripsi' 
                   WHERE id_buku = '$id_buku'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Data buku berhasil diperbarui!'); window.location='petugas_dashboard.php?tab=buku';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - <?= $data['judul'] ?></title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-start">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="mb-0 fw-bold">Edit Master Data Buku</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penulis</label>
                                    <input type="text" name="penulis" class="form-control" value="<?= $data['penulis'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control" value="<?= $data['penerbit'] ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tahun Terbit</label>
                                    <input type="date" name="tahun_terbit" class="form-control" value="<?= $data['tahun_terbit'] ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Ganti Sampul (Kosongkan jika tidak diganti)</label>
                                    <input type="file" name="gambar_sampul" class="form-control" accept="image/*">
                                    <small class="text-muted">Sampul saat ini: <?= $data['gambar_sampul'] ?></small>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="5"><?= $data['deskripsi'] ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between border-top pt-3">
                                <a href="petugas_dashboard.php?tab=buku" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" name="update_buku" class="btn btn-warning px-4 fw-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light small fw-bold">Preview Sampul Saat Ini</div>
                    <div class="card-body text-center">
                        <img src="img/buku/<?= $data['gambar_sampul'] ?>" class="img-fluid rounded shadow-sm" style="max-height: 300px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
