<?php

if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$pesan = "";
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_kegiatan   = $_POST['nama_kegiatan'];
    $tanggal         = $_POST['tanggal_kegiatan'];
    $lokasi          = $_POST['lokasi'];
    $deskripsi       = $_POST['deskripsi'];


    $poster_name = null;

    if (!empty($_FILES['poster']['name'])) {
        $target_dir = "uploads/kegiatan/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES['poster']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
            $poster_name = $file_name;
        } else {
            $pesan_error = "Gagal mengunggah poster kegiatan!";
        }
    }

    // Simpan ke database
    if (empty($pesan_error)) {
        $sql = "INSERT INTO kegiatan 
                (nama_kegiatan, tanggal_kegiatan, lokasi, deskripsi, poster) 
                VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param(
                "sssss",
                $nama_kegiatan,
                $tanggal,
                $lokasi,
                $deskripsi,
                $poster_name
            );

            if ($stmt->execute()) {
                $pesan = "Kegiatan berhasil ditambahkan.";
            } else {
                $pesan_error = "Gagal menyimpan data kegiatan.";
            }

            $stmt->close();
        }
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kegiatan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Kegiatan</li>
    </ol>

    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-success"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <?php if (!empty($pesan_error)) : ?>
        <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poster Kegiatan</label>
                    <input type="file" name="poster" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php?hal=daftar_kegiatan" class="btn btn-danger">Kembali</a>

            </form>
        </div>
    </div>
</div>
