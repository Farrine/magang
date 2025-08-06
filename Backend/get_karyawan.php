<?php
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

header('Content-Type: application/json');

if (isset($_GET['id_karyawan'])) {
    $id = $_GET['id_karyawan'];
    $id = mysqli_real_escape_string($koneksi, $id); // hindari injection

    $query = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");

    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "Data tidak ditemukan"]);
    }
} else {
    echo json_encode(["error" => "ID tidak dikirim"]);
}
?>