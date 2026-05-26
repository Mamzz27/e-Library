<?php
include 'config.php';

// Pastikan user sudah login untuk bisa interaksi dengan keranjang
$is_logged_in = isset($_SESSION['iduser']);
$id_buku = $_GET['id'];

// 1. Ambil Data Master Buku
$query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($query_buku);

// Jika ID buku tidak ditemukan
if (!$buku) {
    echo "<script>alert('Buku tidak ditemukan'); window.location='katalog.php';</script>";
    exit;
}

// 2. Hitung Stok Tersedia (Hanya untuk informasi/tampilan saja)
$sql_stok = "SELECT COUNT(*) as total FROM buku_fisik WHERE id_buku = '$id_buku' AND status = 'tersedia'";
$res_stok = mysqli_query($conn, $sql_stok);
$stok_data = mysqli_fetch_assoc($res_stok);
$stok_count = $stok_data['total'];

// 3. Cek apakah JUDUL buku ini sudah ada di keranjang user
$sudah_di_keranjang = false;
if ($is_logged_in) {
    $id_user = $_SESSION['iduser'];
    $cek_keranjang = mysqli_query($conn, "SELECT id FROM keranjang WHERE id_user = '$id_user' AND id_buku = '$id_buku'");

    if (mysqli_num_rows($cek_keranjang) > 0) {
        $sudah_di_keranjang = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?php echo $buku['judul']; ?> | Detail Buku</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 mb-5">
        <div class="row bg-white p-4 shadow-sm rounded">
            <!-- Segmen 1: Gambar Sampul Besar -->
            <div class="col-md-4 text-center">
                <img src="img/buku/<?php echo $buku['gambar_sampul']; ?>" class="img-fluid rounded shadow" style="max-height: 550px;">
            </div>

            <div class="col-md-8">
                <!-- Segmen 2: Judul Besar -->
                <h1 class="display-5 fw-bold text-primary"><?php echo $buku['judul']; ?></h1>
                <!-- Judul Penulis (Heading 3 sesuai permintaan) -->
                <h3 class="text-secondary fw-normal">Author : <?php echo $buku['penulis']; ?></h3>
                <hr>

                <!-- Segmen 3: Detail Koleksi -->
                <div class="row">
                    <div class="col-md-7">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Penerbit</td>
                                <td>: <?php echo $buku['penerbit']; ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tahun Terbit</td>
                                <td>: <?php echo date('Y', strtotime($buku['tahun_terbit'])); ?></td>
                            </tr>
                        </table>
                        <h5 class="mt-4">Deskripsi :</h5>
                        <p class="text-secondary" style="text-align: justify; line-height: 1.6;">
                            <?php echo nl2br($buku['deskripsi']); ?>
                        </p>
                    </div>

                    <div class="col-md-5">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center">
                                <p class="mb-1">Status Ketersediaan :</p>
                                <h4 class="fw-bold <?php echo ($stok_count > 0) ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $stok_count; ?> Unit Tersedia
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Segmen 4: Tombol-tombol -->
                <div class="mt-5 border-top pt-4">
                    <?php if (!$is_logged_in): ?>
                        <div class="alert alert-warning">
                            Silakan <a href="login.php" class="fw-bold">Login</a> untuk meminjam buku ini secara mandiri.
                        </div>
                    <?php else: ?>
                        <?php if ($sudah_di_keranjang): ?>
                            <button class="btn btn-secondary btn-lg px-5 py-3" disabled>
                                Buku Sudah di Keranjang
                            </button>
                        <?php elseif ($stok_count > 0): ?>
                            <form action="proses_keranjang.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">

                                <button type="submit" name="add_to_cart" class="btn btn-warning btn-lg px-4 py-3 me-2">
                                    + Masukkan Keranjang
                                </button>
                                <button type="submit" name="direct_borrow" class="btn btn-primary btn-lg px-4 py-3">
                                    Pinjam Langsung
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-danger btn-lg px-5 py-3" disabled>Maaf, Stok Habis</button>
                        <?php endif; ?>
                    <?php endif; ?>

                    <a href="katalog.php" class="btn btn-outline-secondary btn-lg px-4 py-3 ms-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>