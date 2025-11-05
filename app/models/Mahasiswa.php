<?php
class Mahasiswa
{
    private $conn;
    private $table = "mahasiswa";

    public $id;
    public $nama;
    public $nim;
    public $jurusan;

    // Konstruktor
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // 🔹 Ambil semua data mahasiswa
    public function readAll()
    {
        $query = "SELECT id, nama, nim, jurusan FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // 🔹 Ambil satu data mahasiswa berdasarkan ID
    public function readOne()
    {
        $query = "SELECT id, nama, nim, jurusan FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 🔹 Tambah mahasiswa baru
    public function create()
    {
        $query = "INSERT INTO " . $this->table . " (nama, nim, jurusan) VALUES (:nama, :nim, :jurusan)";
        $stmt = $this->conn->prepare($query);

        // Bersihkan input
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->nim = htmlspecialchars(strip_tags($this->nim));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));

        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":nim", $this->nim);
        $stmt->bindParam(":jurusan", $this->jurusan);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId(); // dapatkan ID terakhir
            return true;
        }
        return false;
    }

    // 🔹 Update data mahasiswa
    public function update()
    {
        $query = "UPDATE " . $this->table . " 
                  SET nama = :nama, nim = :nim, jurusan = :jurusan
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->nim = htmlspecialchars(strip_tags($this->nim));
        $this->jurusan = htmlspecialchars(strip_tags($this->jurusan));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":nim", $this->nim);
        $stmt->bindParam(":jurusan", $this->jurusan);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // 🔹 Hapus data mahasiswa
    public function delete()
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}
