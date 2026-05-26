<?php
include 'config.php';

// Pastikan user sudah login dan menekan tombol fix pinjam
if (!isset($_SESSION['iduser']) || !isset($_POST['fix_pinjam'])) {
    header("Location: index.php");
    exit;
}

$id_user = $_SESSION['iduser'];
$durasi  = (int)$_POST['durasi'];
$pilih_item = $_POST['pilih_item'] ?? []; // Array ID dari tabel keranjang

if (empty($pilih_item)) {
    echo "<script>alert('Pilih minimal satu buku yang ingin dipinjam!'); window.location='keranjang.php';</script>";
    exit;
}

// Mulai Transaksi Database
mysqli_begin_transaction($conn);

try {
    // 1. Buat Header Peminjaman
    $tgl_pinjam = date('Y-m-d H:i:s');
    $tgl_jatuh_tempo = date('Y-m-d', strtotime("+$durasi days"));

    $query_header = "INSERT INTO peminjaman (id_user, tanggal_pinjam, tanggal_jatuhtempo) 
                     VALUES ('$id_user', '$tgl_pinjam', '$tgl_jatuh_tempo')";

    if (!mysqli_query($conn, $query_header)) {
        throw new Exception("Gagal membuat data peminjaman.");
    }

    $id_pinjam = mysqli_insert_id($conn);

    // 2. Proses setiap buku yang diceklis di keranjang
    foreach ($pilih_item as $id_k) {
        $id_k = mysqli_real_escape_string($conn, $id_k);

        // Ambil info buku dari keranjang
        $res_k = mysqli_query($conn, "SELECT k.id_buku, b.judul 
                                      FROM keranjang k 
                                      JOIN buku b ON k.id_buku = b.id_buku 
                                      WHERE k.id = '$id_k'");
        $data_k = mysqli_fetch_assoc($res_k);
        $id_buku = $data_k['id_buku'];
        $judul_buku = $data_k['judul'];

        // CARI 1 FISIK: 
        // Urut berdasarkan nomor inventaris terkecil dengan kondisi terbaik dulu dengan status tersedia
        // Prioritas 'baru' > 'baik' > 'cukup' > 'rusak ringan' > 'rusak berat'
        // FOR UPDATE mengunci baris agar tidak diambil user lain secara bersamaan
        $res_fisik = mysqli_query($conn, "SELECT id_fisik, kondisi FROM buku_fisik 
                                          WHERE id_buku = '$id_buku' AND status = 'tersedia' 
                                          ORDER BY FIELD(kondisi, 'baru', 'baik', 'cukup', 'rusak_ringan', 'rusak_berat') ASC, id_fisik ASC 
                                          LIMIT 1 FOR UPDATE");

        if (mysqli_num_rows($res_fisik) > 0) {
            $fisik = mysqli_fetch_assoc($res_fisik);
            $id_fisik = $fisik['id_fisik'];
            $kondisi_buku = $fisik['kondisi'];

            // Jika kamu ingin memberikan penanganan khusus di PHP jika yang didapat ternyata rusak_berat
            if ($kondisi_buku == 'rusak_berat') {
                // lempar Exception atau log peringatan tertentu jika diperlukan
                $pesan = "Perhatian: Buku \"" . $judul_buku . "\" yang tersedia dalam kondisi " . $kondisi_buku . ". Mohon periksa fisik buku saat verifikasi.";
                echo "<script>alert(" . json_encode($pesan) . ");</script>";
            }

            // A. Update status buku fisik
            if (!mysqli_query($conn, "UPDATE buku_fisik SET status = 'dipinjam' WHERE id_fisik = '$id_fisik'")) {
                throw new Exception("Gagal mengubah status buku fisik: " . mysqli_error($conn));
            }

            // B. Masukkan ke detail peminjaman
            if (!mysqli_query($conn, "INSERT INTO detail_pinjam (id_pinjam, id_fisik) VALUES ('$id_pinjam', '$id_fisik')")) {
                throw new Exception("Gagal menyimpan detail peminjaman: " . mysqli_error($conn));
            }

            // C. Hapus dari keranjang
            if (!mysqli_query($conn, "DELETE FROM keranjang WHERE id = '$id_k'")) {
                throw new Exception("Gagal menghapus item keranjang: " . mysqli_error($conn));
            }
        } else {
            throw new Exception("Maaf, stok buku '$judul_buku' baru saja habis atau tidak tersedia.");
        }
    }

    // Jika semua proses lancar, simpan ke database
    mysqli_commit($conn);
    echo "<script>alert('Peminjaman Berhasil! Silakan datang ke petugas untuk verifikasi fisik.'); window.location='index.php';</script>";
} catch (Exception $e) {
    // Jika ada satu saja yang gagal, batalkan semua (rollback)
    mysqli_rollback($conn);
    echo "<script>alert('" . $e->getMessage() . "'); window.location='keranjang.php';</script>";
}
