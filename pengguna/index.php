<?php
session_start();

// Memanggil koneksi database
require_once '../config/koneksi.php';

// Memulai penghitungan waktu eksekusi query
$waktu_mulai = microtime(true);

// Mengambil seluruh data talent berdasarkan ID terbaru
$query = $koneksi->prepare(
    "SELECT * FROM pengguna ORDER BY id_pengguna DESC"
);
$query->execute();

// Menyimpan hasil query
$data_talent = $query->fetchAll(PDO::FETCH_ASSOC);

// Menghitung waktu eksekusi query
$waktu_query = microtime(true) - $waktu_mulai;

// Mengambil waktu eksekusi INSERT jika tersedia
$waktu_insert = $_SESSION['waktu_insert_talent'] ?? null;
unset($_SESSION['waktu_insert_talent']);

$waktu_update = $_SESSION['waktu_update_talent'] ?? null;
unset($_SESSION['waktu_update_talent']);

$waktu_delete = $_SESSION['waktu_delete_talent'] ?? null;
unset($_SESSION['waktu_delete_talent']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Talent - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- Sidebar navigasi -->
            <aside class="col-md-3 col-lg-2 d-flex flex-column p-4 text-white bg-dark">
                <h3 class="fw-bold mb-5">SIMASET</h3>

                <p class="text-secondary small fw-bold">MAIN MENU</p>

                <nav class="nav flex-column gap-2">
                    <a href="../index.php" class="nav-link text-white rounded">
                        Dashboard
                    </a>

                    <a href="index.php" class="nav-link text-white rounded bg-secondary">
                        Data Talent
                    </a>

                    <a href="../produk/index.php" class="nav-link text-white rounded">
                        Paket Layanan
                    </a>
                </nav>
            </aside>

            <!-- Konten utama -->
            <main class="col-md-9 col-lg-10 p-3 p-md-4">

    <!-- Header halaman -->
    <div class="bg-white rounded-3 p-3 mb-4 shadow-sm">
        <h5 class="fw-bold mb-1">Data Talent</h5>
        <small class="text-muted">Pengelolaan data talent Rumah Sleepcall</small>
    </div>

    <!-- Konten tabel -->
    <div class="card border-0 shadow-sm rounded-3 p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h4 class="fw-bold mb-1">Daftar Talent</h4>
                <p class="text-muted mb-0">Daftar seluruh talent yang terdaftar.</p>
            </div>

            <a href="tambah.php" class="btn btn-primary">
                + Tambah Talent
            </a>
        </div>

        <!-- Waktu eksekusi query -->
        <p class="text-muted small">
            Waktu eksekusi SELECT:
            <?= number_format($waktu_query, 6) ?> detik
        </p>

        <?php if ($waktu_insert !== null): ?>
            <p class="text-muted small">
                Waktu eksekusi INSERT:
                <?= number_format($waktu_insert, 6) ?> detik
            </p>
        <?php endif; ?>

        <?php if ($waktu_update !== null): ?>
            <p class="text-muted small">
                Waktu eksekusi UPDATE:
                <?= number_format($waktu_update, 6) ?> detik
            </p>
        <?php endif; ?>

        <?php if ($waktu_delete !== null): ?>
            <p class="text-muted small">
                Waktu eksekusi DELETE:
                <?= number_format($waktu_delete, 6) ?> detik
            </p>
        <?php endif; ?>

        <!-- Tabel data talent -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped bg-white">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($data_talent) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($data_talent as $talent): ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($talent['nama'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($talent['email'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <a href="edit.php?id=<?= $talent['id_pengguna'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="hapus.php?id=<?= $talent['id_pengguna'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return konfirmasiHapus(event, this.href)">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data talent.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Footer -->
    <div class="text-center text-muted small mt-4">
        SIMASET &copy; 2026 | Rumah Sleepcall
    </div>

</main>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Fungsi konfirmasi sebelum menghapus data talent
function konfirmasiHapus(event, url) {
    event.preventDefault();

    Swal.fire({
        title: 'Apakah kamu yakin?',
        text: 'Data talent akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });

    return false;
}
</script>

        </div>
    </div>
</body>
</html>