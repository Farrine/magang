window.onload = () => {
  fetch('http://localhost/sistem_presensi/Backend/data_dashboard.php')
    .then(res => res.json())
    .then(data => {
      document.getElementById("karyawanCount").textContent = data.karyawan;
      document.getElementById("fingerCount").textContent = data.sidik_jari;
      document.getElementById("presensiCount").textContent = data.presensi_hari_ini;
      document.getElementById("resetDate").textContent = data.reset_berikut;
    });
};
