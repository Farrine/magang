<?php
header('Content-Type: application/json');
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

$q = $_GET['q'] ?? '';
$sql = "SELECT sidik_jari.id_karyawan, presensi.id_finger, karyawan.nama, DATE(presensi.waktu) AS tanggal, TIME(presensi.waktu) AS waktu 
        FROM presensi
        JOIN sidik_jari ON presensi.id_finger = sidik_jari.id_finger
        JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
        WHERE karyawan.nama LIKE '%$q%' OR karyawan.id_karyawan LIKE '%$q%'
        ";
$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}
echo json_encode($data);
?>