<?php
include 'config.php';

$step = 1; // Default ke tahap cek NISN
$data_siswa = null;
$error = "";

// PROSES TAHAP 1: CEK NISN
if (isset($_POST['cek_nisn'])) {
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);

    // Cek apakah NISN ada di tabel data_siswa
    $query_siswa = mysqli_query($conn, "SELECT * FROM data_siswa WHERE nisn = '$nisn'");

    if (mysqli_num_rows($query_siswa) > 0) {
        // Cek apakah NISN ini sudah punya akun di tabel users
        $query_user_exist = mysqli_query($conn, "SELECT * FROM users WHERE nisn = '$nisn'");
        if (mysqli_num_rows($query_user_exist) > 0) {
            $error = "NISN ini sudah terdaftar sebagai anggota. Silakan Login.";
        } else {
            $data_siswa = mysqli_fetch_assoc($query_siswa);
            $step = 2; // Lanjut ke form lengkapi data
        }
    } else {
        $error = "NISN tidak ditemukan dalam database sekolah.";
    }
}

// PROSES TAHAP 2: SIMPAN PENDAFTARAN
if (isset($_POST['proses_daftar'])) {
    $nisn = $_POST['nisn'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $role = 'anggota';

    $insert = mysqli_query($conn, "INSERT INTO users (nisn, username, email, password, role) 
                                   VALUES ('$nisn', '$username', '$email', '$password', '$role')");

    if ($insert) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
    } else {
        $error = "Gagal mendaftar: " . mysqli_error($conn);
        $step = 2; // Tetap di form daftar jika gagal
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Anggota Baru</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0 text-center">Registrasi Anggota</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <!-- TAHAP 1: FORM CEK NISN -->
                        <?php if ($step == 1): ?>
                            <form action="" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Masukkan NISN Kamu</label>
                                    <input type="text" name="nisn" class="form-control" placeholder="Contoh: 0012345xxx" required>
                                </div>
                                <button type="submit" name="cek_nisn" class="btn btn-primary w-100">Cek Data Saya</button>
                                <div class="mt-3 text-center">
                                    <small>Sudah punya akun? <a href="login.php">Login di sini</a></small>
                                </div>
                            </form>

                            <!-- TAHAP 2: FORM LENGKAPI DATA -->
                        <?php elseif ($step == 2): ?>
                            <div class="alert alert-success">
                                <strong>NISN Ditemukan!</strong><br>
                                Nama: <?php echo $data_siswa['nama_lengkap']; ?><br>
                                NISN: <?php echo $data_siswa['nisn']; ?>
                            </div>

                            <form action="" method="POST">
                                <input type="hidden" name="nisn" value="<?php echo $data_siswa['nisn']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                    <small class="text-muted">Gunakan password yang aman.</small>
                                </div>
                                <button type="submit" name="proses_daftar" class="btn btn-success w-100">Selesaikan Pendaftaran</button>
                                <a href="register.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Bukan data saya? Kembali</a>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>