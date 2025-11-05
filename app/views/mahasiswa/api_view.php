<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa (API)</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f8ff;
            margin: 0;
            overflow-x: hidden;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 25px;
        }

        /* Kontainer utama (dua slide) */
        .slider {
            display: flex;
            transition: transform 0.7s ease-in-out;
            width: 200%;
        }

        section {
            width: 50%;
            min-height: 90vh;
            padding: 40px;
            box-sizing: border-box;
        }

        /* Slide 1: Form */
        .form-section {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            width: 400px;
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            padding: 10px 18px;
            margin-top: 8px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-blue {
            background: #007bff;
            color: white;
        }

        .btn-blue:hover {
            background: #0056b3;
        }

        .btn-grey {
            background: #6c757d;
            color: white;
        }

        /* Slide 2: Tabel */
        .table-section {
            text-align: center;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        th {
            background: #007bff;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eaf3ff;
        }

        .btn-edit {
            background: #ffc107;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            margin-right: 5px;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
        }

        /* Tombol navigasi antar slide */
        .nav-buttons {
            text-align: center;
            margin-top: 15px;
        }

        /* Toast Notification */
        #toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #333;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease;
            z-index: 1000;
        }

        #toast.show {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <h1>📘 CRUD Mahasiswa dengan API</h1>

    <div class="slider" id="slider">
        <!-- Slide 1 -->
        <section class="form-section">
            <div class="form-container">
                <h3 id="form-title">Tambah Mahasiswa</h3>
                <input type="hidden" id="id">
                <input type="text" id="nama" placeholder="Nama">
                <input type="text" id="nim" placeholder="NIM">
                <input type="text" id="jurusan" placeholder="Jurusan">
                <button class="btn-blue" onclick="simpanMahasiswa()">Tambah</button>
                <div class="nav-buttons">
                    <button class="btn-grey" onclick="nextSlide()">➡️ Lihat Data</button>
                </div>
            </div>
        </section>

        <!-- Slide 2 -->
        <section class="table-section">
            <h2>Daftar Mahasiswa</h2>
            <div class="nav-buttons">
                <button class="btn-grey" onclick="prevSlide()">⬅️ Kembali</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="data-mahasiswa">
                    <tr>
                        <td colspan="5">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>

    <!-- Toast -->
    <div id="toast"></div>

    <script>
        const apiURL = 'http://localhost/mvc-mahasiswa/app/Api/mahasiswa.php';
        const slider = document.getElementById('slider');

        // Navigasi slide
        function nextSlide() {
            slider.style.transform = 'translateX(-50%)';
            loadData();
        }

        function prevSlide() {
            slider.style.transform = 'translateX(0)';
        }

        // Toast
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.innerText = message;
            toast.style.background = type === 'error' ? '#d9534f' : '#28a745';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        async function loadData() {
            try {
                const res = await fetch(apiURL);
                const data = await res.json();

                let html = '';
                data.forEach(m => {
                    html += `
            <tr>
              <td>${m.id}</td>
              <td>${m.nama}</td>
              <td>${m.nim}</td>
              <td>${m.jurusan}</td>
              <td>
                <button class="btn-edit" onclick="editMahasiswa(${m.id}, '${m.nama}', '${m.nim}', '${m.jurusan}')">Edit</button>
                <button class="btn-delete" onclick="hapusMahasiswa(${m.id})">Hapus</button>
              </td>
            </tr>`;
                });

                document.getElementById('data-mahasiswa').innerHTML = html;
            } catch {
                showToast('Gagal memuat data!', 'error');
            }
        }

        async function simpanMahasiswa() {
            const id = document.getElementById('id').value;
            const nama = document.getElementById('nama').value.trim();
            const nim = document.getElementById('nim').value.trim();
            const jurusan = document.getElementById('jurusan').value.trim();

            if (!nama || !nim || !jurusan) {
                showToast('Harap isi semua field!', 'error');
                return;
            }

            const data = {
                nama,
                nim,
                jurusan
            };

            try {
                await fetch(apiURL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                showToast('Data berhasil ditambahkan!');
                document.getElementById('nama').value = '';
                document.getElementById('nim').value = '';
                document.getElementById('jurusan').value = '';
            } catch {
                showToast('Gagal menyimpan data!', 'error');
            }
        }

        async function hapusMahasiswa(id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;

            try {
                await fetch(`${apiURL}?id=${id}`, {
                    method: 'DELETE'
                });
                showToast('Data berhasil dihapus!');
                loadData();
            } catch {
                showToast('Gagal menghapus data!', 'error');
            }
        }

        function editMahasiswa(id, nama, nim, jurusan) {
            showToast('Fitur edit di halaman form, belum aktif di slide ini!');
        }
    </script>
</body>

</html>