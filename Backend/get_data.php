<?php
header('Content-Type: application/json');
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

// Cek koneksi
if ($koneksi->connect_error) {
    echo json_encode([]);
    exit;
}

// Ambil data dari tabel karyawan (misalnya)
$sql = "SELECT * FROM karyawan"; 
$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$koneksi->close();
?>
