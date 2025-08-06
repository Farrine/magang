<?php
header('Content-Type: application/json');

$koneksi = new mysqli("localhost", "root", "", "db_presensi");

if ($koneksi->connect_error) {
    echo json_encode(["error" => "Koneksi gagal"]);
    exit;
}

$sql = "SELECT sidik_jari.id_finger, sidik_jari.id_karyawan, karyawan.nama, DATE(sidik_jari.waktu) AS tanggal, TIME(sidik_jari.waktu) AS waktu
        FROM sidik_jari
        JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
        ORDER BY sidik_jari.waktu DESC";

$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$koneksi->close();
?>
