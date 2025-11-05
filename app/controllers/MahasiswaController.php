<?php
require_once __DIR__ . '/../models/Mahasiswa.php';

class MahasiswaController {
    private $model;

    public function __construct() {
        $this->model = new Mahasiswa();
    }

    public function index() {
        $stmt = $this->model->read();
        $mahasiswas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/mahasiswa/index.php';
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->nama = $_POST['nama'];
            $this->model->nim = $_POST['nim'];
            $this->model->jurusan = $_POST['jurusan'];

            if($this->model->create()) {
                header("Location: index.php");
                exit;
            } else {
                echo "Gagal menambahkan data.";
            }
        } else {
            require_once __DIR__ . '/../views/mahasiswa/create.php';
        }
    }

    public function edit() {
        if(!isset($_GET['id'])) {
            header("Location: index.php");
            exit;
        }
        $this->model->id = $_GET['id'];
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->nama = $_POST['nama'];
            $this->model->nim = $_POST['nim'];
            $this->model->jurusan = $_POST['jurusan'];

            if($this->model->update()) {
    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
    exit;
} else {
    echo "<script>alert('Gagal mengupdate data');</script>";
}

        } else {
            if($this->model->readOne()) {
                require_once __DIR__ . '/../views/mahasiswa/edit.php';
            } else {
                echo "Data tidak ditemukan.";
            }
        }
    }

    public function delete() {
        if(!isset($_GET['id'])) {
            header("Location: index.php");
            exit;
        }
        $this->model->id = $_GET['id'];
        if($this->model->delete()) {
            header("Location: index.php");
            exit;
        } else {
            echo "Gagal menghapus data.";
        }
    }
}
?>
