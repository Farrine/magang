<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=sidikjari_karyawan.xls");
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

echo "<table border='1'>";
echo "<tr><th>Nama</th><th>ID</th><th>ID Finger</th></tr>";

$query = mysqli_query($koneksi, "
                    SELECT sidik_jari.id_finger, sidik_jari.id_karyawan, sidik_jari.waktu, karyawan.nama
                    FROM sidik_jari
                    JOIN karyawan ON sidik_jari.id_karyawan = karyawan.id_karyawan
                    ");

if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>{$row['nama']}</td>";
        echo "<td>{$row['id_karyawan']}</td>";
        echo "<td>{$row['id_finger']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' align='center'>Tidak ada data</td></tr>";
}
echo "</table>";
?>