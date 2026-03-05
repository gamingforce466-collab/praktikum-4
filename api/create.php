<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Mahasiswa.php';

$db  = (new Database())->getConnection();
$mhs = new Mahasiswa($db);
$d   = json_decode(file_get_contents("php://input"));

if (!empty($d->npm) && !empty($d->nama) && !empty($d->jurusan)) {
    $mhs->npm     = $d->npm;
    $mhs->nama    = $d->nama;
    $mhs->jurusan = $d->jurusan;

    if ($mhs->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Mahasiswa berhasil ditambahkan."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menambahkan."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap."]);
}
?>
