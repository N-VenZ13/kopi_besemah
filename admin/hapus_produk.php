<?php
include '../koneksi/koneksi.php';

$id = $_GET['id'];

// 1. Ambil nama gambar dulu sebelum dihapus datanya
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM tb_produk WHERE id_produk = '$id'"));
$gambar_lama = $data['gambar'];

// 2. Hapus file gambar fisik di folder assets/img
// unlink() adalah fungsi PHP untuk menghapus file
if (file_exists("../assets/img/$gambar_lama")) {
    unlink("../assets/img/$gambar_lama");
}

// 3. Hapus data di database
$query = mysqli_query($conn, "DELETE FROM tb_produk WHERE id_produk = '$id'");

if ($query) {
    echo "<script>alert('Produk berhasil dihapus!'); window.location='produk.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
?>