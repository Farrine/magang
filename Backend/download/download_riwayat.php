<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=riwayat_presensi.xls");
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>ID Finger</th><th>Tanggal</th><th>Waktu</th></tr>";

$query = mysqli_query($koneksi, 
                    "SELECT sidik_jari.id_finger, DATE(presensi.waktu) AS tanggal, TIME(presensi.waktu) AS waktu, karyawan.nama, karyawan.id_karyawan
                    FROM presensi
                    JOIN sidik_jari ON presensi.id_finger = sidik_jari.id_finger
                    JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
                    ");

if (mysqli_num_rows($query) > 0) {                   
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>{$row['id_karyawan']}</td>";
        echo "<td>{$row['nama']}</td>";
        echo "<td>{$row['id_finger']}</td>";
        echo "<td>{$row['tanggal']}</td>";
        echo "<td>{$row['waktu']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' align='center'>Tidak ada data</td></tr>";
}
echo "</table>";
?>