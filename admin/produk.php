<?php
session_start();
if ($_SESSION['status'] != "login") { header("Location: login.php"); exit(); }
include '../koneksi/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --primary-coffee: #3E2723; --accent-gold: #FFCA28; --bg-cream: #F5F5F5; }
        body { background-color: var(--bg-cream); font-family: 'Segoe UI', sans-serif; }
        
        .navbar-custom { background-color: var(--primary-coffee); }
        .navbar-brand { color: var(--accent-gold) !important; font-weight: bold; }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover, .nav-link.active { color: var(--accent-gold) !important; }

        .btn-gold { background-color: var(--accent-gold); color: #3E2723; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #ffb300; color: #3E2723; }
        
        .table-head-coffee { background-color: var(--primary-coffee) !important; color: white; }
    </style>
</head>
<body>

    <!-- NAVBAR COPY PASTE DARI DASHBOARD (Agar Konsisten) -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot-fill"></i> ADMIN BESEMAH</a>
            <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-4">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="produk.php"><i class="bi bi-box-seam me-1"></i> Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="pesanan.php"><i class="bi bi-cart-check me-1"></i> Pesanan</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark"><i class="bi bi-box-seam"></i> Daftar Produk Kopi</h3>
            <a href="tambah_produk.php" class="btn btn-gold shadow-sm"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Produk</a>
        </div>

        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-head-coffee">
                            <tr>
                                <th class="py-3 ps-3">No</th>
                                <th class="py-3">Gambar</th>
                                <th class="py-3">Nama Produk</th>
                                <th class="py-3">Harga</th>
                                <th class="py-3">Stok</th>
                                <th class="py-3 pe-3 text-center" width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($conn, "SELECT * FROM tb_produk ORDER BY id_produk DESC");
                            while($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td class="ps-3"><?= $no++; ?></td>
                                <td>
                                    <img src="../assets/img/<?= $row['gambar']; ?>" width="50" height="50" class="rounded-circle object-fit-cover border">
                                </td>
                                <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                                <td class="text-success fw-bold">Rp. <?= number_format($row['harga'],0,',','.'); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= $row['stok']; ?> pcs</span>
                                </td>
                                <td class="text-center pe-3">
                                    <a href="edit_produk.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus produk ini?');" title="Hapus"><i class="bi bi-trash-fill"></i></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>