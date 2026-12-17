<?php
require_once 'config/koneksi.php';

$query_talent = $koneksi->query("SELECT COUNT(*) FROM pengguna");
$total_talent = $query_talent->fetchColumn();

$query_produk = $koneksi->query("SELECT COUNT(*) FROM produk");
$total_produk = $query_produk->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- Sidebar kiri -->
        <aside class="col-md-3 col-lg-2 d-flex flex-column p-4 text-white bg-dark">

            <h3 class="fw-bold mb-5">SIMASET</h3>

            <p class="text-secondary small fw-bold">MAIN MENU</p>

            <nav class="nav flex-column gap-2">
                <a href="index.php"
                    class="nav-link text-white rounded bg-secondary">
                    ▦ &nbsp; Dashboard
                </a>

                <a href="pengguna/index.php" class="nav-link text-white">
                    ♙ &nbsp; Data Talent
                </a>

                <a href="produk/index.php" class="nav-link text-white">
                    ▣ &nbsp; Paket Layanan
                </a>
            </nav>

        </aside>

        <!-- Konten kanan -->
        <main class="col-md-9 col-lg-10 p-3 p-md-4">

            <!-- Header -->
            <div class="bg-white rounded-3 shadow-sm p-3 p-md-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Dashboard</h5>
                    <small class="text-muted">Sistem Informasi Manajemen Data Rumah Sleepcall</small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    Administrator
                </span>
            </div>

            <!-- Sambutan -->
            <div class="mb-4">
                <h4 class="fw-bold">Selamat Datang!</h4>
                <p class="text-muted mb-0">
                    Berikut adalah ringkasan data Rumah Sleepcall.
                </p>
            </div>

            <!-- Statistik -->
            <h6 class="fw-bold mb-3">Ringkasan Data</h6>

            <div class="row g-4 mb-5">

                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100 p-3">
                        <h3 class="fw-bold mb-1"><?= $total_talent ?></h3>
                        <p class="text-muted small mb-0">Total Data Talent</p>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100 p-3">
                        <h3 class="fw-bold mb-1"><?= $total_produk ?></h3>
                        <p class="text-muted small mb-0">Total Paket Layanan</p>
                    </div>
                </div>

            </div>

            <!-- Akses cepat -->
            <h6 class="fw-bold mb-3">Akses Cepat</h6>

            <div class="row g-4">

                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100 p-4">
                        <h5 class="fw-bold">Data Talent</h5>
                        <p class="text-muted small">
                            Lihat, tambah, ubah, dan hapus data talent Rumah Sleepcall.
                        </p>
                        <a href="pengguna/index.php"
                           class="text-primary fw-bold text-decoration-none small">
                            Kelola Talent →
                        </a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100 p-4">
                        <h5 class="fw-bold">Paket Layanan</h5>
                        <p class="text-muted small">
                            Lihat, tambah, ubah, dan hapus data paket layanan.
                        </p>
                        <a href="produk/index.php"
                           class="text-success fw-bold text-decoration-none small">
                            Kelola Paket →
                        </a>
                    </div>
                </div>

            </div>

            <footer class="text-center text-muted small mt-5">
                SIMASET &copy; 2026 | Rumah Sleepcall
            </footer>

        </main>
    </div>
</div>

</body>
</html>
