<?php
session_start();
include '../koneksi/koneksi.php';

if (isset($_POST['btn_login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); 

    $query = mysqli_query($conn, "SELECT * FROM tb_admin WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['status'] = "login";
        $_SESSION['nama_admin'] = $data['nama_lengkap'];
        $_SESSION['id_admin'] = $data['id_admin'];
        header("Location: index.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Kopi Besemah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            /* Gambar Background Kopi */
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.95); /* Putih sedikit transparan */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .btn-coffee {
            background-color: #3E2723; /* Coklat Tua */
            color: #FFCA28; /* Emas */
            border: none;
            transition: 0.3s;
        }
        .btn-coffee:hover {
            background-color: #2c1b18;
            color: #fff;
        }
        .form-control:focus {
            border-color: #3E2723;
            box-shadow: 0 0 0 0.2rem rgba(62, 39, 35, 0.25);
        }
        .brand-logo { font-size: 3rem; color: #3E2723; }
    </style>
</head>
<body>

    <div class="card login-card border-0">
        <div class="text-center mb-4">
            <i class="bi bi-cup-hot-fill brand-logo"></i>
            <h4 class="fw-bold mt-2" style="color: #3E2723;">Admin Panel</h4>
            <p class="text-muted small">Silakan login untuk mengelola Kopi Besemah</p>
        </div>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger text-center py-2 fs-6"><?= $error; ?></div>
        <?php } ?>

        <form action="" method="POST">
            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username" required>
                <label for="floatingInput">Username</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
            </div>
            <div class="d-grid">
                <button type="submit" name="btn_login" class="btn btn-coffee btn-lg fw-bold">MASUK SEKARANG</button>
            </div>
        </form>
        
        <div class="text-center mt-4">
            <a href="../index.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Website</a>
        </div>
    </div>

</body>
</html>