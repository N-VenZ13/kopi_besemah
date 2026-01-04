<?php
// Panggil koneksi database
include 'koneksi/koneksi.php';

// Ambil data produk dari database
$query = mysqli_query($conn, "SELECT * FROM tb_produk ORDER BY id_produk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Besemah Pagaralam</title>
    <!-- Kita gunakan Bootstrap CDN (Online) agar langsung jalan tanpa download file dulu -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS Tambahan untuk mempercantik */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=1000&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover; /* Agar gambar tidak gepeng */
            background-color: #ddd; /* Warna abu-abu kalau gambar tidak ada */
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR (Menu Atas) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">☕ KOPI BESEMAH</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                    <!-- Tombol Login Admin -->
                    <li class="nav-item ms-3">
                        <a class="btn btn-outline-light btn-sm mt-1" href="admin/login.php">Login Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION (Banner Selamat Datang) -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Cita Rasa Kopi Pagaralam</h1>
            <p class="lead">Nikmati keaslian kopi robusta dan arabika langsung dari tanah Besemah.</p>
            <a href="#produk" class="btn btn-warning btn-lg fw-bold mt-3">Pesan Sekarang</a>
        </div>
    </div>

    <!-- 3. DAFTAR PRODUK (Looping PHP) -->
    <div class="container py-5" id="produk">
        <h2 class="text-center mb-4">Pilihan Kopi Terbaik</h2>
        
        <div class="row">
            <?php 
            // Mulai Looping: Selama ada data di database, buat kartu produk
            while($row = mysqli_fetch_assoc($query)){ 
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <!-- Placeholder gambar sementara -->
                    <img src="assets/img/<?= $row['gambar']; ?>" class="card-img-top" alt="<?= $row['nama_produk']; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?= $row['nama_produk']; ?></h5>
                        <p class="card-text text-muted small">
                            <?= substr($row['keterangan'], 0, 80); ?>... <!-- Potong teks jika terlalu panjang -->
                        </p>
                        <h6 class="text-danger fw-bold mb-3">Rp. <?= number_format($row['harga'], 0, ',', '.'); ?></h6>
                        
                        <div class="d-grid">
                            <!-- Link tombol menuju halaman detail -->
                            <a href="detail.php?id=<?= $row['id_produk']; ?>" class="btn btn-dark">Lihat Detail & Pesan</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php } // Akhir Looping ?>
        </div>
    </div>

    <!-- 4. FOOTER -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© 2024 Sistem Informasi Pemesanan Kopi Besemah. Created by Nabila.</p>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>