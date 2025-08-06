<?php
include 'koneksi.php';

if (isset($_POST['id_finger'])) {
    $id = $_POST['id_finger'];
    $sql = "DELETE FROM sidik_jari WHERE id_finger = '$id'";
    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil dihapus";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "Parameter id_finger tidak ditemukan";
}
?>