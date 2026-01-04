<?php
session_start();
if ($_SESSION['status'] != "login") { header("Location: login.php"); exit(); }
include '../koneksi/koneksi.php';

// Logika Update Status
if (isset($_POST['update_status'])) {
    $id_pesanan_update = $_POST['id_pesanan'];
    $status_baru = $_POST['status'];
    
    $query = mysqli_query($conn, "UPDATE tb_pesanan SET status='$status_baru' WHERE id_pesanan='$id_pesanan_update'");
    
    if($query) {
        echo "<script>alert('Status pesanan berhasil diperbarui!'); window.location='pesanan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* TEMA KOPI PREMIUM */
        :root { --primary-coffee: #3E2723; --accent-gold: #FFCA28; --bg-cream: #F5F5F5; }
        body { background-color: var(--bg-cream); font-family: 'Segoe UI', sans-serif; }
        
        .navbar-custom { background-color: var(--primary-coffee); }
        .navbar-brand { color: var(--accent-gold) !important; font-weight: bold; }
        .nav-link { color: rgba(255,255,255,0.8) !important; }
        .nav-link:hover, .nav-link.active { color: var(--accent-gold) !important; }
        
        .table-head-coffee { background-color: var(--primary-coffee) !important; color: white; }
        
        /* Styling Dropdown Status */
        .status-select:focus {
            border-color: var(--primary-coffee);
            box-shadow: 0 0 0 0.2rem rgba(62, 39, 35, 0.25);
        }
        .btn-coffee { background-color: var(--primary-coffee); color: white; border: none; }
        .btn-coffee:hover { background-color: #2c1b18; color: var(--accent-gold); }
    </style>
</head>
<body>

    <!-- NAVBAR (Sama dengan halaman lain) -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-cup-hot-fill"></i> ADMIN BESEMAH</a>
            <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-4">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="produk.php"><i class="bi bi-box-seam me-1"></i> Produk</a></li>
                    <li class="nav-item"><a class="nav-link active" href="pesanan.php"><i class="bi bi-cart-check me-1"></i> Pesanan</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0"><i class="bi bi-clipboard-data"></i> Data Pesanan Masuk</h3>
                <p class="text-muted small mb-0">Pantau dan update status pesanan pelanggan di sini.</p>
            </div>
            <!-- Tombol Cetak Laporan -->
            <a href="laporan.php" target="_blank" class="btn btn-success shadow-sm fw-bold">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-head-coffee">
                            <tr>
                                <th class="py-3 ps-3">ID</th>
                                <th class="py-3">Info Pelanggan</th>
                                <th class="py-3">Detail Produk</th>
                                <th class="py-3">Total Harga</th>
                                <th class="py-3">Status Saat Ini</th>
                                <th class="py-3 pe-3 text-center" width="220">Aksi Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query Join
                            $query = mysqli_query($conn, "SELECT tb_pesanan.*, tb_produk.nama_produk 
                                                          FROM tb_pesanan 
                                                          JOIN tb_produk ON tb_pesanan.id_produk = tb_produk.id_produk 
                                                          ORDER BY tb_pesanan.id_pesanan DESC");
                            
                            while($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold text-muted">#<?= $row['id_pesanan']; ?></td>
                                
                                <td>
                                    <div class="fw-bold text-dark"><?= $row['nama_pelanggan']; ?></div>
                                    <div class="small text-muted"><i class="bi bi-whatsapp me-1"></i><?= $row['no_hp']; ?></div>
                                    <div class="small text-muted text-truncate" style="max-width: 150px;">
                                        <i class="bi bi-geo-alt me-1"></i><?= $row['alamat']; ?>
                                    </div>
                                </td>
                                
                                <td>
                                    <span class="d-block fw-semibold"><?= $row['nama_produk']; ?></span>
                                    <span class="badge bg-light text-dark border border-secondary mt-1">
                                        Qty: <?= $row['jumlah']; ?> Bungkus
                                    </span>
                                </td>
                                
                                <td class="fw-bold text-success">Rp. <?= number_format($row['total_harga'],0,',','.'); ?></td>
                                
                                <td>
                                    <?php 
                                        if($row['status']=='Pending') 
                                            echo '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Menunggu</span>';
                                        elseif($row['status']=='Proses') 
                                            echo '<span class="badge bg-primary"><i class="bi bi-arrow-repeat"></i> Diproses</span>';
                                        elseif($row['status']=='Selesai') 
                                            echo '<span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>';
                                        else 
                                            echo '<span class="badge bg-danger"><i class="bi bi-x-circle-fill"></i> Batal</span>';
                                    ?>
                                </td>
                                
                                <td class="pe-3">
                                    <form action="" method="POST" class="d-flex gap-2 justify-content-end">
                                        <input type="hidden" name="id_pesanan" value="<?= $row['id_pesanan']; ?>">
                                        
                                        <select name="status" class="form-select form-select-sm status-select" style="width: 110px;">
                                            <option value="Pending" <?= ($row['status']=='Pending')?'selected':''; ?>>Pending</option>
                                            <option value="Proses" <?= ($row['status']=='Proses')?'selected':''; ?>>Proses</option>
                                            <option value="Selesai" <?= ($row['status']=='Selesai')?'selected':''; ?>>Selesai</option>
                                            <option value="Batal" <?= ($row['status']=='Batal')?'selected':''; ?>>Batal</option>
                                        </select>
                                        
                                        <button type="submit" name="update_status" class="btn btn-sm btn-coffee" title="Simpan Perubahan">
                                            <i class="bi bi-save"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Pesan kecil di bawah -->
        <div class="mt-3 text-muted small">
            <i class="bi bi-info-circle me-1"></i> Pesanan "Pending" adalah pesanan baru yang belum diproses. Segera hubungi pelanggan via WhatsApp.
        </div>
    </div>

</body>
</html>