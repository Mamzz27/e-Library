<?php
include 'config.php';

if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan_buku'])) {
    $judul        = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis      = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit     = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun        = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $deskripsi    = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Handle Upload Gambar
    $gambar = "default.jpg";
    if ($_FILES['gambar_sampul']['name']) {
        $gambar = time() . "_" . $_FILES['gambar_sampul']['name'];
        move_uploaded_file($_FILES['gambar_sampul']['tmp_name'], 'img/' . $gambar);
    }

    $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, gambar_sampul, deskripsi) 
            VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$gambar', '$deskripsi')";

    if (mysqli_query($conn, $sql)) {
        $id_baru = mysqli_insert_id($conn);
        // Langsung arahkan ke kelola_unit agar petugas bisa tambah fisiknya
        echo "<script>
                alert('Master buku berhasil ditambah! Sekarang silakan tambah unit fisiknya.'); 
                window.location='kelola_unit.php?id=$id_baru';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah master buku.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Master Buku</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Tambah Master Data Buku</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Buku</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penulis</label>
                                    <input type="text" name="penulis" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tahun Terbit</label>
                                    <input type="date" name="tahun_terbit" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Gambar Sampul</label>
                                    <input type="file" name="gambar_sampul" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4"></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="petugas_dashboard.php?tab=buku" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="simpan_buku" class="btn btn-primary px-4">Lanjut Kelola Unit →</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>