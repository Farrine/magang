const checkbox = document.getElementById("useDate");
const startDate = document.getElementById("startDate");
const endDate = document.getElementById("endDate");
const inputNama = document.querySelector(".input-text");

checkbox.addEventListener("change", () => {
    endDate.disabled = !checkbox.checked;
    if (!checkbox.checked) {
        endDate.value = "";
    }
});

function cari() {
    const nama = inputNama.value.trim();
    const useDate = checkbox.checked;
    const start = startDate.value;
    const end = endDate.value;

    // Validasi jika checkbox dicentang, start & end harus ada
    if (useDate && (!start || !end)) {
        alert("Mohon isi tanggal awal dan akhir!");
        return;
    }

    const params = new URLSearchParams();
    if (nama !== "") params.append("nama", nama);
    if (start) {
    params.append("startDate", start);
    }
    if (useDate && end) {
    params.append("endDate", end);
    }

    fetch(`http://localhost/sistem_presensi/Backend/get_rekap.php?${params.toString()}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById("data-rekap");
            tbody.innerHTML = "";

            if (data.length === 0) {
                const row = document.createElement("tr");
                row.innerHTML = `<td colspan="6">Data tidak ditemukan.</td>`;
                tbody.appendChild(row);
                return;
            }

            data.forEach((item, index) => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${item.nama}</td>
                    <td>${item.id_karyawan}</td>
                    <td>${item.tanggal}</td>
                    <td>${item.jam_masuk}</td>
                    <td>${item.jam_pulang}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => {
            console.error("Gagal mengambil data:", error);
        });
}

function downloadRekap(e) {
    e.preventDefault();

    const start = document.getElementById("startDate").value;
    const end = document.getElementById("endDate").value;
    const nama = document.getElementById("nama").value.trim(); 
    const useDate = document.getElementById("useDate").checked;

    let url = "http://localhost/sistem_presensi/Backend/download/download_rekap.php";
    const params = new URLSearchParams();

    if (useDate && start && end) {
        params.append("startDate", start);
        params.append("endDate", end);
    }

    if (nama !== "") {
        params.append("nama", nama);
    }

    if (params.toString()) {
        url += `?${params.toString()}`;
    }

    console.log("URL download:", url);
    window.open(url, "_blank");
}