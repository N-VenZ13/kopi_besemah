<?php
include 'koneksi/koneksi.php';

// Cek apakah tombol pesan sudah diklik
if (isset($_POST['btn_pesan'])) {

    // 1. Tangkap data dari form
    $id_produk      = $_POST['id_produk'];
    $harga_satuan   = $_POST['harga_satuan'];
    
    // Gunakan htmlspecialchars/mysqli_real_escape_string untuk keamanan dasar (Mencegah SQL Injection)
    $nama_pelanggan = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jumlah         = $_POST['jumlah'];

    // 2. Hitung Total Harga
    $total_harga = $harga_satuan * $jumlah;
    $status      = 'Pending'; // Status awal pesanan

    // 3. Simpan ke database (Tabel Pesanan)
    $query_insert = "INSERT INTO tb_pesanan (id_produk, nama_pelanggan, no_hp, alamat, jumlah, total_harga, status, tanggal_pesan) 
                     VALUES ('$id_produk', '$nama_pelanggan', '$no_hp', '$alamat', '$jumlah', '$total_harga', '$status', NOW())";

    if (mysqli_query($conn, $query_insert)) {
        // Jika berhasil, tampilkan alert javascript dan kembalikan ke halaman utama
        echo "<script>
                alert('Terima kasih! Pesanan Anda berhasil dibuat. Admin akan segera menghubungi via WhatsApp.');
                window.location = 'index.php';
              </script>";
    } else {
        // Jika gagal
        echo "Gagal menyimpan pesanan: " . mysqli_error($conn);
    }

} else {
    // Jika orang mencoba buka file ini tanpa lewat form
    header("Location: index.php");
}
?>