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

// Menyiapkan query DELETE menggunakan prepared statement
$query = $koneksi->prepare(
    "DELETE FROM produk WHERE id_produk = :id"
);

// Mengukur waktu eksekusi query DELETE
$waktu_mulai = microtime(true);

// Menjalankan query untuk menghapus data berdasarkan ID
$query->execute([':id' => $id]);

// Menghitung waktu eksekusi query
$waktu_query = microtime(true) - $waktu_mulai;

// Menyimpan waktu eksekusi DELETE ke session
$_SESSION['waktu_delete_produk'] = $waktu_query;

// Memeriksa apakah ada data yang berhasil dihapus
if ($query->rowCount() > 0) {
    $pesan = 'Paket layanan berhasil dihapus!';
    $jenis = 'success';
} else {
    // Jika tidak ada data yang terhapus
    $pesan = 'Data paket tidak ditemukan!';
    $jenis = 'error';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Paket - SIMASET</title>

    <!-- Memanggil SweetAlert2 untuk menampilkan notifikasi -->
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
    // Mengarahkan kembali ke halaman daftar paket setelah tombol OK diklik
    window.location.href = 'index.php';
});
</script>

</body>
</html>