<?php
include 'koneksi.php';

if (isset($_POST['id_finger'])) {
    $id_finger = $_POST['id_finger'];

    $result = mysqli_query($conn, "SELECT * FROM sidik_jari WHERE id_finger = '$id_finger'");
    if (mysqli_num_rows($result) > 0) {
        date_default_timezone_set("Asia/Jakarta");
        $waktu = date("Y-m-d H:i:s");

        $sql = "INSERT INTO presensi (id_finger, waktu) VALUES ('$id_finger', '$waktu')";
        echo mysqli_query($conn, $sql) ? "berhasil" : "gagal";
    } else {
        echo "finger_tidak_terdaftar";
    }
} else {
    echo "error";
}
?>