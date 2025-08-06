fetch("http://localhost/sistem_presensi/Backend/get_jari.php")
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById("data-table-tbody");
        data.forEach((item, index) => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${item.nama}</td>
                <td>${item.id_karyawan}</td>
                <td>${item.id_finger}</td>
                <td>${item.tanggal || ''}</td>
                <td>${item.waktu || ''}</td>
                <td>
                 <img src="images/Trash 2.svg" alt="Hapus" style="width:20px; cursor:pointer;" onclick="confirmDeleteSidikJari(${item.id_finger})">
                </td>
            `;
            tbody.appendChild(row);
        });
    });

function showToast(message) {
  const toast = document.getElementById("toast");
  toast.querySelector("span").innerText = message;
  toast.classList.remove("hide");
  toast.classList.add("show");

  // Sembunyikan setelah 3 detik
  setTimeout(() => {
    toast.classList.remove("show");
    toast.classList.add("hide");
  }, 3000);
}

function confirmDeleteSidikJari(id) {
  const confirmBox = confirm("Apakah Anda yakin ingin menghapus data ini?");
  if (confirmBox) {
    fetch(`http://localhost/sistem_presensi/Backend/hapus_sidikjari.php?id=${id}`, {
      method: "GET"
    })
    .then(res => res.text())
    .then(response => {
      showToast("Data berhasil dihapus");
      setTimeout(() => {
        location.reload(); 
      }, 3200);
    });
  }
}

function cariSidikJari() {
  const q = document.getElementById("inputSidikJari").value;
  fetch(`http://localhost/sistem_presensi/Backend/cari/cari_sidikjari.php?q=${q}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("data-table-tbody");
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
          <td>
            <img src="images/Trash 2.svg" alt="Hapus" style="width:20px; cursor:pointer;" onclick="confirmDeleteSidikJari(${item.id_finger})">
          </td>
        `;
        tbody.appendChild(row);
      });
    });
}