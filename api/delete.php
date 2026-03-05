<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$db  = (new Database())->getConnection();
$mhs = new Mahasiswa($db);
$d   = json_decode(file_get_contents("php://input"));
$mhs->id = $d->id;

if ($mhs->delete()) {
    http_response_code(200);
    echo json_encode(["message" => "Mahasiswa berhasil dihapus."]);
} else {
    http_response_code(503);
    echo json_encode(["message" => "Gagal menghapus."]);
}
?>
