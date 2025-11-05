<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once("../../config/database.php");
require_once("../models/Mahasiswa.php");

$database = new Database();
$db = $database->getConnection();
$mhs = new Mahasiswa($db);

$method = $_SERVER['REQUEST_METHOD'];

// Ambil input JSON
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        $stmt = $mhs->readAll();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows);
        break;

    case 'POST':
        if (!empty($data['nama']) && !empty($data['nim']) && !empty($data['jurusan'])) {
            $mhs->nama = $data['nama'];
            $mhs->nim = $data['nim'];
            $mhs->jurusan = $data['jurusan'];
            if ($mhs->create()) {
                echo json_encode(["status" => "success", "message" => "Data berhasil disimpan"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
        }
        break;

    case 'PUT':
        if (!empty($data['id']) && !empty($data['nama']) && !empty($data['nim']) && !empty($data['jurusan'])) {
            $mhs->id = $data['id'];
            $mhs->nama = $data['nama'];
            $mhs->nim = $data['nim'];
            $mhs->jurusan = $data['jurusan'];
            if ($mhs->update()) {
                echo json_encode(["status" => "success", "message" => "Data berhasil diupdate"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal update data"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
        }
        break;

    case 'DELETE':
        if (isset($_GET['id'])) {
            $mhs->id = $_GET['id'];
            if ($mhs->delete()) {
                echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal menghapus data"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Parameter ID tidak ditemukan"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Metode tidak diizinkan"]);
}
