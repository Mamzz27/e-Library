<?php
// ============================================================
// Tab: Rekap Pembayaran Denda
// Dipanggil dari petugas_dashboard.php dengan case 'denda'
// ============================================================

// --- FILTER BULAN/TAHUN (opsional) ---
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');

// Validasi sederhana
if ($bulan < 1 || $bulan > 12) $bulan = (int)date('m');
if ($tahun < 2020 || $tahun > 2099) $tahun = (int)date('Y');

// --- QUERY UTAMA: Detail setiap transaksi bayar denda ---
// Gabung: riwayat_pembayaran_denda → peminjaman → data_siswa (anggota) → users (petugas) → data_siswa (petugas jika ada)
$stmt_detail = $conn->prepare("
    SELECT
        rpd.id_bayar,
        rpd.tanggal_bayar,
        rpd.total_denda,

        -- Data anggota yang bayar
        ds_anggota.nama_lengkap  AS nama_anggota,
        ds_anggota.nisn          AS nisn_anggota,

        -- Data petugas yang memproses
        u_petugas.username       AS username_petugas,
        u_petugas.role           AS role_petugas,

        -- Referensi pinjaman
        rpd.id_pinjam
    FROM riwayat_pembayaran_denda rpd
    JOIN peminjaman p          ON rpd.id_pinjam   = p.id_pinjam
    JOIN users u_anggota       ON rpd.id_user     = u_anggota.iduser
    JOIN data_siswa ds_anggota ON u_anggota.nisn  = ds_anggota.nisn
    JOIN users u_petugas       ON rpd.id_petugas  = u_petugas.iduser
    WHERE MONTH(rpd.tanggal_bayar) = ?
      AND YEAR(rpd.tanggal_bayar)  = ?
    ORDER BY rpd.tanggal_bayar DESC
");
$stmt_detail->bind_param("ii", $bulan, $tahun);
$stmt_detail->execute();
$result_detail = $stmt_detail->get_result();
$stmt_detail->close();

// --- QUERY SUMMARY: Total keseluruhan bulan ini (SUM) ---
$stmt_sum = $conn->prepare("
    SELECT
        COUNT(*)          AS jumlah_transaksi,
        SUM(total_denda)  AS grand_total
    FROM riwayat_pembayaran_denda
    WHERE MONTH(tanggal_bayar) = ?
      AND YEAR(tanggal_bayar)  = ?
");
$stmt_sum->bind_param("ii", $bulan, $tahun);
$stmt_sum->execute();
$result_sum = $stmt_sum->get_result()->fetch_assoc();
$stmt_sum->close();

// --- QUERY PER PETUGAS: Siapa yang paling banyak proses ---
$stmt_petugas = $conn->prepare("
    SELECT
        u_petugas.username          AS username_petugas,
        COUNT(*)                    AS jumlah_transaksi,
        SUM(rpd.total_denda)        AS total_diproses
    FROM riwayat_pembayaran_denda rpd
    JOIN users u_petugas ON rpd.id_petugas = u_petugas.iduser
    WHERE MONTH(rpd.tanggal_bayar) = ?
      AND YEAR(rpd.tanggal_bayar)  = ?
    GROUP BY rpd.id_petugas
    ORDER BY total_diproses DESC
");
$stmt_petugas->bind_param("ii", $bulan, $tahun);
$stmt_petugas->execute();
$result_petugas = $stmt_petugas->get_result();
$stmt_petugas->close();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 text-danger fw-bold">Rekap Pembayaran Denda</h5>
        <small class="text-muted">Riwayat semua transaksi denda yang sudah dibayarkan.</small>
    </div>

    <!-- Filter Bulan & Tahun -->
    <form method="GET" class="d-flex gap-2 align-items-center">
        <input type="hidden" name="tab" value="denda">
        <select name="bulan" class="form-select form-select-sm" style="width:auto">
            <?php
            $nama_bulan = ['', 'Januari','Februari','Maret','April','Mei','Juni',
                               'Juli','Agustus','September','Oktober','November','Desember'];
            for ($i = 1; $i <= 12; $i++):
            ?>
                <option value="<?= $i ?>" <?= $i == $bulan ? 'selected' : '' ?>><?= $nama_bulan[$i] ?></option>
            <?php endfor; ?>
        </select>
        <select name="tahun" class="form-select form-select-sm" style="width:auto">
            <?php for ($y = (int)date('Y'); $y >= 2024; $y--): ?>
                <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
    </form>
</div>

<!-- ====================================================
     KARTU SUMMARY
===================================================== -->
<div class="row g-3 mb-4">

    <!-- Total Denda Terkumpul -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Denda Terkumpul</p>
                <h3 class="fw-bold text-danger mb-0">
                    Rp <?= number_format($result_sum['grand_total'] ?? 0, 0, ',', '.') ?>
                </h3>
                <small class="text-muted"><?= $nama_bulan[$bulan] ?> <?= $tahun ?></small>
            </div>
        </div>
    </div>

    <!-- Jumlah Transaksi -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Jumlah Transaksi</p>
                <h3 class="fw-bold text-primary mb-0">
                    <?= number_format($result_sum['jumlah_transaksi'] ?? 0) ?>
                </h3>
                <small class="text-muted">Transaksi diproses bulan ini</small>
            </div>
        </div>
    </div>

    <!-- Kontribusi per Petugas -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted small mb-2">Breakdown per Petugas</p>
                <?php if ($result_petugas->num_rows > 0): ?>
                    <?php while ($rp = $result_petugas->fetch_assoc()): ?>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">
                                <?= htmlspecialchars($rp['username_petugas']) ?>
                                <span class="badge bg-secondary ms-1 fw-normal"><?= $rp['jumlah_transaksi'] ?>x</span>
                            </span>
                            <span class="text-danger small fw-bold">
                                Rp <?= number_format($rp['total_diproses'], 0, ',', '.') ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <small class="text-muted">Belum ada data bulan ini.</small>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<!-- ====================================================
     TABEL DETAIL TRANSAKSI
===================================================== -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold">Detail Setiap Transaksi Pembayaran</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Waktu Bayar</th>
                        <th>Anggota yang Bayar</th>
                        <th>ID Pinjaman</th>
                        <th>Jumlah Bayar</th>
                        <th>Diproses Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_detail->num_rows > 0): ?>
                        <?php while ($row = $result_detail->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $row['id_bayar'] ?></td>
                                <td>
                                    <span class="fw-bold"><?= date('d/m/Y', strtotime($row['tanggal_bayar'])) ?></span>
                                    <br>
                                    <small class="text-muted"><?= date('H:i:s', strtotime($row['tanggal_bayar'])) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($row['nama_anggota']) ?></div>
                                    <small class="text-muted">NISN: <?= $row['nisn_anggota'] ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">#<?= $row['id_pinjam'] ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold text-danger">
                                        Rp <?= number_format($row['total_denda'], 0, ',', '.') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($row['username_petugas']) ?>
                                    </span>
                                    <br>
                                    <small class="text-muted text-capitalize"><?= $row['role_petugas'] ?></small>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                        <!-- Baris TOTAL di bawah tabel -->
                        <tr class="table-warning fw-bold">
                            <td colspan="4" class="ps-4 text-end">TOTAL BULAN INI :</td>
                            <td class="text-danger">
                                Rp <?= number_format($result_sum['grand_total'] ?? 0, 0, ',', '.') ?>
                            </td>
                            <td></td>
                        </tr>

                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ada transaksi pembayaran denda pada <?= $nama_bulan[$bulan] ?> <?= $tahun ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>