<?php
header('Content-Type: application/json');
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

// Ambil parameter
$nama = $_GET['nama'] ?? '';
$start = $_GET['startDate'] ?? '';
$end = $_GET['endDate'] ?? '';

// Bangun query dasar
$sql = "SELECT 
            karyawan.nama,
            karyawan.id_karyawan,
            DATE(presensi.waktu) AS tanggal,
            MIN(TIME(presensi.waktu)) AS jam_masuk,
            MAX(TIME(presensi.waktu)) AS jam_pulang
        FROM presensi
        JOIN sidik_jari ON presensi.id_finger = sidik_jari.id_finger
        JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
        WHERE 1=1";

// Filter berdasarkan nama (jika ada)
if (!empty($nama)) {
    $nama = $koneksi->real_escape_string($nama);
    $sql .= " AND karyawan.nama LIKE '%$nama%'";
}

// Filter berdasarkan tanggal
if (!empty($start) && !empty($end)) {
    $sql .= " AND DATE(presensi.waktu) BETWEEN '$start' AND '$end'";
}  elseif (!empty($start) && empty($end)) {
    $sql .= " AND DATE(presensi.waktu) = '$start'";
}

$sql .= " GROUP BY karyawan.nama, DATE(presensi.waktu)
          ORDER BY DATE(presensi.waktu) DESC";

$result = $koneksi->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    if ($row['jam_masuk'] == $row['jam_pulang']) {
        $row['jam_pulang'] = '-';
    }
    $data[] = $row;
}

echo json_encode($data);
?>