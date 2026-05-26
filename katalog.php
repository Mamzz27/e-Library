<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Katalog Buku | E-Library</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 300px;
            object-fit: cover;
            /* Biar gambar tidak gepeng */
        }

        .deskripsi-singkat {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* Potong teks jadi 3 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 4.5em;
            /* Menjaga tinggi card tetap sama */
        }
    </style>
</head>

<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container">
        <h2 class="mb-4 text-center">Katalog Koleksi Buku</h2>

        <div class="row">
            <?php
            // Query untuk ambil data buku DAN hitung jumlah stok yang 'tersedia'
            $sql = "SELECT b.*, 
                (SELECT COUNT(*) FROM buku_fisik bf WHERE bf.id_buku = b.id_buku AND bf.status = 'tersedia') as stok_tersedia
                FROM buku b";
            $query = mysqli_query($conn, $sql);

            while ($buku = mysqli_fetch_assoc($query)) :
            ?>
                <div class="col-md-3 mb-4">

                    <div class="card h-100 shadow-sm">
                        <!-- Segmen 1: Gambar -->
                        <img src="img/buku/<?php echo $buku['gambar_sampul']; ?>" class="card-img-top" alt="Sampul Buku">

                        <div class="card-body">
                            <!-- Segmen 2: Judul dan Penulis -->
                            <h5 class="card-title fw-bold mb-1"><?php echo $buku['judul']; ?></h5>
                            <h6 class="text-muted mb-3"><?php echo $buku['penulis'] . ', ' . date('Y', strtotime($buku['tahun_terbit'])); ?> </h6>

                            <!-- Segmen 3: Deskripsi Singkat -->
                            <p class="card-text small text-secondary deskripsi-singkat">
                                <?php echo $buku['deskripsi']; ?>
                            </p>
                        </div>

                        <!-- Segmen 4: Info Stok -->
                        <div class="card-footer bg-white border-top-0 pb-3 text-center">
                            <span class="badge <?php echo ($buku['stok_tersedia'] > 0) ? 'bg-success' : 'bg-danger'; ?> mb-2">
                                Tersedia: <?php echo $buku['stok_tersedia']; ?> buku
                            </span>
                            <br>
                            <a href="detail_buku.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-outline-primary btn-sm w-100">Lihat Buku</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="asset/js/bootstrap.bundle.min.js"></script>
</body>

</html>