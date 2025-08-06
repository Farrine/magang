<?php
include 'koneksi.php';

$sql = "TRUNCATE TABLE presensi";
echo mysqli_query($conn, $sql) ? "reset_berhasil" : "reset_gagal";
?>