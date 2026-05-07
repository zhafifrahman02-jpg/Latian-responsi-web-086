<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $cek = mysqli_query($koneksi, $query);
    $jumlah = mysqli_num_rows($cek);

    if ($jumlah > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - MAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-foto {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1452587925148-ce544e77e70d?q=80&w=1000');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    <div class="row g-0" style="height: 100vh;">
        <div class="col-md-4 p-5 d-flex flex-column justify-content-center bg-white">
            <h2 class="fw-bold">MAM.</h2>
            <h4 class="mt-3">Selamat Datang</h4>
            <p class="text-muted">Portal Manajemen Kamera, Lensa dan Perlengkapan Produksi.</p>
            
            <form method="POST" class="mt-4">
                <div class="mb-3">
                    <label class="fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                <button type="submit" name="login" class="btn btn-dark w-100 mb-3">Masuk Sekarang</button>
                <p class="text-center small">Belum punya akun? <a href="register.php" class="text-dark fw-bold">Daftar Akun</a></p>
            </form>
        </div>

        <div class="col-md-8 bg-foto d-flex align-items-center justify-content-center text-white text-center">
            <div>
                <h1 class="fw-bold">Capture Every Asset</h1>
                <p>Sistem Terpadu untuk Monitoring Kamera, Lensa, dan Peralatan Kreatif.</p>
            </div>
        </div>
    </div>
</body>
</html>