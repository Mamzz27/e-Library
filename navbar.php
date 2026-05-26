<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">E-LIBRARY</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Contoh potongan kode di navbar.php -->
                <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'administrator')): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="petugas_dashboard.php">Panel Petugas</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="katalog.php">Katalog Buku</a>
                </li>

                <?php if (isset($_SESSION['iduser'])): ?>
                    <!-- Jika Sudah Login -->
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="keranjang.php">Keranjang (0)</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-danger btn-sm mt-1" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <!-- Jika Belum Login -->
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-light btn-sm mt-1" href="login.php">Login / Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>