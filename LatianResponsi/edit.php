<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM assets WHERE id_asset = '$id'"));

if (isset($_POST['update'])) {
    $sn = $_POST['sn']; $nama = $_POST['nama']; $merk = $_POST['merk'];
    $status = $_POST['status']; $jumlah = $_POST['jumlah']; $url = $_POST['url'];

    $query = "UPDATE assets SET serial_number='$sn', nama_alat='$nama', merk='$merk', status='$status', jumlah='$jumlah', url_gambar='$url' WHERE id_asset = '$id'";
    if (mysqli_query($koneksi, $query)) { header("Location: index.php"); }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container"><a class="navbar-brand fw-bold" href="index.php">MAM.</a></div>
    </nav>

    <div class="container">
        <div class="col-md-9 mx-auto"> <div class="card shadow-sm p-4">
                <h3>Perbarui Informasi Asset</h3>
                <hr>
                <form method="POST">
                    <div class="mb-3">
                        <label class="fw-bold">Serial Number</label>
                        <input type="text" name="sn" value="<?php echo $data['serial_number']; ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Nama Alat</label>
                        <input type="text" name="nama" value="<?php echo $data['nama_alat']; ?>" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Merk</label>
                            <input type="text" name="merk" value="<?php echo $data['merk']; ?>" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia" <?php if($data['status'] == 'Tersedia') echo 'selected'; ?>>Tersedia</option>
                                <option value="Dipinjam" <?php if($data['status'] == 'Dipinjam') echo 'selected'; ?>>Dipinjam</option>
                                <option value="Maintenance" <?php if($data['status'] == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">URL Gambar</label>
                        <input type="text" name="url" value="<?php echo $data['url_gambar']; ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Jumlah</label>
                        <input type="number" name="jumlah" value="<?php echo $data['jumlah']; ?>" class="form-control" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-dark w-100">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>