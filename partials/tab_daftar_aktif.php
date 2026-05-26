<?php
// Query untuk mengambil data peminjaman yang belum kembali (tanggal_kembali IS NULL)
// Dikelompokkan per transaksi (id_pinjam) agar petugas bisa melihat per batch
$sql_aktif = "SELECT 
                p.id_pinjam, 
                p.tanggal_jatuhtempo, 
                p.tanggal_pinjam,
                ds.nama_lengkap, 
                ds.nisn,
                (SELECT COUNT(*) FROM detail_pinjam dp WHERE dp.id_pinjam = p.id_pinjam) as total_buku
              FROM peminjaman p
              JOIN users u ON p.id_user = u.iduser
              JOIN data_siswa ds ON u.nisn = ds.nisn
              WHERE p.tanggal_kembali IS NULL
              ORDER BY p.tanggal_jatuhtempo ASC";

$result_aktif = mysqli_query($conn, $sql_aktif);
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary fw-bold">Daftar Peminjam Aktif</h5>
        <small class="text-muted">Daftar siswa yang saat ini masih membawa buku perpustakaan.</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Peminjam</th>
                        <th>Jml Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result_aktif) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_aktif)):
                            $tgl_jt = $row['tanggal_jatuhtempo'];
                            $skrg = date('Y-m-d');
                            $is_late = ($skrg > $tgl_jt);
                        ?>
                            <tr class="<?= $is_late ? 'table-danger' : '' ?>">
                                <td class="ps-4">
                                    <div class="fw-bold"><?= $row['nama_lengkap'] ?></div>
                                    <small class="text-muted">NISN: <?= $row['nisn'] ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark"><?= $row['total_buku'] ?> Buku</span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                                <td>
                                    <span class="<?= $is_late ? 'text-danger fw-bold' : '' ?>">
                                        <?= date('d/m/Y', strtotime($tgl_jt)) ?>
                                        <?= $is_late ? ' ⚠️' : '' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($is_late): ?>
                                        <span class="badge bg-danger">Terlambat</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Berjalan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="?tab=cek&nisn=<?= htmlspecialchars($row['nisn']) ?>&search="
                                        class="btn btn-sm btn-primary">
                                        Proses Kembali
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle d-block h4"></i>
                                Tidak ada siswa yang sedang meminjam buku.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <small class="text-muted">
        * Baris berwarna <span class="text-danger fw-bold">merah</span> menandakan peminjaman yang sudah melewati jatuh tempo.
    </small>
</div>