<?php

// Query untuk mengambil daftar buku beserta ringkasan stok fisiknya
$sql_buku = "SELECT 
                b.id_buku, b.judul, b.penulis, b.penerbit, b.tahun_terbit,
                (SELECT COUNT(*) FROM buku_fisik bf WHERE bf.id_buku = b.id_buku) as total_unit,
                (SELECT COUNT(*) FROM buku_fisik bf WHERE bf.id_buku = b.id_buku AND bf.status = 'tersedia') as stok_tersedia,
                (SELECT COUNT(*) FROM buku_fisik bf WHERE bf.id_buku = b.id_buku AND bf.status = 'hilang') as jml_hilang
              FROM buku b
              ORDER BY b.judul ASC";

$result_buku = mysqli_query($conn, $sql_buku);
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-dark fw-bold">Master Data & Stok Buku</h5>
            <small class="text-muted">Kelola judul buku dan pantau ketersediaan unit fisik.</small>
        </div>
        
        <a href="tambah_buku.php" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Judul Baru
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Informasi Buku</th>
                        <th>Penerbit</th>
                        <th class="text-center">Total Unit</th>
                        <th class="text-center">Tersedia</th>
                        <th class="text-center">Hilang</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_buku) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_buku)): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-primary"><?= $row['judul'] ?></div>
                                    <small class="text-muted"><?= $row['penulis'] ?> (<?= date('Y', strtotime($row['tahun_terbit'])) ?>)</small>
                                </td>
                                <td><?= $row['penerbit'] ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= $row['total_unit'] ?> Unit</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= ($row['stok_tersedia'] > 0) ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $row['stok_tersedia'] ?> Ready
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="<?= ($row['jml_hilang'] > 0) ? 'text-danger fw-bold' : 'text-muted' ?>">
                                        <?= $row['jml_hilang'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <a href="edit_buku.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-outline-warning" title="Edit Master">
                                            Edit
                                        </a>
                                        <a href="kelola_unit.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-outline-info" title="Kelola Nomor Inventaris">
                                            Unit
                                        </a>
                                        <a href="hapus_buku.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus buku ini akan menghapus semua unit fisiknya. Lanjutkan?')" title="Hapus">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada data buku dalam database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 alert alert-secondary border-0 small">
    <strong>Tips:</strong> Klik tombol <span class="badge bg-info">Unit</span> untuk menambah atau mengedit nomor inventaris (eksemplar) spesifik, mencetak barcode, atau mengubah status fisik buku satu per satu.
</div>