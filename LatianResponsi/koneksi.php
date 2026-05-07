<?php
$koneksi = mysqli_connect("localhost", "root", "", "latres_web_si-d");

if (!$koneksi) {
    echo "Koneksi ke database gagal!";
}
?>