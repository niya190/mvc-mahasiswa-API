<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../../../public/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            margin: 0;
        }

        .container {
            width: 50%;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
        }

        h1 {
            text-align: center;
            color: #1d3557;
        }

        input {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            color: #fff;
        }

        .btn-primary {
            background: #007bff;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-grey {
            background: #6c757d;
        }

        .btn-grey:hover {
            background: #5a6268;
        }

        #notif {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            display: none;
            text-align: center;
        }

        .notif-ok {
            background: #d1f7d1;
            color: #106b21;
        }

        .notif-err {
            background: #ffd9d9;
            color: #a11212;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Tambah Mahasiswa</h1>

        <div id="notif"></div>

        <input type="text" id="nama" placeholder="Nama Mahasiswa">
        <input type="text" id="nim" placeholder="NIM">
        <input type="text" id="jurusan" placeholder="Jurusan">

        <button id="simpanBtn" class="btn-primary">Simpan</button>
        <button id="batalBtn" class="btn-grey" onclick="window.location.href='index.php'">Batal</button>
    </div>

    <script>
        const apiUrl = "../../api/mahasiswa.php";
        const notif = document.getElementById("notif");
        const namaEl = document.getElementById("nama");
        const nimEl = document.getElementById("nim");
        const jurEl = document.getElementById("jurusan");
        const simpanBtn = document.getElementById("simpanBtn");

        function showNotif(text, ok = true) {
            notif.textContent = text;
            notif.className = ok ? "notif-ok" : "notif-err";
            notif.style.display = "block";
            setTimeout(() => notif.style.display = "none", 2500);
        }

        simpanBtn.addEventListener("click", async () => {
            const nama = namaEl.value.trim();
            const nim = nimEl.value.trim();
            const jurusan = jurEl.value.trim();

            if (!nama || !nim || !jurusan) {
                showNotif("Semua field wajib diisi!", false);
                return;
            }

            simpanBtn.disabled = true;
            simpanBtn.textContent = "Menyimpan...";

            try {
                const res = await fetch(apiUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        nama,
                        nim,
                        jurusan
                    })
                });
                const result = await res.json();
                if (result.status === "success") {
                    showNotif("Data berhasil disimpan!", true);
                    setTimeout(() => window.location.href = "index.php", 1200);
                } else {
                    showNotif(result.message || "Gagal menyimpan data", false);
                }
            } catch (err) {
                showNotif("Terjadi kesalahan koneksi!", false);
                console.error(err);
            } finally {
                simpanBtn.disabled = false;
                simpanBtn.textContent = "Simpan";
            }
        });
    </script>
</body>

</html>