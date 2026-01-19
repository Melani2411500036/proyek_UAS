<?php
require "includes/config.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama     = "Administrator";

$stmt = $mysqli->prepare(
    "INSERT INTO admin (username, password, nama_lengkap)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $username, $password, $nama);
$stmt->execute();

echo "Admin berhasil dibuat";
