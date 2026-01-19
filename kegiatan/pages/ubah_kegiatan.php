<?php
// Proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$pesan = "";
$pesan_error = "";

// Ambil ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID kegiatan tidak ditemukan");
}

$id = (int) $_GET['id'];

// Ambil data kegiatan
$stmt = $mysqli->prepare("SELECT * FROM kegiatan WHERE id_kegiatan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Data kegiatan tidak ditemukan");
}

$kegiatan = $result->fetch_assoc();
$stmt->close();

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal = $_POST['tanggal_kegiatan'];
    $lokasi = $_POST['lokasi'];

    $poster = $kegiatan['poster'];

    // upload poster baru
    if (!empty($_FILES['poster']['name'])) {
        $dir = "uploads/kegiatan/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $file_baru = time() . "_" . basename($_FILES['poster']['name']);
        $path = $dir . $file_baru;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $path)) {
            if (!empty($poster) && file_exists($dir . $poster)) {
                unlink($dir . $poster);
            }
            $poster = $file_baru;
        }
    }

    $sql = "UPDATE kegiatan 
            SET nama_kegiatan = ?, tanggal_kegiatan = ?, lokasi = ?, poster = ?
            WHERE id_kegiatan = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssssi", $nama_kegiatan, $tanggal, $lokasi, $poster, $id);

    if ($stmt->execute()) {
        $pesan = "Data kegiatan berhasil diperbarui";

        // refresh data
        $res = $mysqli->query("SELECT * FROM kegiatan WHERE id_kegiatan = $id");
        $kegiatan = $res->fetch_assoc();
    } else {
        $pesan_error = "Gagal memperbarui kegiatan";
    }

    $stmt->close();
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Kegiatan</h1>

    <?php if ($pesan): ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>

    <?php if ($pesan_error): ?>
        <div class="alert alert-danger"><?= $pesan_error ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan"
                           class="form-control"
                           value="<?= htmlspecialchars($kegiatan['nama_kegiatan']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal_kegiatan"
                           class="form-control"
                           value="<?= $kegiatan['tanggal_kegiatan'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi"
                           class="form-control"
                           value="<?= htmlspecialchars($kegiatan['lokasi']) ?>" required>
                </div>

                <div class="mb-3">
                    <?php if (!empty($kegiatan['poster'])): ?>
                        <img src="uploads/kegiatan/<?= $kegiatan['poster'] ?>" width="120">
                    <?php else: ?>
                        <p class="text-muted">Tidak ada poster</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Poster</label>
                    <input type="file" name="poster" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php?hal=daftar_kegiatan" class="btn btn-danger">Kembali</a>

            </form>

        </div>
    </div>
</div>
