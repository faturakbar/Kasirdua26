<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard'); ?>">
            <div class="sidebar-brand-icon">
                <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo Toko" class="sidebar-logo">
            </div>
            <div class="sidebar-brand-text mx-3">Kasir Cetak<sup>26</sup></div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Heading -->
        <div class="sidebar-heading">
            Menu Utama
        </div>

        <!-- Dashboard - Hanya Superadmin -->
        <?php if ($this->session->userdata('role') == 'superadmin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('dashboard'); ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Master Data - Admin & Superadmin -->
        <?php if ($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'superadmin'): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaster" 
               aria-expanded="true" aria-controls="collapseMaster">
                <i class="fa-solid fa-database"></i>
                <span>Master Data</span>
            </a>
            <div id="collapseMaster" class="collapse" aria-labelledby="headingMaster" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <!-- Kategori - Hanya Superadmin -->
                    <?php if ($this->session->userdata('role') == 'superadmin'): ?>
                    <a class="collapse-item" href="<?= base_url('kategori'); ?>">
                        <i class="fas fa-tags mr-2"></i>Kategori
                    </a>
                    <?php endif; ?>
                    
                    <!-- Data Master - Admin & Superadmin -->
                    <a class="collapse-item" href="<?= base_url('data_master'); ?>">
                        <i class="fas fa-boxes mr-2"></i>Data Master
                    </a>
                </div>
            </div>
        </li>
        <?php endif; ?>

        <!-- Kasir - Hanya Admin -->
        <?php if ($this->session->userdata('role') == 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('kasir'); ?>">
                <i class="fas fa-fw fa-cash-register"></i>
                <span>Kasir</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Hutang - Hanya Superadmin -->
        <?php if ($this->session->userdata('role') == 'superadmin'): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseHutang" 
               aria-expanded="true" aria-controls="collapseHutang">
                <i class="fas fa-fw fa-credit-card"></i>
                <span>Hutang</span>
            </a>
            <div id="collapseHutang" class="collapse" aria-labelledby="headingHutang" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="<?= base_url('hutang_pribadi'); ?>">
                        <i class="fas fa-user mr-2"></i>Hutang Pribadi
                    </a>
                    <a class="collapse-item" href="<?= base_url('hutang_toko'); ?>">
                        <i class="fas fa-store mr-2"></i>Piutang Toko
                    </a>
                </div>
            </div>
        </li>
        <?php endif; ?>

        <!-- Laporan - Hanya Superadmin -->
        <?php if ($this->session->userdata('role') == 'superadmin'): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan" 
               aria-expanded="true" aria-controls="collapseLaporan">
                <i class="fas fa-fw fa-chart-bar"></i>
                <span>Laporan</span>
            </a>
            <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <!-- Pembayaran - Superadmin -->
                    <a class="collapse-item" href="<?= base_url('pembayaran'); ?>">
                        <i class="fas fa-money-bill-wave mr-2"></i>Pembayaran
                    </a>
                    
                    <!-- Pengeluaran & Saldo - Superadmin -->
                    <a class="collapse-item" href="<?= base_url('pengeluaran'); ?>">
                        <i class="fas fa-share-square mr-2"></i>Pengeluaran
                    </a>
                    <a class="collapse-item" href="<?= base_url('saldo'); ?>">
                        <i class="fas fa-wallet mr-2"></i>Saldo
                    </a>
                </div>
            </div>
        </li>
        <?php endif; ?>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- End of Sidebar -->