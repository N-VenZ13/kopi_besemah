<?php
session_start();
include '../koneksi/koneksi.php';

if (isset($_POST['btn_simpan'])) {
    $nama_produk = $_POST['nama_produk'];
    $keterangan  = $_POST['keterangan'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $nama_file   = $_FILES['gambar']['name'];
    $source      = $_FILES['gambar']['tmp_name'];
    $folder      = '../assets/img/';
    
    move_uploaded_file($source, $folder.$nama_file);

    $query = mysqli_query($conn, "INSERT INTO tb_produk VALUES (NULL, '$nama_produk', '$keterangan', '$harga', '$stok', '$nama_file')");

    if ($query) {
        echo "<script>alert('Produk Berhasil Ditambahkan!'); window.location='produk.php';</script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* CSS Tema Kopi */
        :root { --primary-coffee: #3E2723; --accent-gold: #FFCA28; --bg-cream: #F5F5F5; }
        body { background-color: var(--bg-cream); font-family: 'Segoe UI', sans-serif; }
        
        .card-header-coffee { background-color: var(--primary-coffee); color: white; }
        
        /* Mengubah warna glow saat input diklik */
        .form-control:focus {
            border-color: var(--primary-coffee);
            box-shadow: 0 0 0 0.25rem rgba(62, 39, 35, 0.25);
        }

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
                        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle-dotted me-2"></i>Form Tambah Produk</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Kopi</label>
                                <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Kopi Robusta Premium" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" placeholder="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Stok Awal</label>
                                    <input type="number" name="stok" class="form-control" placeholder="0" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan / Deskripsi</label>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Jelaskan rasa dan detail kopi..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Foto Produk</label>
                                <input type="file" name="gambar" class="form-control" required accept="image/*">
                                <small class="text-muted fst-italic">Format disarankan: JPG/PNG, Rasio Kotak (1:1)</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_simpan" class="btn btn-gold py-2"><i class="bi bi-save me-2"></i>SIMPAN PRODUK</button>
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