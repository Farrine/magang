<?php
include 'koneksi.php';

// Atur zona waktu ke WIB
date_default_timezone_set('Asia/Jakarta');

// Cek apakah data dikirim dari ESP32 atau frontend
if (isset($_POST['id_karyawan']) && isset($_POST['id_finger'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $id_finger   = $_POST['id_finger'];

    // Cek apakah ID sidik jari sudah ada di database
    $cek = mysqli_query($conn, "SELECT * FROM sidik_jari WHERE id_finger = '$id_finger'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "sudah_terdaftar";
    } else {
        // Ambil waktu saat ini dalam format Y-m-d H:i:s
        $waktu = date("Y-m-d H:i:s");

        // Simpan ke database
        $query = "INSERT INTO sidik_jari (id_finger, id_karyawan, waktu) 
                  VALUES ('$id_finger', '$id_karyawan', '$waktu')";

        // Kirim response
        echo mysqli_query($conn, $query) ? "berhasil" : "gagal";
    }
} else {
    echo "error"; // Parameter tidak lengkap
}
?>