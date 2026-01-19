<?php
// Proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

$sql = "SELECT * FROM kategori_kegiatan ORDER BY id_kategori DESC";
$result = $mysqli->query($sql);

if (!$result) {
    die("QUERY Error: " . $mysqli->error);
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kategori</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Daftar Kategori Kegiatan</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            <div class="container mt-4">

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Kategori</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($row = $result->fetch_assoc()) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td>
                                    <a href="index.php?hal=ubah_kategori_kegiatan&id=<?= $row['id_kategori'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Ubah
                                    </a>

                                    <a href="index.php?hal=hapus_kategori_kegiatan&id=<?= $row['id_kategori'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
