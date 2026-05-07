<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password == $confirm) {
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        $simpan = mysqli_query($koneksi, $query);

        if ($simpan) {
            echo "<script>alert('Akun berhasil dibuat! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Username mungkin sudah ada!');</script>";
        }
    } else {
        echo "<script>alert('Password dan Confirm Password tidak sama!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - MAM</title>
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
            <h4 class="mt-3">Daftar Admin Baru</h4>
            <p class="text-muted">Kelola stok kamera, lensa dan perlengkapan produksi dengan mudah.</p>
            
            <form method="POST" class="mt-4">
                <div class="mb-3">
                    <label class="fw-bold">Username Admin</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                <div class="mb-4">
                    <label class="fw-bold">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Masukkan Ulang Password" required>
                </div>
                <button type="submit" name="daftar" class="btn btn-dark w-100 mb-3">Buat Akun Sekarang</button>
                <p class="text-center small">Sudah punya akun? <a href="login.php" class="text-dark fw-bold">Masuk di sini</a></p>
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