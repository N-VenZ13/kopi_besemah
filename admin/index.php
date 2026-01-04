<?php
session_start();
if ($_SESSION['status'] != "login") { header("Location: login.php"); exit(); }
include '../koneksi/koneksi.php';

$hitung_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_produk"));
$hitung_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_pesanan"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Kopi Besemah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* CSS KHUSUS ADMIN */
        :root {
            --primary-coffee: #3E2723;
            --accent-gold: #FFCA28;
            --bg-cream: #F5F5F5;
        }
        body { background-color: var(--bg-cream); font-family: 'Segoe UI', sans-serif; }
        
        /* Navbar Style */
        .navbar-custom { background-color: var(--primary-coffee); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .navbar-brand { color: var(--accent-gold) !important; font-weight: bold; letter-spacing: 1px; }
        .nav-link { color: rgba(255,255,255,0.8) !important; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--accent-gold) !important; }
        
        /* Card Stats Style */
        .card-stat { border: none; border-radius: 15px; color: white; position: relative; overflow: hidden; transition: transform 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .card-stat .icon-bg { position: absolute; right: 15px; bottom: -10px; font-size: 5rem; opacity: 0.2; }
        
        .bg-gradient-coffee { background: linear-gradient(45deg, #3E2723, #5D4037); }
        .bg-gradient-gold { background: linear-gradient(45deg, #F57F17, #FFB300); }
    </style>
</head>
<body>

    <!-- NAVBAR PREMIUM -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot-fill"></i> ADMIN BESEMAH</a>
            <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-4">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="produk.php"><i class="bi bi-box-seam me-1"></i> Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="pesanan.php"><i class="bi bi-cart-check me-1"></i> Pesanan</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <?= $_SESSION['nama_admin']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mt-5">
        <h3 class="mb-4 text-dark fw-bold">Overview Bisnis</h3>

        <div class="row">
            <!-- Kartu Produk -->
            <div class="col-md-6 mb-4">
                <div class="card card-stat bg-gradient-coffee p-3 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-white-50">Total Produk</h5>
                        <h1 class="display-4 fw-bold"><?= $hitung_produk; ?></h1>
                        <p class="mb-0">Varian kopi tersedia</p>
                        <i class="bi bi-box-seam icon-bg"></i>
                    </div>
                    <a href="produk.php" class="stretched-link"></a>
                </div>
            </div>

            <!-- Kartu Pesanan -->
            <div class="col-md-6 mb-4">
                <div class="card card-stat bg-gradient-gold p-3 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-white-50">Pesanan Masuk</h5>
                        <h1 class="display-4 fw-bold"><?= $hitung_pesanan; ?></h1>
                        <p class="mb-0">Transaksi tercatat</p>
                        <i class="bi bi-cart4 icon-bg"></i>
                    </div>
                    <a href="pesanan.php" class="stretched-link"></a>
                </div>
            </div>
        </div>
        
        <div class="alert alert-light border shadow-sm mt-3">
            <strong>💡 Info Admin:</strong> Pastikan selalu cek menu <b>Pesanan</b> setiap hari untuk memproses orderan pelanggan.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>