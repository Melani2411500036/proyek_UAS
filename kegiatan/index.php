<?php
session_start();

/* proteksi akses */
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

/* penanda aplikasi */
define('MY_APP', true);

/* koneksi database */
require __DIR__ . '/includes/config.php';

/* halaman aktif */
$page = $_GET['hal'] ?? 'dashboard';

/* judul halaman */
$title = ucwords(str_replace('_', ' ', $page));
?>
<!DOCTYPE html>
<html lang="en">

<?php include __DIR__ . "/includes/header.php"; ?>

<body class="sb-nav-fixed">

<?php include __DIR__ . "/includes/nav.php"; ?>

<div id="layoutSidenav">
    
    <?php include __DIR__ . "/includes/sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main class="p-4">
            <?php
            $file = __DIR__ . "/pages/" . $page . ".php";
            if (file_exists($file)) {
                include $file;
            } else {
                echo "<h3 class='text-center text-muted mt-5'>Halaman tidak ditemukan</h3>";
            }
            ?>
        </main>

        <?php include __DIR__ . "/includes/footer.php"; ?>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/scripts.js"></script>

<!-- Chart -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

<!-- Datatables -->
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="assets/js/datatables-simple-demo.js"></script>

</body>
</html>
