<?php
// proteksi agar file tidak dapat diakses langsung
if (!defined('MY_APP')) {
    die('Akses langsung tidak diperbolehkan!');
}

// hitung total kegiatan
$total_kegiatan = $mysqli->query("SELECT COUNT(*) AS total FROM kegiatan")
                         ->fetch_assoc()['total'];

// kegiatan akan datang
$akan_datang = $mysqli->query(
    "SELECT COUNT(*) AS total FROM kegiatan 
     WHERE tanggal_kegiatan >= CURDATE()"
)->fetch_assoc()['total'];

// kegiatan selesai
$selesai = $mysqli->query(
    "SELECT COUNT(*) AS total FROM kegiatan 
     WHERE tanggal_kegiatan < CURDATE()"
)->fetch_assoc()['total'];
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <div class="row">

       
        <div class="col-xl-4 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="h2 fw-bold"><?= $total_kegiatan ?></div>
                        <div class="text-uppercase small">Total Kegiatan</div>
                    </div>
                    <i class="fas fa-calendar fa-2x"></i>
                </div>
                <div class="card-footer text-end">
                    <a class="small text-white" href="index.php?hal=daftar_kegiatan">
                        Lihat Detail <i class="fas fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- KEGIATAN AKAN DATANG -->
        <div class="col-xl-4 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="h2 fw-bold"><?= $akan_datang ?></div>
                        <div class="text-uppercase small">Akan Datang</div>
                    </div>
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <div class="card-footer text-end">
                    <a class="small text-white" href="index.php?hal=daftar_kegiatan">
                        Lihat Detail <i class="fas fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- KEGIATAN SELESAI -->
        <div class="col-xl-4 col-md-6">
            <div class="card bg-secondary text-white mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="h2 fw-bold"><?= $selesai ?></div>
                        <div class="text-uppercase small">Selesai</div>
                    </div>
                    <i class="fas fa-check fa-2x"></i>
                </div>
                <div class="card-footer text-end">
                    <a class="small text-white" href="index.php?hal=daftar_kegiatan">
                        Lihat Detail <i class="fas fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL KEGIATAN -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Kegiatan Terbaru
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = $mysqli->query(
                        "SELECT * FROM kegiatan 
                         ORDER BY tanggal_kegiatan DESC 
                         LIMIT 10"
                    );
                    while ($row = $data->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_kegiatan']) ?></td>
                            <td><?= $row['tanggal_kegiatan'] ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
