<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM assets WHERE id_asset = '$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container"><a class="navbar-brand fw-bold" href="index.php">MAM.</a></div>
    </nav>

    <div class="container">
        <div class="col-md-7 mx-auto"> <div class="card shadow-sm overflow-hidden">
                <div style="aspect-ratio: 4/3; background: #eee;">
                    <img src="<?php echo $data['url_gambar']; ?>" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div class="card-body p-4">
                    <span class="badge bg-success float-end"><?php echo $data['status']; ?></span>
                    <small class="text-muted d-block">SERIAL NUMBER</small>
                    <h4 class="fw-bold"><?php echo $data['serial_number']; ?></h4>
                    <hr>
                    <h5><?php echo $data['nama_alat']; ?></h5>
                    <p class="text-muted">Merk: <?php echo $data['merk']; ?></p>
                    <p><strong>Ketersediaan:</strong> <?php echo $data['jumlah']; ?> Unit</p>
                    <div class="mt-4">
                        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-dark px-4">Edit Data</a>
                        <a href="index.php" class="btn btn-outline-secondary px-4">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>