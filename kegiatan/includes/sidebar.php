<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                <!-- CORE -->
                <div class="sb-sidenav-menu-heading">ACTIVITY</div>
                <a class="nav-link <?= ($page == "dashboard") ? 'active' : ''; ?>" href="index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <!-- KEGIATAN -->
                <div class="sb-sidenav-menu-heading">Daftar Manajemen Data</div>
                <a class="nav-link <?= in_array($page, ['daftar_kegiatan','tambah_kegiatan']) ? 'active' : 'collapsed'; ?>"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#collapseKegiatan"
                   aria-expanded="false"
                   aria-controls="collapseKegiatan">
                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                    Data Kegiatan
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse <?= in_array($page, ['daftar_kegiatan','tambah_kegiatan']) ? 'show' : ''; ?>"
                     id="collapseKegiatan"
                     data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= ($page == "daftar_kegiatan") ? 'active' : ''; ?>"
                           href="index.php?hal=daftar_kegiatan">
                            Daftar Kegiatan
                        </a>
                        <a class="nav-link <?= ($page == "tambah_kegiatan") ? 'active' : ''; ?>"
                           href="index.php?hal=tambah_kegiatan">
                            Tambah Kegiatan
                        </a>
                    </nav>
                </div>

                <!-- USER -->
                <a class="nav-link <?= in_array($page, ['daftar_user','tambah_user']) ? 'active' : 'collapsed'; ?>"
                   href="#"
                   data-bs-toggle="collapse"
                   data-bs-target="#collapseUser"
                   aria-expanded="false"
                   aria-controls="collapseUser">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Kategori
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>

                <div class="collapse <?= in_array($page, ['daftar_kategori_kegiatan','tambah_kategori_kegiatan']) ? 'show' : ''; ?>"
                     id="collapseUser"
                     data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= ($page == "daftar_kategori_kegiatan") ? 'active' : ''; ?>"
                           href="index.php?hal=daftar_kategori_kegiatan">
                            Daftar Kategori Kegiatan
                        </a>
                        <a class="nav-link <?= ($page == "tambah_kategori_kegiatan") ? 'active' : ''; ?>"
                           href="index.php?hal=tambah_kategori_kegiatan">
                            Tambah Kategori
                        </a>
                    </nav>
                </div>

                <!-- LOGOUT -->
                <div class="sb-sidenav-menu-heading">Akun</div>
                <a class="nav-link" href="logout.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                    Logout
                </a>

            </div>
        </div>

        <!-- FOOTER SIDEBAR -->
        <div class="sb-sidenav-footer">
            <div class="small">Login sebagai:</div>
            <?= $_SESSION['user_nama'] ?? 'User'; ?>
        </div>
    </nav>
</div>
