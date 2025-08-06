<?php
header('Content-Type: application/json');
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

// Cek koneksi
if ($koneksi->connect_error) {
    echo json_encode([]);
    exit;
}

// Ambil data dari tabel
$sql = "SELECT karyawan.nama, karyawan.id_karyawan, sidik_jari.id_finger, presensi.waktu, DATE(presensi.waktu) AS tanggal, TIME(presensi.waktu) AS waktu
        FROM presensi
        JOIN sidik_jari ON presensi.id_finger = sidik_jari.id_finger
        JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
        ORDER BY presensi.waktu DESC";
$result = $koneksi->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$koneksi->close();
?>