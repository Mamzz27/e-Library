<?php
include 'config.php';

// Proteksi halaman
if (!isset($_SESSION['iduser']) || ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'administrator')) {
    header("Location: index.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);

// 1. Ambil data master buku
$query_buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($query_buku);

if (!$buku) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location='petugas_dashboard.php?tab=buku';</script>";
    exit;
}

// 2. Proses Tambah Unit Secara Manual
if (isset($_POST['tambah_unit_manual'])) {
    $id_fisik_input = mysqli_real_escape_string($conn, $_POST['id_fisik_input']);
    $kondisi_awal   = $_POST['kondisi_awal'];

    // Cek apakah nomor inventaris sudah ada di database (karena Primary Key tidak boleh duplikat)
    $cek_id = mysqli_query($conn, "SELECT id_fisik FROM buku_fisik WHERE id_fisik = '$id_fisik_input'");

    if (mysqli_num_rows($cek_id) > 0) {
        echo "<script>alert('Error: Nomor Inventaris $id_fisik_input sudah digunakan oleh buku lain!');</script>";
    } else {
        $sql_ins = "INSERT INTO buku_fisik (id_fisik, id_buku, status, kondisi) 
                    VALUES ('$id_fisik_input', '$id_buku', 'tersedia', '$kondisi_awal')";

        if (mysqli_query($conn, $sql_ins)) {
            echo "<script>alert('Unit $id_fisik_input berhasil didaftarkan.'); window.location='kelola_unit.php?id=$id_buku';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan unit.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Unit - <?= $buku['judul'] ?></title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 text-start">
            <div>
                <h3 class="fw-bold text-primary"><?= $buku['judul'] ?></h3>
                <p class="text-muted mb-0">Input Nomor Inventaris Manual</p>
            </div>
            <a href="petugas_dashboard.php?tab=buku" class="btn btn-outline-secondary">Kembali</a>
        </div>

        <div class="row">
            <!-- PANEL KIRI: Form Input Manual -->
            <div class="col-md-4 text-start">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-dark text-white">Registrasi Unit Baru</div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nomor Inventaris (ID Fisik)</label>
                                <input type="text" name="id_fisik_input" class="form-control" placeholder="Contoh: BUKU-001-XYZ" required autofocus>
                                <small class="text-muted">Masukkan kode sesuai label/barcode pada buku.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Kondisi Awal</label>
                                <select name="kondisi_awal" class="form-select">
                                    <option value="Baru">Baru</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Cukup">cukup</option>
                                    <option value="Rusak_ringan">Rusak_ringan</option>
                                    <option value="Rusak_berat">Rusak_berat</option>
                                </select>
                            </div>
                            <button type="submit" name="tambah_unit_manual" class="btn btn-primary w-100">Daftarkan Unit</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm border-0 overflow-hidden">
                    <img src="img/buku/<?= $buku['gambar_sampul'] ?>" class="card-img-top" style="max-height: 250px; object-fit: contain; background: #fff;">
                    <div class="card-body bg-white border-top">
                        <small class="text-muted d-block">Penulis:</small>
                        <p class="fw-bold mb-0"><?= $buku['penulis'] ?></p>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: Daftar Unit Terdaftar -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start ps-4">Nomor Inventaris</th>
                                    <th>Kondisi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query_units = mysqli_query($conn, "SELECT * FROM buku_fisik WHERE id_buku = '$id_buku' ORDER BY id_fisik ASC");
                                if (mysqli_num_rows($query_units) > 0):
                                    while ($unit = mysqli_fetch_assoc($query_units)):
                                ?>
                                        <tr>
                                            <td class="text-start ps-4"><code class="fw-bold text-dark fs-6"><?= $unit['id_fisik'] ?></code></td>
                                            <td>
                                                <span class="badge <?= ($unit['kondisi'] == 'bagus') ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= strtoupper($unit['kondisi']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?= ($unit['status'] == 'tersedia') ? 'bg-info text-dark' : 'bg-secondary text-white' ?>">
                                                    <?= strtoupper($unit['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($unit['status'] == 'tersedia'): ?>
                                                    <a href="hapus_unit.php?id_fisik=<?= $unit['id_fisik'] ?>&id_buku=<?= $id_buku ?>"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Hapus unit <?= $unit['id_fisik'] ?>?')">Hapus</a>
                                                <?php else: ?>
                                                    <span class="text-muted small">Dipinjam</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile;
                                else: ?>
                                    <tr>
                                        <td colspan="4" class="py-5 text-muted">Belum ada unit fisik. Masukkan kode inventaris di samping.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>

</html>