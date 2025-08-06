<?php
include 'koneksi.php';
$id = $_POST['id_karyawan'];

$sql = "SELECT * FROM karyawan WHERE id_karyawan = '$id' AND status = 'aktif'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "valid";
} else {
    echo "tidak valid";
}
?>