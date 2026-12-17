<?php
// Menghubungkan aplikasi dengan database
require_once '../config/koneksi.php';

// Menyiapkan variabel notifikasi dan pengalihan halaman
$pesan = '';
$jenis = '';
$redirect = false;

// Memeriksa apakah formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil dan membersihkan input
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Memvalidasi nama, panjang input, dan format email
    if (
        $nama == '' ||
        $email == '' ||
        strlen($nama) > 100 ||
        strlen($email) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $pesan = 'Nama dan email harus diisi dengan format yang benar!';
        $jenis = 'error';

    } else {
        try {
            // Menyiapkan query INSERT menggunakan Prepared Statements
            $query = $koneksi->prepare(
                "INSERT INTO pengguna (nama, email) VALUES (:nama, :email)"
            );

            // Mengukur waktu eksekusi query INSERT
            $waktu_mulai = microtime(true);

            // Menjalankan query dengan parameter input
            $query->execute([
                ':nama' => $nama,
                ':email' => $email
            ]);

            // Menghitung waktu eksekusi query
            $waktu_query = microtime(true) - $waktu_mulai;

            session_start();
            $_SESSION['waktu_insert_talent'] = $waktu_query;

            // Menyiapkan notifikasi keberhasilan
            $pesan = 'Data talent berhasil ditambahkan!';
            $jenis = 'success';
            $redirect = true;

        } catch (PDOException $e) {
            // Menangani kegagalan penyimpanan, termasuk email duplikat
            $pesan = 'Gagal menambahkan data. Email mungkin sudah digunakan.';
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
    <title>Tambah Talent - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        <h5 class="fw-bold mb-1">Tambah Talent</h5>
        <small class="text-muted">Formulir penambahan data talent Rumah Sleepcall</small>
    </div>

    <!-- Formulir tambah talent -->
    <div class="card border-0 shadow-sm rounded-3 p-4">
        <h4 class="fw-bold mb-1">Form Tambah Talent</h4>
        <p class="text-muted mb-4">Masukkan informasi talent yang ingin didaftarkan.</p>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="100" required>
            </div>

            <!-- Tombol simpan dan batal -->
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>

        </form>
    </div>

    <!-- Footer -->
    <div class="text-center text-muted small mt-4">
        SIMASET &copy; 2026 | Rumah Sleepcall
    </div>

</main>
        </div>
    </div>

<?php if ($pesan != ''): ?>
<script>
// Menampilkan notifikasi hasil penyimpanan
Swal.fire({
    title: <?= json_encode($jenis == 'success' ? 'Berhasil!' : 'Gagal!') ?>,
    text: <?= json_encode($pesan) ?>,
    icon: <?= json_encode($jenis) ?>,
    confirmButtonText: 'OK'
}).then(() => {
    // Kembali ke daftar talent jika berhasil
    <?php if ($redirect): ?>
    window.location.href = 'index.php';
    <?php endif; ?>
});
</script>
<?php endif; ?>

</body>
</html>