<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library | Digital Library</title>
    <!-- Bootstrap CSS -->
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero-section {
            padding: 100px 0;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <!-- Hero Section -->
    <div class="container hero-section text-center">
        <h1 class="display-4 fw-bold text-primary">Selamat Datang di E-Library</h1>
        <p class="lead">Pilih buku favoritmu, booking secara mandiri, dan ambil di perpustakaan.</p>
        <hr class="my-4">
        <?php if (!isset($_SESSION['iduser'])): ?>
            <p>Belum punya akun anggota? Silakan daftar menggunakan NISN kamu.</p>
            <a class="btn btn-primary btn-lg" href="register.php" role="button">Daftar Anggota Baru</a>
        <?php else: ?>
            <p>Halo, <strong><?php echo $_SESSION['username']; ?></strong>! Silakan mulai meminjam buku.</p>
            <a class="btn btn-success btn-lg" href="katalog.php" role="button">Cari Buku Sekarang</a>

            <!-- Bagian Riwayat Peminjaman Aktif -->
            <div class="row justify-content-center mt-4">
                <div class="col-md-10">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Buku yang Sedang Kamu Pinjam</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th>ID Fisik</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $id_user = $_SESSION['iduser'];
                                    // Ambil data peminjaman yang belum dikembalikan (tanggal_kembali IS NULL)
                                    $query_aktif = mysqli_query($conn, "SELECT b.judul, dp.id_fisik, p.tanggal_pinjam, p.tanggal_jatuhtempo 
                                                   FROM peminjaman p
                                                   JOIN detail_pinjam dp ON p.id_pinjam = dp.id_pinjam
                                                   JOIN buku_fisik bf ON dp.id_fisik = bf.id_fisik
                                                   JOIN buku b ON bf.id_buku = b.id_buku
                                                   WHERE p.id_user = '$id_user' AND p.tanggal_kembali IS NULL
                                                   ORDER BY p.tanggal_pinjam DESC");

                                    if (mysqli_num_rows($query_aktif) > 0) {
                                        while ($row = mysqli_fetch_assoc($query_aktif)) {
                                            $tgl_jt = $row['tanggal_jatuhtempo'];
                                            $skrg = date('Y-m-d');
                                            $jt_display = date('d M Y', strtotime($tgl_jt));

                                            if ($skrg > $tgl_jt) {
                                                $jt_column = "<span class='text-danger fw-bold' data-bs-toggle='tooltip' title='Kamu terlambat mengembalikan buku! Segera ke perpustakaan untuk bayar denda.' style='cursor:help;'>
                                                                $jt_display ⚠️
                                                            </span>";
                                            } else {
                                                $jt_column = $jt_display;
                                            }

                                            echo "<tr>
                                                    <td class='text-start ps-4'>{$row['judul']}</td>
                                                    <td><code class='small'>{$row['id_fisik']}</code></td>
                                                    <td>" . date('d M Y', strtotime($row['tanggal_pinjam'])) . "</td>
                                                    <td>$jt_column</td>
                                                    <td><span class='badge bg-warning text-dark'>Belum Kembali</span></td>
                                                </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='py-4 text-muted'>Kamu tidak memiliki pinjaman aktif.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="asset/js/bootstrap.bundle.min.js"></script>

    <script>
        // Inisialisasi semua tooltip Bootstrap di halaman
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
</body>

</html>