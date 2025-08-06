<?php
header('Content-Type: application/json');
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM karyawan WHERE nama LIKE '%$q%' OR id_karyawan LIKE '%$q%'";
$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}
echo json_encode($data);
?>