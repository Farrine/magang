fetch("http://localhost/sistem_presensi/Backend/get_data.php")
  .then(res => res.json())
  .then(data => {
    const tbody = document.getElementById("data-body");
    data.forEach((row, index) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${index + 1}</td>
        <td>${row.nama}</td>
        <td>${row.id_karyawan}</td>
        <td>${row.jabatan}</td>
        <td>${row.status}</td>
        <td>
          <img src="images/Trash 2.svg" alt="Hapus" style="width:20px; cursor:pointer;" onclick="confirmDeleteKaryawan(${row.id_karyawan})">
          <a href="editdata.html?id_karyawan=${row.id_karyawan}">
            <img src="images/Edit.svg" alt="Hapus" style="width:20px; margin-left:10px;">
          </a>
        </td>
      `;
      tbody.appendChild(tr);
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

function confirmDeleteKaryawan(id) {
  const confirmBox = confirm("Apakah Anda yakin ingin menghapus data ini?");
  if (confirmBox) {
    fetch(`http://localhost/sistem_presensi/Backend/hapus_karyawan.php?id=${id}`, {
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

function cariKaryawan() {
  const q = document.getElementById("inputKaryawan").value;
  fetch(`http://localhost/sistem_presensi/Backend/cari/cari_karyawan.php?q=${q}`)
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById("data-body");
      tbody.innerHTML = "";
      data.forEach((item, i) => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${i + 1}</td>
          <td>${item.nama}</td>
          <td>${item.id_karyawan}</td>
          <td>${item.jabatan}</td>
          <td>${item.status}</td>
          <td>
            <img src="images/Trash 2.svg" alt="Hapus" style="width:20px; cursor:pointer;" onclick="confirmDeleteKaryawan(${item.id_karyawan})">
            <a href="editdata.html?id_karyawan=${item.id_karyawan}">
              <img src="images/Edit.svg" alt="Hapus" style="width:20px; margin-left:10px;">
            </a>
          </td>
        `;
        tbody.appendChild(row);
      });
    });
}