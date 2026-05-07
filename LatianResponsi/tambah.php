<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $sn = $_POST['sn']; $nama = $_POST['nama']; $merk = $_POST['merk'];
    $status = $_POST['status']; $jumlah = $_POST['jumlah']; $url = $_POST['url'];

    $query = "INSERT INTO assets (serial_number, nama_alat, merk, status, jumlah, url_gambar) VALUES ('$sn', '$nama', '$merk', '$status', '$jumlah', '$url')";
    if (mysqli_query($koneksi, $query)) { header("Location: index.php"); }
    else { echo "<script>alert('Gagal! Serial Number duplikat.');</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container"><a class="navbar-brand fw-bold" href="index.php">MAM.</a></div>
    </nav>

    <div class="container">
        <div class="col-md-9 mx-auto"> <div class="card shadow-sm p-4">
                <h3>Registrasi Alat Baru</h3>
                <hr>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Serial Number</label>
                            <input type="text" name="sn" class="form-control" placeholder="Contoh: CAM-SONY-001" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Nama Alat</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Merk</label>
                            <input type="text" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Status Awal</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia">Tersedia</option>
                                <option value="Dipinjam">Dipinjam</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">URL Gambar Alat</label>
                        <input type="text" name="url" class="form-control" placeholder="http://..." required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Jumlah Unit</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-dark w-100">Simpan Alat Multimedia</button>
                    <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>