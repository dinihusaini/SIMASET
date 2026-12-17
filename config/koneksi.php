<?php
// Membuat koneksi ke database menggunakan PDO
$koneksi = new PDO(
    "mysql:host=localhost;dbname=simaset_rumah_sleepcall;charset=utf8mb4",
    "root",
    ""
);

// Mengatur PDO agar menampilkan exception jika terjadi kesalahan database
$koneksi->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);
?>