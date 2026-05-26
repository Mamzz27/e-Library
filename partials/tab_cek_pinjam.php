<?php

// Ambil nominal denda per hari dari tabel pengaturan untuk digunakan di JavaScript
$q_denda = mysqli_query($conn, "SELECT nilai_parameter FROM pengaturan WHERE nama_parameter = 'denda_per_hari'");
$conf_denda = mysqli_fetch_assoc($q_denda);
$nominal_denda = (int)($conf_denda['nilai_parameter'] ?? 0);

$search_nisn = "";
$user_info = null;
$batch_pinjaman = [];

if (isset($_GET['search'])) {
    $search_nisn = mysqli_real_escape_string($conn, $_GET['nisn']);

    $query_user = mysqli_query($conn, "SELECT u.iduser, ds.nama_lengkap, ds.nisn 
                                      FROM users u JOIN data_siswa ds ON u.nisn = ds.nisn 
                                      WHERE u.nisn = '$search_nisn'");

    if (mysqli_num_rows($query_user) > 0) {
        $user_info = mysqli_fetch_assoc($query_user);
        $id_user = $user_info['iduser'];

        $query_pinjam = mysqli_query($conn, "SELECT p.id_pinjam, p.tanggal_pinjam, p.tanggal_jatuhtempo
                                             FROM peminjaman p
                                             WHERE p.id_user = '$id_user' AND p.tanggal_kembali IS NULL
                                             ORDER BY p.tanggal_pinjam DESC");

        while ($row = mysqli_fetch_assoc($query_pinjam)) {
            $id_p = $row['id_pinjam'];
            $query_detail = mysqli_query($conn, "SELECT b.judul, dp.id_fisik, dp.id_detail, bf.kondisi AS kondisi_awal 
                                                FROM detail_pinjam dp 
                                                JOIN buku_fisik bf ON dp.id_fisik = bf.id_fisik
                                                JOIN buku b ON bf.id_buku = b.id_buku
                                                WHERE dp.id_pinjam = '$id_p'");
            $buku_list = [];
            while ($d = mysqli_fetch_assoc($query_detail)) {
                $buku_list[] = $d;
            }

            $row['buku'] = $buku_list;
            $batch_pinjaman[] = $row;
        }
    } else {
        echo "<script>alert('Data NISN tidak ditemukan.');</script>";
    }
}
?>

<div class="container mt-5 text-center">
    <div class="card shadow-sm mb-4 p-4 border-0">
        <h4 class="mb-4 text-primary fw-bold text-start">Cek Peminjaman (Batch Mode)</h4>
        <form action="" method="GET" class="row g-3">
            <div class="col-md-8">
                <input type="text" name="nisn" class="form-control form-control-lg" placeholder="Masukkan NISN Siswa..." value="<?= $search_nisn ?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" name="search" class="btn btn-primary btn-lg w-100 shadow-sm">Cek Peminjaman</button>
            </div>
        </form>
    </div>

    <?php if ($user_info): ?>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3 text-start">
                <h5 class="mb-0">Anggota: <?= $user_info['nama_lengkap'] ?> (<?= $user_info['nisn'] ?>)</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Pinjam</th>
                            <th>Daftar Buku</th>
                            <th>Tgl Pinjam / Jatuh Tempo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($batch_pinjaman) > 0): foreach ($batch_pinjaman as $batch): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $batch['id_pinjam'] ?></td>
                                    <td class="text-start">
                                        <ul class="list-unstyled mb-0">
                                            <?php foreach ($batch['buku'] as $b): ?>
                                                <li>
                                                    <span class="badge bg-secondary me-1"><?= $b['id_fisik'] ?></span>
                                                    <strong><?= $b['judul'] ?></strong>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td>
                                        <small><?= date('d/m/Y', strtotime($batch['tanggal_pinjam'])) ?></small> sampai <br>
                                        <?php
                                        $overdue = (date('Y-m-d') > $batch['tanggal_jatuhtempo']);
                                        echo $overdue ? "<span class='text-danger fw-bold'>" . date('d/m/Y', strtotime($batch['tanggal_jatuhtempo'])) . " ⚠️</span>" : "<span class='text-success'>" . date('d/m/Y', strtotime($batch['tanggal_jatuhtempo'])) . "</span>";
                                        ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-sm btn-batch-kembali shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalBatch"
                                            data-id-pinjam="<?= $batch['id_pinjam'] ?>"
                                            data-jatuh-tempo="<?= $batch['tanggal_jatuhtempo'] ?>"
                                            data-buku='<?= json_encode($batch['buku']) ?>'>
                                            Verifikasi Pengembalian
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">Siswa ini tidak memiliki pinjaman aktif.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL BATCH -->
<div class="modal fade" id="modalBatch" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="proses_kembali.php" method="POST">
            <div class="modal-content border-0 shadow-lg text-start">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Pengembalian Batch #<span id="label-id-pinjam"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_pinjam" id="input-id-pinjam">

                    <!-- Prediksi Denda Section -->
                    <div id="alert-denda" class="alert d-none mb-4 shadow-sm py-2 px-3 border-0">
                        <h6 class="fw-bold mb-1">Potensi Denda :</h6>
                        <p class="mb-0 small"><span id="text-hari-telat"></span> Hari Terlambat. Total Denda: <strong id="text-total-denda"></strong></p>
                    </div>

                    <p class="text-muted small mb-3">Silakan periksa fisik buku dan sesuaikan kondisi terakhir:</p>
                    <div id="list-buku-input"></div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_batch" class="btn btn-success px-4 fw-bold">Verifikasi & Selesai</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="asset/js/bootstrap.bundle.min.js"></script>
<script>
    const dendaPerHari = <?= $nominal_denda ?>;

    document.querySelectorAll('.btn-batch-kembali').forEach(btn => {
        btn.addEventListener('click', function() {
            const idPinjam = this.getAttribute('data-id-pinjam');
            const tglJatuhTempo = new Date(this.getAttribute('data-jatuh-tempo'));
            const tglSekarang = new Date(new Date().toISOString().split('T')[0]); // Hanya ambil Y-m-d
            const buku = JSON.parse(this.getAttribute('data-buku'));

            document.getElementById('label-id-pinjam').innerText = idPinjam;
            document.getElementById('input-id-pinjam').value = idPinjam;

            // Hitung Prediksi Denda
            const alertDenda = document.getElementById('alert-denda');
            if (tglSekarang > tglJatuhTempo) {
                const diffTime = Math.abs(tglSekarang - tglJatuhTempo);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                const totalDenda = diffDays * dendaPerHari;

                alertDenda.classList.remove('d-none', 'alert-success');
                alertDenda.classList.add('alert-danger');
                document.getElementById('text-hari-telat').innerText = diffDays;
                document.getElementById('text-total-denda').innerText = "Rp " + totalDenda.toLocaleString('id-ID');
            } else {
                alertDenda.classList.remove('d-none', 'alert-danger');
                alertDenda.classList.add('alert-success');
                document.getElementById('text-hari-telat').innerText = "0";
                document.getElementById('text-total-denda').innerText = "Rp 0 (Tepat Waktu)";
            }

            // Render List Buku
            let html = '';
            buku.forEach(b => {
                const warnaKondisi = (b.kondisi_awal === 'baru' || b.kondisi_awal === 'baik') ? 'text-success' : 'text-danger';
                html += `
                    <div class="row mb-3 border-bottom pb-3 align-items-center">
                        <div class="col-md-6">
                            <strong class="d-block">${b.judul}</strong>
                            <small class="text-secondary">${b.id_fisik}</small><br>
                            <span class="badge bg-light ${warnaKondisi} border mt-1">Awal: ${b.kondisi_awal.toUpperCase()}</span>
                            <input type="hidden" name="id_fisik[]" value="${b.id_fisik}"><input type="hidden" name="id_detail[]" value="${b.id_detail}">
                        </div>
                        <div class="col-md-6">
                            <select name="kondisi[]" class="form-select form-select-sm" required>
                                <option value="bagus" ${b.kondisi_awal === 'baru' ? 'selected' : ''}>Baru (New)</option>
                                <option value="rusak" ${b.kondisi_awal === 'baik' ? 'selected' : ''}>Baik (Fine)</option>
                                <option value="bagus" ${b.kondisi_awal === 'cukup' ? 'selected' : ''}>Cukup (Fair)</option>
                                <option value="rusak" ${b.kondisi_awal === 'rusak_ringan' ? 'selected' : ''}>Rusak_ringan (</option>
                                <option value="rusak" ${b.kondisi_awal === 'rusak_berat' ? 'selected' : ''}>Rusak_berat (Damage)</option>
                                <option value="hilang">Hilang (Potong stok)</option>
                            </select>
                        </div>
                    </div>`;
            });
            document.getElementById('list-buku-input').innerHTML = html;
        });
    });
</script>