<?php
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

$nama = $_POST['nama'];
$id = $_POST['id_karyawan'];
$jabatan = $_POST['jabatan'];
$status = $_POST['status'];

$query = "UPDATE karyawan SET nama='$nama', jabatan='$jabatan', status='$status' WHERE id_karyawan='$id'";
$result = mysqli_query($koneksi, $query);

if ($result) {
  echo "success";
} else {
  echo "error";
}
?>