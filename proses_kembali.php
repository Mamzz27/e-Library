<?php
include 'config.php';

if (isset($_POST['simpan_batch'])) {
    $id_pinjam = mysqli_real_escape_string($conn, $_POST['id_pinjam']);
    $id_fisik_arr = $_POST['id_fisik'] ?? [];
    $id_detail_arr = $_POST['id_detail'] ?? [];
    $kondisi_arr = $_POST['kondisi'] ?? [];
    $tgl_sekarang = date('Y-m-d');

    mysqli_begin_transaction($conn);

    try {
        // 1. Update Header Peminjaman
        mysqli_query($conn, "UPDATE peminjaman SET tanggal_kembali = '$tgl_sekarang' WHERE id_pinjam = '$id_pinjam'");

        // 2. Hitung Denda
        $query_v = mysqli_query($conn, "SELECT tanggal_jatuhtempo FROM peminjaman WHERE id_pinjam = '$id_pinjam'");
        $data_v = mysqli_fetch_assoc($query_v);
        
        $tgl_jt = new DateTime($data_v['tanggal_jatuhtempo']);
        $tgl_kb = new DateTime($tgl_sekarang);
        
        $hari_telat = 0;
        $total_denda = 0;
        if ($tgl_kb > $tgl_jt) {
            $selisih = $tgl_kb->diff($tgl_jt);
            $hari_telat = $selisih->days;


            $total_denda = $hari_telat * 10000; // Denda Rp 10.000 per hari
        }

        // 3. Simpan ke Tabel Pengembalian
        $status_bayar = ($total_denda > 0) ? 'belum_bayar' : 'lunas';
        mysqli_query($conn, "INSERT INTO pengembalian (id_pinjam, hari_telat, total_denda, status_bayar) 
                             VALUES ('$id_pinjam', '$hari_telat', '$total_denda', '$status_bayar')");

        // 4. Loop Update Buku Fisik
        for ($i = 0; $i < count($id_fisik_arr); $i++) {
            $id_f = mysqli_real_escape_string($conn, $id_fisik_arr[$i]);
            $id_d = mysqli_real_escape_string($conn, $id_detail_arr[$i]);
            $kon = mysqli_real_escape_string($conn, $kondisi_arr[$i]);
            $status_baru = ($kon == 'hilang') ? 'hilang' : 'tersedia';

            mysqli_query($conn, "UPDATE buku_fisik SET status = '$status_baru', kondisi = '$kon' WHERE id_fisik = '$id_f'");
        }

        mysqli_commit($conn);
        echo "<script>alert('Berhasil diproses!'); window.location='petugas_dashboard.php';</script>";

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Akses ditolak!";
}