<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_karyawan.xls");
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nama</th><th>Jabatan</th><th>Status</th></tr>";

$query = mysqli_query($koneksi, "SELECT * FROM karyawan");

if (mysqli_num_rows($query) > 0) {
    while ($data = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>{$data['id_karyawan']}</td>";
        echo "<td>{$data['nama']}</td>";
        echo "<td>{$data['jabatan']}</td>";
        echo "<td>{$data['status']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' align='center'>Tidak ada data</td></tr>";
}
echo "</table>";
?>