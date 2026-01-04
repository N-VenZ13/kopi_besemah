<?php
// Konfigurasi Database
$host       = "localhost";
$user       = "root";
$pass       = ""; // Kosongkan jika pakai XAMPP default
$db         = "db_kopi_besemah";

// Perintah Koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi (Opsional, untuk testing saja)
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi Berhasil!"; 
    // Baris echo di atas nanti kita hapus/komentar kalau sudah fix berhasil
    // agar tulisan 'Koneksi Berhasil' tidak muncul di website.
}
?>