<?php
$sql_riwayat = "SELECT 
                    pg.id_kembali,
                    pg.hari_telat,
                    pg.total_denda,
                    pg.status_bayar,
                    p.id_pinjam,
                    p.tanggal_pinjam,
                    p.tanggal_kembali,
                    ds.nama_lengkap,
                    ds.nisn
                FROM pengembalian pg
                JOIN peminjaman p ON pg.id_pinjam = p.id_pinjam
                JOIN users u ON p.id_user = u.iduser
                JOIN data_siswa ds ON u.nisn = ds.nisn
                ORDER BY p.tanggal_kembali DESC";

$result_riwayat = mysqli_query($conn, $sql_riwayat);
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-success fw-bold">Riwayat Pengembalian</h5>
            <small class="text-muted">Data transaksi yang sudah dikembalikan ke perpustakaan.</small>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>ID Pinjam</th>
                        <th>Durasi Pinjam</th>
                        <th>Keterlambatan</th>
                        <th>Total Denda</th>
                        <th>Status Bayar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_riwayat) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_riwayat)):
                            $is_lunas = ($row['status_bayar'] == 'lunas');
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?= $row['nama_lengkap'] ?></div>
                                    <small class="text-muted"><?= $row['nisn'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border">#<?= $row['id_pinjam'] ?></span></td>
                                <td>
                                    <small>Pinjam: <?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></small><br>
                                    <small>Kembali: <?= date('d/m/Y', strtotime($row['tanggal_kembali'])) ?></small>
                                </td>
                                <td>
                                    <?php if ($row['hari_telat'] > 0): ?>
                                        <span class="text-danger fw-bold"><?= $row['hari_telat'] ?> Hari</span>
                                    <?php else: ?>
                                        <span class="text-muted">Tepat Waktu</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-primary">
                                    Rp <?= number_format($row['total_denda'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ($is_lunas): ?>
                                        <span class="badge bg-success">LUNAS</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">BELUM BAYAR</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!$is_lunas && $row['total_denda'] > 0): ?>
                                        <form action="partials/proses_bayar_denda.php" method="POST">
                                            <input type="hidden" name="id_kembali" value="<?= $row['id_kembali'] ?>">
                                            <button type="submit" name="bayar_denda" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Konfirmasi pembayaran denda untuk siswa ini?')">
                                                Bayar Sekarang
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light" disabled>Selesai</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada riwayat pengembalian buku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>