<?php
// proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

// query kegiatan
$sql = "SELECT * FROM kegiatan ORDER BY id_kegiatan DESC";
$result = $mysqli->query($sql);

if (!$result) {
    die("QUERY Error: " . $mysqli->error);
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kegiatan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Daftar Kegiatan</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">

            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Poster</th>
                        <th>Nama Kegiatan</th>
                        <th width="15%">Tanggal</th>
                        <th width="20%">Lokasi</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>

                                <td class="text-center">
                                    <?php if (!empty($row['poster'])): ?>
                                        <img src="uploads/kegiatan/<?= htmlspecialchars($row['poster']) ?>"
                                             width="70" height="90"
                                             style="object-fit:cover;border-radius:6px;">
                                    <?php else: ?>
                                        <div style="
                                            width:70px;
                                            height:90px;
                                            background:#e0e0e0;
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            border-radius:6px;
                                            font-size:12px;
                                            color:#777;">
                                            No Poster
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td><?= htmlspecialchars($row['nama_kegiatan']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['tanggal_kegiatan']) ?></td>
                                <td><?= htmlspecialchars($row['lokasi']) ?></td>

                                <td class="text-center">
                                    <a href="index.php?hal=ubah_kegiatan&id=<?= $row['id_kegiatan'] ?>"
                                       class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="pages/hapus_kegiatan.php?id=<?= $row['id_kegiatan'] ?>"
                                       class="btn btn-danger btn-sm mb-1"
                                       onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Data kegiatan belum tersedia
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
