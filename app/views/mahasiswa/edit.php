<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../public/css/style.css">

    </head>
<body class="container mt-5">
    <h1 class="text-center mb-4">Edit Mahasiswa</h1>

    <form method="POST" class="card p-4 shadow-lg">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" 
                   value="<?php echo htmlspecialchars($this->model->nama); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" name="nim" class="form-control" 
                   value="<?php echo htmlspecialchars($this->model->nim); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <input type="text" name="jurusan" class="form-control" 
                   value="<?php echo htmlspecialchars($this->model->jurusan); ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>