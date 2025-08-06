fetch("http://localhost/sistem_presensi/Backend/get_riwayat.php")
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById("riwayat-tbody");
        data.forEach((item, index) => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${item.nama}</td>
                <td>${item.id_karyawan}</td>
                <td>${item.id_finger}</td>
                <td>${item.tanggal}</td>
                <td>${item.waktu}</td>
            `;
            tbody.appendChild(row);
        });
    });

function cariRiwayat() {
  const q = document.getElementById("inputRiwayat").value;
  fetch(`http://localhost/sistem_presensi/Backend/cari/cari_riwayat.php?q=${q}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("riwayat-tbody");
      tbody.innerHTML = "";
      data.forEach((item, i) => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${i + 1}</td>
          <td>${item.nama}</td>
          <td>${item.id_karyawan}</td>
          <td>${item.id_finger}</td>
          <td>${item.tanggal || ''}</td>
          <td>${item.waktu || ''}</td>
        `;
        tbody.appendChild(row);
      });
    });
}