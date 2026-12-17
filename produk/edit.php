<?php
session_start();

// Memanggil koneksi database
require_once '../config/koneksi.php';

// Mengambil ID paket dari URL
$id = $_GET['id'] ?? null;

// Memvalidasi ID agar berupa angka positif
if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    die("ID paket tidak valid.");
}

// Menyiapkan query untuk mengambil data paket berdasarkan ID
$query = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = :id");

// Menjalankan query dengan parameter ID
$query->execute([':id' => $id]);

// Mengambil data paket dalam bentuk array asosiatif
$produk = $query->fetch(PDO::FETCH_ASSOC);

// Memeriksa apakah data paket ditemukan
if (!$produk) {
    die("Data paket tidak ditemukan.");
}

// Inisialisasi variabel untuk notifikasi
$pesan = '';
$jenis = '';
$redirect = false;

// Memeriksa apakah form dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil dan membersihkan input
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';

    // Memvalidasi nama produk, harga, dan stok
    if (
        $nama_produk == '' ||
        strlen($nama_produk) > 100 ||
        filter_var($harga, FILTER_VALIDATE_INT) === false ||
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        $harga < 0 ||
        $stok < 0
    ) {
        $pesan = 'Data harus diisi dengan benar. Harga dan stok tidak boleh negatif!';
        $jenis = 'error';
    } else {
        try {
            // Menyiapkan query UPDATE menggunakan prepared statement
            $query = $koneksi->prepare(
                "UPDATE produk
                 SET nama_produk = :nama_produk, harga = :harga, stok = :stok
                 WHERE id_produk = :id"
            );

            // Mengukur waktu eksekusi query UPDATE
            $waktu_mulai = microtime(true);

            // Menjalankan query dengan parameter data yang akan diperbarui
            $query->execute([
                ':nama_produk' => $nama_produk,
                ':harga' => $harga,
                ':stok' => $stok,
                ':id' => $id
            ]);

            // Menghitung waktu eksekusi query
            $waktu_query = microtime(true) - $waktu_mulai;

            // Menyimpan waktu eksekusi UPDATE ke session
            $_SESSION['waktu_update_produk'] = $waktu_query;

            $pesan = 'Paket layanan berhasil diperbarui!';
            $jenis = 'success';
            $redirect = true;

        } catch (PDOException $e) {
            $pesan = 'Gagal memperbarui paket layanan!';
            $jenis = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row min-vh-100">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 d-flex flex-column p-4 text-white bg-dark">
            <h3 class="fw-bold mb-5">SIMASET</h3>

            <p class="text-secondary small fw-bold">MAIN MENU</p>

            <nav class="nav flex-column gap-2">
                <a href="../index.php" class="nav-link text-white rounded">
                    Dashboard
                </a>

                <a href="../pengguna/index.php" class="nav-link text-white rounded">
                    Data Talent
                </a>

                <a href="../produk/index.php" class="nav-link text-white rounded bg-secondary">
                    Paket Layanan
                </a>
            </nav>
        </aside>

        <!-- Konten utama -->
        <main class="col-md-9 col-lg-10 p-3 p-md-4">

    <div class="bg-white rounded-3 p-3 mb-4 shadow-sm">
        <h3 class="fw-bold mb-2">Edit Paket Layanan</h3>
        <p class="text-secondary mb-0">
            Perbarui informasi paket layanan Rumah Sleepcall.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-3 p-4">

        <h5 class="fw-bold mb-4">Form Edit Paket</h5>

        <form method="POST">

            <!-- Input nama produk -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk"
                    class="form-control py-2" maxlength="100" required
                    value="<?= htmlspecialchars($produk['nama_produk'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <!-- Input harga -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="harga"
                    class="form-control py-2" step="1" min="0" required
                    value="<?= htmlspecialchars($produk['harga'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <!-- Input stok -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok"
                    class="form-control py-2" step="1" min="0" required
                    value="<?= htmlspecialchars($produk['stok'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <button type="submit" class="btn btn-primary px-4">
                Simpan Perubahan
            </button>

            <a href="index.php" class="btn btn-secondary px-4">
                Batal
            </a>

        </form>
    </div>

    <div class="text-center text-muted small mt-4">
        SIMASET &copy; 2026 | Rumah Sleepcall
    </div>

</main>
        </div>
    </div>

<!-- Notifikasi SweetAlert2 -->
<?php if ($pesan != ''): ?>
<script>
Swal.fire({
    title: <?= json_encode($jenis == 'success' ? 'Berhasil!' : 'Gagal!') ?>,
    text: <?= json_encode($pesan) ?>,
    icon: <?= json_encode($jenis) ?>,
    confirmButtonText: 'OK'
}).then(() => {
    <?php if ($redirect): ?>
    window.location.href = 'index.php';
    <?php endif; ?>
});
</script>
<?php endif; ?>

</body>
</html>