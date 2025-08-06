<?php
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

if (isset($_GET['id'])) {
    $id_karyawan = $_GET['id'];

    // Hapus data sidik jari dan presensi yang terkait (jika perlu)
    $koneksi->query("DELETE FROM presensi WHERE id_finger IN (SELECT id_finger FROM sidik_jari WHERE id_karyawan = '$id_karyawan')");
    $koneksi->query("DELETE FROM sidik_jari WHERE id_karyawan = '$id_karyawan'");
    
    // Hapus data karyawan
    $koneksi->query("DELETE FROM karyawan WHERE id_karyawan = '$id_karyawan'");

    echo "success";
} else {
    echo "id not set";
}
?>