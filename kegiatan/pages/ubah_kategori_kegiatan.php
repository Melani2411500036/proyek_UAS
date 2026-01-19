<?php
// Proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$pesan = "";
$pesan_error = "";

// ================= AMBIL ID =================
if (!isset($_GET['id'])) {
    echo "<script>window.location='index.php?hal=daftar_kategori_kegiatan';</script>";
    exit;
}

$id_kategori = (int) $_GET['id'];

// ================= AMBIL DATA LAMA =================
$stmt = $mysqli->prepare(
    "SELECT nama_kategori FROM kategori_kegiatan WHERE id_kategori = ?"
);
$stmt->bind_param("i", $id_kategori);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "<script>alert('Data tidak ditemukan'); window.location='index.php?hal=daftar_kategori_kegiatan';</script>";
    exit;
}

$kategori = $result->fetch_assoc();
$stmt->close();

// ================= PROSES UPDATE =================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_kategori = trim($_POST['nama_kategori']);

    $update = $mysqli->prepare(
        "UPDATE kategori_kegiatan SET nama_kategori = ? WHERE id_kategori = ?"
    );
    $update->bind_param("si", $nama_kategori, $id_kategori);

    if ($update->execute()) {
        $pesan = "Data kategori berhasil diubah";
        $kategori['nama_kategori'] = $nama_kategori; // refresh value
    } else {
        $pesan_error = "Terjadi kesalahan saat menyimpan data";
    }

    $update->close();
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kategori</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Kategori</li>
    </ol>

    <?php if ($pesan) : ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>

    <?php if ($pesan_error) : ?>
        <div class="alert alert-danger"><?= $pesan_error ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           value="<?= htmlspecialchars($kategori['nama_kategori']) ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php?hal=daftar_kategori_kegiatan" class="btn btn-danger">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>
