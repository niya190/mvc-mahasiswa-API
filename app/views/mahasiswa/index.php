<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../../../public/css/style.css">
    <script defer src="../../../public/js/script.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            margin: 0;
        }

        .container {
            width: 80%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
            text-align: center;
        }

        h1 {
            color: #1d3557;
            margin-bottom: 20px;
        }

        button {
            background: #007bff;
            border: none;
            color: #fff;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #1d3557;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f6f8fc;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>📚 Data Mahasiswa</h1>
        <button onclick="window.location.href='create.php'">+ Tambah Mahasiswa</button>

        <table id="tabelMahasiswa">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</body>

</html>