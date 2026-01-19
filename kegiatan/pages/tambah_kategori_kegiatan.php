<?php
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$pesan = "";
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_kategori = trim($_POST['nama_kategori']);

    $sql = "INSERT INTO kategori_kegiatan (nama_kategori) VALUES (?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("s", $nama_kategori);

        if ($stmt->execute()) {
            $pesan = "Kategori kegiatan berhasil disimpan";
        } else {
            $pesan_error = "Gagal menyimpan kategori";
        }

        $stmt->close();
    } else {
        $pesan_error = "Query tidak valid";
    }
}
?>


<div class="container-fluid px-4">
    <h1 class="mt-4">Kategori Kegiatan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Kategori Kegiatan</li>
    </ol>

    <?php if (!empty($pesan)) : ?>
        <div class="alert alert-success">
            <?= $pesan ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($pesan_error)) : ?>
        <div class="alert alert-danger">
            <?= $pesan_error ?>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori Kegiatan</label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           required>
                </div>

                <!-- ⚠️ typo diperbaiki: submit -->
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?hal=daftar_kategori_kegiatan" class="btn btn-danger">
                    Kembali
                </a>

            </form>
        </div>
    </div>
</div>
