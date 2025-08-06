<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "db_presensi");

// Cek koneksi
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Query jumlah karyawan
$q1 = $koneksi->query("SELECT COUNT(*) AS total FROM karyawan WHERE status='aktif'");
$data_karyawan = $q1->fetch_assoc()['total'];

// Query jumlah sidik jari
$q2 = $koneksi->query("SELECT COUNT(*) AS total FROM sidik_jari");
$data_sidik_jari = $q2->fetch_assoc()['total'];

// Query jumlah presensi hari ini
$hari_ini = date('Y-m-d');
$q3 = $koneksi->query("SELECT COUNT(*) AS total FROM presensi WHERE DATE(waktu) = '$hari_ini'");
$data_presensi = $q3->fetch_assoc()['total'];

// Hitung reset berikutnya (misalnya setiap hari Minggu)
$hari_ini_datetime = new DateTime();
$reset_berikut = clone $hari_ini_datetime;
$reset_berikut->modify('next sunday');
$format_reset = $reset_berikut->format('l, d F Y');

// Buat array hasil
$hasil = [
  'karyawan' => $data_karyawan,
  'sidik_jari' => $data_sidik_jari,
  'presensi_hari_ini' => $data_presensi,
  'reset_berikut' => $format_reset
];

// Output JSON
header('Content-Type: application/json');
echo json_encode($hasil);
?>
