<?php
include 'koneksi/koneksi.php';

// 1. Tangkap ID dari URL (contoh: detail.php?id=1)
$id_produk = $_GET['id'];

// 2. Ambil data produk spesifik berdasarkan ID tersebut
$query  = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id_produk = '$id_produk'");
$produk = mysqli_fetch_assoc($query);

// Jika produk tidak ditemukan (misal user iseng ganti ID di URL), kembalikan ke index
if (!$produk) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= $produk['nama_produk']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <!-- Tombol Kembali -->
        <a href="index.php" class="btn btn-outline-secondary mb-3">&larr; Kembali ke Menu</a>

        <div class="row bg-white p-4 shadow-sm rounded">
            <!-- Kolom Kiri: Gambar -->
            <div class="col-md-5 text-center">
                <img src="assets/img/<?= $produk['gambar']; ?>" class="img-fluid rounded" 
                     onerror="this.src='https://via.placeholder.com/500x500?text=Gambar+Produk'">
            </div>

            <!-- Kolom Kanan: Info & Form Pesan -->
            <div class="col-md-7">
                <h2 class="fw-bold"><?= $produk['nama_produk']; ?></h2>
                <h3 class="text-danger">Rp. <?= number_format($produk['harga'], 0, ',', '.'); ?> <span class="fs-6 text-muted">/ bungkus</span></h3>
                
                <p class="mt-3"><?= $produk['keterangan']; ?></p>
                <p class="text-muted">Sisa Stok: <strong><?= $produk['stok']; ?></strong></p>
                <hr>

                <h4 class="mb-3">Formulir Pemesanan</h4>
                
                <!-- FORM PEMESANAN -->
                <!-- Data dikirim ke proses_pesan.php dengan metode POST -->
                <form action="proses_pesan.php" method="POST">
                    
                    <!-- INPUT RAHASIA (Hidden) -->
                    <!-- Kita butuh ID dan Harga untuk proses di backend, tapi user tidak perlu lihat/ubah -->
                    <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
                    <input type="hidden" name="harga_satuan" value="<?= $produk['harga']; ?>">

                    <div class="mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_pelanggan" class="form-control" required placeholder="Contoh: Budi Santoso">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Nomor WhatsApp/HP</label>
                        <input type="number" name="no_hp" class="form-control" required placeholder="0812xxxxxxxx">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Alamat Lengkap (Termasuk Ongkir bayar ditempat)</label>
                        <textarea name="alamat" class="form-control" rows="3" required placeholder="Jalan, RT/RW, Kecamatan..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Pesanan</label>
                        <input type="number" name="jumlah" class="form-control" min="1" max="<?= $produk['stok']; ?>" required placeholder="Minimal 1">
                    </div>

                    <button type="submit" name="btn_pesan" class="btn btn-success w-100 fw-bold">KONFIRMASI PESANAN SEKARANG</button>
                </form>

            </div>
        </div>
    </div>

</body>
</html>