document.addEventListener("DOMContentLoaded", () => {
  const apiUrl = "../../api/mahasiswa.php";
  const tbody = document.querySelector("#tabelMahasiswa tbody");

  // Baca data
  async function loadData() {
    try {
      const res = await fetch(apiUrl);
      const data = await res.json();

      tbody.innerHTML = "";
      data.forEach((m) => {
        tbody.insertAdjacentHTML(
          "beforeend",
          `
          <tr>
            <td>${m.id}</td>
            <td>${m.nama}</td>
            <td>${m.nim}</td>
            <td>${m.jurusan}</td>
            <td>
              <button class="btn-edit" onclick="editData(${m.id}, '${m.nama}', '${m.nim}', '${m.jurusan}')">Edit</button>
              <button class="btn-hapus" onclick="hapusData(${m.id})">Hapus</button>
            </td>
          </tr>`
        );
      });
    } catch (err) {
      console.error("Gagal memuat data:", err);
      alert("Gagal memuat data!");
    }
  }

  // Fungsi hapus
  window.hapusData = async (id) => {
    if (!confirm("Yakin ingin menghapus data ini?")) return;
    try {
      await fetch(`${apiUrl}?id=${id}`, { method: "DELETE" });
      loadData();
    } catch (err) {
      alert("Gagal menghapus data!");
    }
  };

  // Fungsi edit
  window.editData = async (id, nama, nim, jurusan) => {
    const newNama = prompt("Nama:", nama);
    const newNim = prompt("NIM:", nim);
    const newJurusan = prompt("Jurusan:", jurusan);
    if (!newNama || !newNim || !newJurusan) return;

    try {
      await fetch(apiUrl, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id, nama: newNama, nim: newNim, jurusan: newJurusan })
      });
      loadData();
    } catch (err) {
      alert("Gagal mengubah data!");
    }
  };

  loadData();
});
