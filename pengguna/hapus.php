<?php
session_start();

// Memanggil koneksi database
require_once '../config/koneksi.php';

// Mengambil ID talent dari URL
$id = $_GET['id'] ?? null;

// Memvalidasi ID agar berupa angka positif
if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    die("ID talent tidak valid.");
}

// Menyiapkan query DELETE menggunakan prepared statement
$query = $koneksi->prepare(
    "DELETE FROM pengguna WHERE id_pengguna = :id"
);

// Mengukur waktu eksekusi query DELETE
$waktu_mulai = microtime(true);

// Menjalankan query untuk menghapus data berdasarkan ID
$query->execute([':id' => $id]);

// Menghitung waktu eksekusi query
$waktu_query = microtime(true) - $waktu_mulai;

// Menyimpan waktu eksekusi DELETE ke session
$_SESSION['waktu_delete_talent'] = $waktu_query;

// Memeriksa apakah ada data yang berhasil dihapus
if ($query->rowCount() > 0) {
    $pesan = 'Data talent berhasil dihapus!';
    $jenis = 'success';
} else {
    // Jika tidak ada data yang terhapus
    $pesan = 'Data talent tidak ditemukan!';
    $jenis = 'error';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Talent - SIMASET</title>

    <!-- Memanggil library SweetAlert2 untuk menampilkan notifikasi -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
// Menampilkan notifikasi hasil proses penghapusan
Swal.fire({
    title: <?= json_encode($jenis == 'success' ? 'Berhasil!' : 'Gagal!') ?>,
    text: <?= json_encode($pesan) ?>,
    icon: <?= json_encode($jenis) ?>,
    confirmButtonText: 'OK'
}).then(() => {
    // Mengarahkan kembali ke halaman daftar talent setelah tombol OK diklik
    window.location.href = 'index.php';
});
</script>

</body>
</html>