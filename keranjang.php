<?php
include 'config.php';

if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['iduser'];

// Proses Hapus Item
if (isset($_GET['hapus'])) {
    $id_keranjang = (int)$_GET['hapus'];
    
    $stmt = $conn->prepare("DELETE FROM keranjang WHERE id = ? AND id_user = ?");
    $stmt->bind_param("ii", $id_keranjang, $id_user);
    $stmt->execute();
    $stmt->close();
    
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Keranjang Pinjam | E-Library</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stok-habis {
            background-color: #f8f9fa;
            color: #adb5bd;
            filter: grayscale(100%);
            opacity: 0.6;
        }

        .stok-habis input {
            pointer-events: none;
        }

        .warning-rusak {
            font-size: 0.8rem;
            color: #856404;
            background-color: #fff3cd;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 5px;
        }
    </style>
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <form action="proses_checkout.php" method="POST">
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between">
                            <h4 class="mb-0">Daftar Pinjam</h4>
                            <span class="text-muted small">Pilih buku yang ingin difinalisasi</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50" class="text-center">#</th>
                                        <th>Informasi Buku</th>
                                        <th width="80" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($conn, "SELECT k.id as id_k, b.judul, b.id_buku,
                                     (SELECT COUNT(*) FROM buku_fisik bf WHERE bf.id_buku = b.id_buku AND bf.status = 'tersedia') as stok_ready
                                     FROM keranjang k 
                                     JOIN buku b ON k.id_buku = b.id_buku 
                                     WHERE k.id_user = '$id_user'");

                                    if (mysqli_num_rows($query) == 0) {
                                        echo "<tr><td colspan='3' class='text-center py-4 text-muted'>Keranjang kosong. <a href='katalog.php'>Cari buku?</a></td></tr>";
                                    }

                                    while ($item = mysqli_fetch_assoc($query)) :
                                        $is_empty = ($item['stok_ready'] <= 0);

                                        // CEK KONDISI: Apakah ada yang bagus?
                                        $id_buku_item = $item['id_buku'];
                                        $cek_kondisi = mysqli_query($conn, "SELECT kondisi FROM buku_fisik 
                                                                           WHERE id_buku = '$id_buku_item' AND status = 'tersedia' 
                                                                           ORDER BY kondisi ASC LIMIT 1");
                                        $data_kondisi = mysqli_fetch_assoc($cek_kondisi);
                                        $kondisi_terbaik = $data_kondisi['kondisi'] ?? '';
                                    ?>
                                        <tr class="<?php echo $is_empty ? 'stok-habis' : ''; ?>">
                                            <td class="text-center">
                                                <input type="checkbox" name="pilih_item[]" value="<?php echo $item['id_k']; ?>"
                                                    class="form-check-input" <?php echo $is_empty ? 'disabled' : ''; ?>>
                                            </td>
                                            <td>
                                                <span class="fw-bold"><?php echo $item['judul']; ?></span><br>

                                                <?php if ($is_empty): ?>
                                                    <small class="text-danger">Maaf, buku ini baru saja habis.</small>
                                                <?php else: ?>
                                                    <small class="text-success">Tersedia: <?php echo $item['stok_ready']; ?> unit</small>

                                                    <?php if ($kondisi_terbaik == 'rusak_ringan' || $kondisi_terbaik == 'rusak_berat'): ?>
                                                        <div class="warning-rusak">
                                                            ⚠️ Hanya tersedia kondisi <strong>Rusak</strong>.
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="setuju_rusak[]" value="<?php echo $item['id_k']; ?>" required>
                                                                <label class="form-check-label small">Saya bersedia meminjam kondisi ini.</label>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>

                                            <td class="text-center">
                                                <a href="keranjang.php?hapus=<?php echo $item['id_k']; ?>" class="btn btn-sm btn-link text-danger">Hapus</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm border-primary">
                        <div class="card-body">
                            <h5>Finalisasi Pinjam</h5>
                            <div class="mb-3 mt-3">
                                <label class="small text-muted">Durasi Pinjam</label>
                                <div class="input-group">
                                    <input type="number" name="durasi" class="form-control" value="3" min="1" max="14">
                                    <span class="input-group-text">Hari</span>
                                </div>
                            </div>
                            <button type="submit" name="fix_pinjam" class="btn btn-primary w-100 py-2">
                                Fix Pinjam Sekarang
                            </button>
                            <p class="mt-3 small text-muted">
                                * Hanya item yang <b>diceklis</b> dan <b>memiliki stok</b> yang akan diproses ke sistem.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

</body>

</html>