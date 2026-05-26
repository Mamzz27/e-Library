<?php
include 'config.php';

// Jika sudah login, tendang ke index
if (isset($_SESSION['iduser'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $user_input = mysqli_real_escape_string($conn, $_POST['username_or_email']);
    $password   = $_POST['password'];

    // Cari user berdasarkan username ATAU email
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user_input' OR email = '$user_input'");

    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);

        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['iduser']   = $row['iduser'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];
            $_SESSION['nisn']     = $row['nisn'];

            // Redirect sesuai role (untuk sekarang ke index semua dulu)
            echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username atau Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | E-Library</title>
    <link href="asset/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Login E-Library</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username atau Email</label>
                                <input type="text" name="username_or_email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <small>Siswa belum punya akun? <a href="register.php">Daftar Anggota</a></small>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="index.php" class="text-muted text-decoration-none small">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>