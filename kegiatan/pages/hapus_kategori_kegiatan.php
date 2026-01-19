<?php
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

if (!isset($_GET['id'])) {
    echo "<script>window.location='index.php?hal=daftar_kategori_kegiatan';</script>";
    exit;
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM kategori_kegiatan WHERE id_kategori = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 🔥 redirect aman walau HTML sudah keluar
echo "<script>
        alert('Kategori berhasil dihapus');
        window.location='index.php?hal=daftar_kategori_kegiatan';
      </script>";
exit;
