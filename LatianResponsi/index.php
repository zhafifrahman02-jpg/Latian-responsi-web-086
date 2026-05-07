<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$ambil_data = mysqli_query($koneksi, "SELECT * FROM assets");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - MAM System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">MAM.</a>
            <div class="navbar-nav ms-auto align-items-center">
                <span class="nav-link text-white me-3">Admin Multimedia</span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between mb-3 align-items-end">
            <div>
                <h4>Inventaris Alat Multimedia</h4>
                <span class="text-muted small">Kelola kamera, lensa, dan aksesoris studio.</span>
            </div>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Alat</a>
        </div>
        
        <div class="table-responsive bg-white p-3 shadow-sm rounded">
            <table class="table table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>NO</th>
                        <th>SERIAL NUMBER</th>
                        <th>NAMA ALAT</th>
                        <th>MERK</th>
                        <th>STATUS</th>
                        <th>JUMLAH</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_array($ambil_data)) { 
                        $warna = "";
                        if($row['status'] == "Maintenance") $warna = "table-warning";
                        if($row['status'] == "Dipinjam") $warna = "table-info";
                    ?>
                    <tr class="<?php echo $warna; ?>">
                        <td class="text-center"><?php echo $no++; ?></td>
                        <td><strong><?php echo $row['serial_number']; ?></strong></td>
                        <td><?php echo $row['nama_alat']; ?></td>
                        <td><?php echo $row['merk']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td class="text-center"><?php echo $row['jumlah']; ?></td>
                        <td class="text-center">
                            <a href="detail.php?id=<?php echo $row['id_asset']; ?>" class="btn btn-success btn-sm">Detail</a>
                            <a href="edit.php?id=<?php echo $row['id_asset']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id_asset']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>