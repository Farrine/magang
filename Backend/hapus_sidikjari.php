<?php
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

if (isset($_GET['id'])) {
    $id_finger = $_GET['id'];

    // Hapus data presensi yang terkait
    $koneksi->query("DELETE FROM presensi WHERE id_finger = '$id_finger'");
    
    // Hapus data sidik jari
    $koneksi->query("DELETE FROM sidik_jari WHERE id_finger = '$id_finger'");

    echo "success";
} else {
    echo "id not set";
}
?>