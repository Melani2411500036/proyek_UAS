<?php
session_start();
require "../includes/config.php";

header("Content-Type: application/json");

function response($status, $msg, $data = null) {
    echo json_encode([
        "status" => $status,
        "message" => $msg,
        "data" => $data
    ]);
    exit;
}

// hanya GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    response("error", "Gunakan metode GET");
}

// cek parameter id
if (!isset($_GET['id'])) {
    response("error", "ID kegiatan wajib diisi");
}

$id = intval($_GET['id']);

// query kegiatan + user
$stmt = $mysqli->prepare("
    SELECT 
        a.id_aktivitas,
        a.judul_kegiatan,
        a.deskripsi_kegiatan,
        a.created_At,
        u.id_user,
        u.nama_lengkap,
        u.email
    FROM aktivitas a
    JOIN user u ON a.user_id = u.id_user
    WHERE a.id_aktivitas = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kegiatan = $result->fetch_assoc();

if (!$kegiatan) {
    response("error", "Kegiatan tidak ditemukan");
}

// response data
$data = [
    "id_aktivitas"       => $kegiatan['id_aktivitas'],
    "judul_kegiatan"     => $kegiatan['judul_kegiatan'],
    "deskripsi_kegiatan" => $kegiatan['deskripsi_kegiatan'],
    "created_at"         => $kegiatan['created_At'],
    "user" => [
        "id_user"       => $kegiatan['id_user'],
        "nama_lengkap"  => $kegiatan['nama_lengkap'],
        "email"         => $kegiatan['email']
    ]
];

response("success", "Detail kegiatan ditemukan", $data);
