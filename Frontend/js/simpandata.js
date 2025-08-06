const params = new URLSearchParams(window.location.search);
const idKaryawan = params.get("id_karyawan");
console.log("ID dari URL:", idKaryawan); // debug

if (idKaryawan) {
  fetch(`http://localhost/sistem_presensi/Backend/get_karyawan.php?id_karyawan=${idKaryawan}`)
    .then(res => res.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
        return;
      }

      document.getElementById('nama').value = data.nama;
      document.getElementById('id_karyawan').value = data.id_karyawan;
      document.getElementById('jabatan').value = data.jabatan;
      document.querySelector(`input[name="status"][value="${data.status}"]`).checked = true;

    })
    .catch(err => {
      console.error("Gagal ambil data:", err);
    });
} else {
  alert("ID tidak ditemukan di URL.");
}

// Simpan saat form disubmit
document.getElementById('editForm').addEventListener('submit', function(e) {
  e.preventDefault(); // Hindari reload

  const nama = document.getElementById('nama').value;
  const id_karyawan = document.getElementById('id_karyawan').value;
  const jabatan = document.getElementById('jabatan').value;
  const status = document.querySelector('input[name="status"]:checked').value;

  fetch('http://localhost/sistem_presensi/Backend/simpan_edit.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `nama=${encodeURIComponent(nama)}&id_karyawan=${encodeURIComponent(id_karyawan)}&jabatan=${encodeURIComponent(jabatan)}&status=${encodeURIComponent(status)}`
  })
  .then(response => response.text())
  .then(result => {
    if (result === 'success') {
      const notif = document.getElementById('notifSuccess');
      notif.style.display = 'flex';
      setTimeout(() => {
        notif.style.display = 'none';
        window.location.href = 'karyawan.html'; // kembali ke daftar karyawan
      }, 2000);
    } else {
      alert('Gagal menyimpan data');
    }
  });
});
