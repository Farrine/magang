<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=rekap_presensi.xls");
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

$tanggal_awal = $_GET['startDate'] ?? '';
$tanggal_akhir = $_GET['endDate'] ?? '';
$nama = $_GET['nama'] ?? '';

echo "<table border='1'>";
echo "<tr><th>Nama</th><th>ID</th><th>ID Finger</th><th>Tanggal</th><th>Waktu Masuk</th><th>Waktu Keluar</th></tr>";

$sql = "SELECT karyawan.nama, karyawan.id_karyawan, presensi.id_finger, DATE(presensi.waktu) AS tanggal, MIN(TIME(presensi.waktu)) AS jam_masuk, MAX(TIME(presensi.waktu)) AS jam_pulang
        FROM presensi
        JOIN sidik_jari ON presensi.id_finger = sidik_jari.id_finger
        JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
        ";

$where = [];

if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
    $where[] = "DATE(presensi.waktu) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
} elseif(!empty($tanggal_awal)){
    $where[] ="DATE(presensi.waktu = '$tanggal_awal'";
} elseif(!empty($tanggal_akhir)){
    $where[] ="DATE(presensi.waktu = '$tanggal_akhir'";
}

if (!empty($nama)) {
    $where[] = "karyawan.nama LIKE '%$nama%'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Lanjutkan query
$sql .= " GROUP BY karyawan.nama, DATE(presensi.waktu)
          ORDER BY tanggal DESC";

$query = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        if ($row['jam_masuk'] == $row['jam_pulang']) {
            $row['jam_pulang'] = '-';
        }
        echo "<tr>";
        echo "<td>{$row['nama']}</td>";
        echo "<td>{$row['id_karyawan']}</td>";
        echo "<td>{$row['id_finger']}</td>";
        echo "<td>{$row['tanggal']}</td>";
        echo "<td>{$row['jam_masuk']}</td>";
        echo "<td>{$row['jam_pulang']}</td>";
        echo "</tr>";
    }
} elseif (mysqli_num_rows($query) == 0) {
    echo "<tr><td colspan='6' align='center'>Tidak ada data</td></tr>";
}