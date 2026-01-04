<?php
session_start();
include '../koneksi/koneksi.php';

$id_produk = $_GET['id'];
$query_data = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id_produk = '$id_produk'");
$data = mysqli_fetch_assoc($query_data);

if (isset($_POST['btn_update'])) {
    $nama_produk = $_POST['nama_produk'];
    $keterangan  = $_POST['keterangan'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    
    $nama_file   = $_FILES['gambar']['name'];
    
    if ($nama_file != "") {
        if (file_exists("../assets/img/" . $data['gambar'])) {
            unlink("../assets/img/" . $data['gambar']);
        }
        $source = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($source, "../assets/img/".$nama_file);
        $query_update = "UPDATE tb_produk SET nama_produk = '$nama_produk', keterangan = '$keterangan', harga = '$harga', stok = '$stok', gambar = '$nama_file' WHERE id_produk = '$id_produk'";
    } else {
        $query_update = "UPDATE tb_produk SET nama_produk = '$nama_produk', keterangan = '$keterangan', harga = '$harga', stok = '$stok' WHERE id_produk = '$id_produk'";
    }

    $run = mysqli_query($conn, $query_update);

    if ($run) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='produk.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --primary-coffee: #3E2723; --accent-gold: #FFCA28; --bg-cream: #F5F5F5; }
        body { background-color: var(--bg-cream); font-family: 'Segoe UI', sans-serif; }
        
        .card-header-coffee { background-color: var(--primary-coffee); color: white; }
        .form-control:focus { border-color: var(--primary-coffee); box-shadow: 0 0 0 0.25rem rgba(62, 39, 35, 0.25); }
        .btn-gold { background-color: var(--accent-gold); color: #3E2723; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #ffb300; color: #3E2723; }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow border-0 rounded-3">
                    <div class="card-header card-header-coffee p-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Produk</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Kopi</label>
                                <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Stok</label>
                                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3" required><?= $data['keterangan']; ?></textarea>
                            </div>

                            <div class="mb-4 p-3 bg-light border rounded">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center">
                                        <img src="../assets/img/<?= $data['gambar']; ?>" class="img-fluid rounded shadow-sm border" style="max-height: 100px;">
                                        <div class="small text-muted mt-1">Foto Saat Ini</div>
                                    </div>
                                    <div class="col-md-9">
                                        <label class="form-label fw-bold">Ganti Foto (Opsional)</label>
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_update" class="btn btn-gold py-2"><i class="bi bi-check-circle-fill me-2"></i>UPDATE PRODUK</button>
                                <a href="produk.php" class="btn btn-light border text-muted">Batal & Kembali</a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>