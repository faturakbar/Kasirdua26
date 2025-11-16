<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Flash Alerts Modern -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-modern alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    <h6 class="alert-heading mb-1">Peringatan!</h6>
                    <p class="mb-0"><?= $this->session->flashdata('error'); ?></p>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Page Header -->
    <div class="page-header-modern mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 text-white mb-1">Dashboard Keuangan</h1>
                <p class="text-white mb-0 opacity-75">Pantau dan analisis performa keuangan bisnis Anda</p>
            </div>
            <div class="header-actions">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown">
                        <i class="fas fa-download mr-2"></i>Ekspor
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="<?= base_url('saldo/export/pdf') ?>" target="_blank">
                            <i class="fas fa-file-pdf mr-2 text-danger"></i>Laporan PDF
                        </a>
                        <a class="dropdown-item" href="<?= base_url('saldo/export/excel') ?>">
                            <i class="fas fa-file-excel mr-2 text-success"></i>Data Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-stats shadow-lg">
                <div class="card-body">
                    <div class="row">
                        <!-- Total Revenue -->
                        <div class="col-md-3 stats-item">
                            <div class="stats-content">
                                <div class="stats-icon bg-primary">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="stats-info">
                                    <h3 class="stats-value" id="totalRevenue">
                                        Rp <?= number_format($analytics_data['total_pendapatan_bulan_ini'], 0, ',', '.') ?>
                                    </h3>
                                    <p class="stats-label">Total Pendapatan</p>
                                    <span class="stats-change text-success">
                                        <i class="fas fa-arrow-up"></i> 
                                        <span id="revenueChange">
                                            <?= $analytics_data['growth_pendapatan'] >= 0 ? '+' : '' ?><?= number_format($analytics_data['growth_pendapatan'], 1) ?>%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Expenses -->
                        <div class="col-md-3 stats-item">
                            <div class="stats-content">
                                <div class="stats-icon bg-danger">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="stats-info">
                                    <h3 class="stats-value" id="totalExpenses">
                                        Rp <?= number_format($analytics_data['total_pengeluaran_bulan_ini'], 0, ',', '.') ?>
                                    </h3>
                                    <p class="stats-label">Total Pengeluaran</p>
                                    <span class="stats-change text-info">
                                        <i class="fas fa-chart-bar"></i> 
                                        <span id="expenseTrend">
                                            <?= $analytics_data['growth_pengeluaran'] >= 0 ? '+' : '' ?><?= number_format($analytics_data['growth_pengeluaran'], 1) ?>%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Net Balance -->
                        <div class="col-md-3 stats-item">
                            <?php 
                            $total_saldo = $analytics_data['saldo_bulan_ini'];
                            $profit_loss_class = $total_saldo >= 0 ? 'success' : 'danger';
                            $profit_loss_icon = $total_saldo >= 0 ? 'arrow-up' : 'arrow-down';
                            $profit_loss_text = $total_saldo >= 0 ? 'Laba' : 'Rugi';
                            ?>
                            <div class="stats-content">
                                <div class="stats-icon bg-<?= $profit_loss_class ?>">
                                    <i class="fas fa-balance-scale"></i>
                                </div>
                                <div class="stats-info">
                                    <h3 class="stats-value text-<?= $profit_loss_class ?>" id="netBalance">
                                        Rp <?= number_format($total_saldo, 0, ',', '.') ?>
                                    </h3>
                                    <p class="stats-label">Saldo Bersih</p>
                                    <span class="stats-change text-<?= $profit_loss_class ?>">
                                        <i class="fas fa-<?= $profit_loss_icon ?>"></i>
                                        <span id="balanceStatus"><?= $profit_loss_text ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Active Days -->
                        <div class="col-md-3 stats-item">
                            <div class="stats-content">
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="stats-info">
                                    <h3 class="stats-value" id="activeDays">
                                        <?= $analytics_data['hari_aktif_bulan_ini'] ?>
                                    </h3>
                                    <p class="stats-label">Hari Aktif</p>
                                    <span class="stats-change text-primary">
                                        <i class="fas fa-calendar"></i> 
                                        <span id="periodInfo">Bulan Ini</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-quick-actions shadow-sm">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action" onclick="loadDataByPeriod('today')">
                                <div class="quick-action-icon bg-primary">
                                    <i class="fas fa-sun"></i>
                                </div>
                                <span>Hari Ini</span>
                            </button>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action" onclick="loadDataByPeriod('week')">
                                <div class="quick-action-icon bg-success">
                                    <i class="fas fa-calendar-week"></i>
                                </div>
                                <span>Minggu Ini</span>
                            </button>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action active" onclick="loadDataByPeriod('month')">
                                <div class="quick-action-icon bg-info">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <span>Bulan Ini</span>
                            </button>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action" onclick="loadDataByPeriod('quarter')">
                                <div class="quick-action-icon bg-warning">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <span>Kuartal</span>
                            </button>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action" onclick="loadDataByPeriod('year')">
                                <div class="quick-action-icon bg-danger">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <span>Tahun Ini</span>
                            </button>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <button class="btn btn-quick-action" onclick="showAnalytics()">
                                <div class="quick-action-icon bg-dark">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <span>Analisis</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Tabs Navigation -->
    <div class="card card-modern-tabs shadow-sm mb-4">
        <div class="card-body p-0">
            <ul class="nav nav-tabs-modern" id="saldoTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="harian-tab" data-toggle="tab" href="#harian" role="tab">
                        <div class="tab-content-wrapper">
                            <div class="tab-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="tab-text">
                                <div class="tab-title">Laporan Harian</div>
                                <div class="tab-subtitle">Transaksi Harian</div>
                            </div>
                            <div class="tab-badge">
                                <span class="badge badge-primary"><?= count($saldo_harian) ?></span>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="bulanan-tab" data-toggle="tab" href="#bulanan" role="tab">
                        <div class="tab-content-wrapper">
                            <div class="tab-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="tab-text">
                                <div class="tab-title">Laporan Bulanan</div>
                                <div class="tab-subtitle">Analisis Bulanan</div>
                            </div>
                            <div class="tab-badge">
                                <span class="badge badge-info"><?= count($saldo_bulanan) ?></span>
                            </div>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content" id="saldoTabsContent">
        <!-- Tab Harian -->
        <div class="tab-pane fade show active" id="harian" role="tabpanel">
            
            <!-- Action Bar -->
            <div class="action-bar mb-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0 text-dark">
                            <i class="fas fa-chart-line text-primary mr-2"></i>
                            Ringkasan Keuangan Harian
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <div class="btn-group" role="group" id="periodFilter">
                            <button type="button" class="btn btn-outline-primary active" onclick="filterTableByPeriod('month')">Bulan</button>
                            <button type="button" class="btn btn-outline-primary" onclick="filterTableByPeriod('quarter')">Kuartal</button>
                            <button type="button" class="btn btn-outline-primary" onclick="filterTableByPeriod('year')">Tahun</button>
                        </div>
                        <a href="<?= base_url('saldo/harian') ?>" class="btn btn-primary ml-3">
                            <i class="fas fa-expand-arrows-alt mr-2"></i>Tampilan Lengkap
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Data Table -->
            <div class="card card-modern-table shadow-lg">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-table mr-2"></i>
                            Catatan Transaksi Harian - <?= date('F Y') ?>
                        </h5>
                        <div class="table-actions">
                            <div class="input-group input-group-sm" style="width: 200px;">
                                <input type="text" class="form-control" placeholder="Cari..." id="searchDaily">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="searchTable('daily')">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-modern" id="dataTableHarian">
                            <thead class="thead-modern">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Tanggal</th>
                                    <th class="text-right">Pendapatan</th>
                                    <th class="text-right">Pengeluaran</th>
                                    <th class="text-right">Saldo</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($saldo_harian)): ?>
                                <?php $i = 1; ?>
                                <?php foreach ($saldo_harian as $sld) : ?>
                                    <tr class="table-row-hover">
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td>
                                            <div class="date-cell">
                                                <div class="date-day"><?= date('d', strtotime($sld['tanggal'])) ?></div>
                                                <div class="date-info">
                                                    <div class="date-month"><?= date('M', strtotime($sld['tanggal'])) ?></div>
                                                    <div class="date-year"><?= date('Y', strtotime($sld['tanggal'])) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount income">Rp <?= number_format($sld['total_pembayaran'], 0, ',', '.') ?></span>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount expense">Rp <?= number_format($sld['total_pengeluaran'], 0, ',', '.') ?></span>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount balance <?= $sld['saldo'] >= 0 ? 'positive' : 'negative' ?>">
                                                Rp <?= number_format($sld['saldo'], 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="status-badge status-<?= $sld['saldo'] >= 0 ? 'success' : 'danger' ?>">
                                                <i class="fas fa-<?= $sld['saldo'] >= 0 ? 'check' : 'exclamation' ?>-circle mr-1"></i>
                                                <?= $sld['saldo'] >= 0 ? 'Laba' : 'Rugi' ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?= base_url('saldo/harian?tanggal=') . $sld['tanggal']; ?>" 
                                                   class="btn btn-outline-primary" 
                                                   data-toggle="tooltip" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('saldo/cetak_harian/') . $sld['tanggal']; ?>" 
                                                   class="btn btn-outline-success" 
                                                   target="_blank"
                                                   data-toggle="tooltip" 
                                                   title="Cetak Laporan">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-info"
                                                        data-toggle="tooltip" 
                                                        title="Statistik Cepat"
                                                        onclick="showQuickStats('<?= $sld['tanggal'] ?>')">
                                                    <i class="fas fa-chart-pie"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Tidak Ada Data</h5>
                                            <p class="text-muted">Tidak ada transaksi harian yang tercatat untuk periode ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="table-info">
                                Menampilkan <?= count($saldo_harian) ?> catatan harian
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <nav aria-label="Navigasi tabel">
                                <ul class="pagination pagination-sm justify-content-end mb-0">
                                    <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Bulanan -->
        <div class="tab-pane fade" id="bulanan" role="tabpanel">
            <!-- Action Bar -->
            <div class="action-bar mb-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0 text-dark">
                            <i class="fas fa-chart-bar text-info mr-2"></i>
                            Ringkasan Keuangan Bulanan
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="<?= base_url('saldo/bulanan') ?>" class="btn btn-info">
                            <i class="fas fa-expand-arrows-alt mr-2"></i>Tampilan Lengkap
                        </a>
                    </div>
                </div>
            </div>

            <div class="card card-modern-table shadow-lg">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-table mr-2"></i>
                            Catatan Transaksi Bulanan
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-modern" id="dataTableBulanan">
                            <thead class="thead-modern">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Periode</th>
                                    <th class="text-right">Pendapatan</th>
                                    <th class="text-right">Pengeluaran</th>
                                    <th class="text-right">Saldo</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($saldo_bulanan)): ?>
                                <?php $i = 1; ?>
                                <?php foreach ($saldo_bulanan as $sld) : ?>
                                    <tr class="table-row-hover">
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td>
                                            <div class="date-cell">
                                                <div class="date-month"><?= date('M', mktime(0, 0, 0, $sld['bulan'], 1, $sld['tahun'])) ?></div>
                                                <div class="date-year"><?= $sld['tahun'] ?></div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount income">Rp <?= number_format($sld['total_pembayaran'], 0, ',', '.') ?></span>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount expense">Rp <?= number_format($sld['total_pengeluaran'], 0, ',', '.') ?></span>
                                        </td>
                                        <td class="text-right">
                                            <span class="amount balance <?= $sld['saldo'] >= 0 ? 'positive' : 'negative' ?>">
                                                Rp <?= number_format($sld['saldo'], 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="status-badge status-<?= $sld['saldo'] >= 0 ? 'success' : 'danger' ?>">
                                                <i class="fas fa-<?= $sld['saldo'] >= 0 ? 'check' : 'exclamation' ?>-circle mr-1"></i>
                                                <?= $sld['saldo'] >= 0 ? 'Laba' : 'Rugi' ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?= base_url('saldo/bulanan?tahun=') . $sld['tahun'] . '&bulan=' . $sld['bulan']; ?>" 
                                                   class="btn btn-outline-info" 
                                                   data-toggle="tooltip" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('saldo/cetak_bulanan/') . $sld['tahun'] . '/' . $sld['bulan']; ?>" 
                                                   class="btn btn-outline-success" 
                                                   target="_blank"
                                                   data-toggle="tooltip" 
                                                   title="Cetak Laporan">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Tidak Ada Data</h5>
                                            <p class="text-muted">Tidak ada transaksi bulanan yang tercatat.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<!-- Modal Analisis -->
<div class="modal fade" id="analyticsModal" tabindex="-1" role="dialog" aria-labelledby="analyticsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="analyticsModalLabel">
                    <i class="fas fa-chart-line mr-2"></i>Analisis Keuangan Mendalam
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Analytics Tabs -->
                <ul class="nav nav-pills nav-fill mb-4" id="analyticsTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="overview-tab" data-toggle="pill" href="#overview" role="tab">
                            <i class="fas fa-chart-bar mr-2"></i>Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="trends-tab" data-toggle="pill" href="#trends" role="tab">
                            <i class="fas fa-chart-line mr-2"></i>Trend Analysis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="comparison-tab" data-toggle="pill" href="#comparison" role="tab">
                            <i class="fas fa-balance-scale mr-2"></i>Perbandingan
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="analyticsTabsContent">
                    <!-- Overview Tab -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Performa 7 Hari Terakhir</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="performanceChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Distribusi Pendapatan</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="revenueChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">KPI Utama</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="kpi-item">
                                            <div class="kpi-label">Profit Margin</div>
                                            <div class="kpi-value text-success"><?= number_format($analytics_data['profit_margin'], 1) ?>%</div>
                                            <div class="kpi-progress">
                                                <div class="progress">
                                                    <div class="progress-bar bg-success" style="width: <?= min($analytics_data['profit_margin'], 100) ?>%"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="kpi-item">
                                            <div class="kpi-label">Expense Ratio</div>
                                            <div class="kpi-value text-danger"><?= number_format($analytics_data['expense_ratio'], 1) ?>%</div>
                                            <div class="kpi-progress">
                                                <div class="progress">
                                                    <div class="progress-bar bg-danger" style="width: <?= min($analytics_data['expense_ratio'], 100) ?>%"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="kpi-item">
                                            <div class="kpi-label">Rata-rata Harian</div>
                                            <div class="kpi-value text-info">Rp <?= number_format($analytics_data['rata_rata_harian'], 0, ',', '.') ?></div>
                                            <div class="kpi-progress">
                                                <div class="progress">
                                                    <div class="progress-bar bg-info" style="width: <?= min(($analytics_data['rata_rata_harian'] / 10000000 * 100), 100) ?>%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Insights & Recommendations</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="insight-item <?= $analytics_data['saldo_bulan_ini'] >= 0 ? 'positive' : 'negative' ?>">
                                            <div class="insight-icon">
                                                <i class="fas fa-<?= $analytics_data['saldo_bulan_ini'] >= 0 ? 'check' : 'exclamation' ?>-circle"></i>
                                            </div>
                                            <div class="insight-content">
                                                <h6>Status Keuangan: <?= $analytics_data['saldo_bulan_ini'] >= 0 ? 'Sehat' : 'Perlu Perhatian' ?></h6>
                                                <p><?= $analytics_data['saldo_bulan_ini'] >= 0 ? 
                                                    'Performa keuangan Anda positif dengan profit margin ' . number_format($analytics_data['profit_margin'], 1) . '%.' : 
                                                    'Deteksi defisit. Evaluasi pengeluaran dan optimasi pendapatan.' 
                                                ?></p>
                                            </div>
                                        </div>
                                        <div class="insight-item info">
                                            <div class="insight-icon">
                                                <i class="fas fa-lightbulb"></i>
                                            </div>
                                            <div class="insight-content">
                                                <h6>Optimization Tip</h6>
                                                <p>Fokus pada hari dengan pendapatan tertinggi untuk meningkatkan performa keseluruhan.</p>
                                            </div>
                                        </div>
                                        <div class="insight-item <?= $analytics_data['growth_pendapatan'] > 0 ? 'positive' : 'warning' ?>">
                                            <div class="insight-icon">
                                                <i class="fas fa-chart-line"></i>
                                            </div>
                                            <div class="insight-content">
                                                <h6>Growth Analysis</h6>
                                                <p>Pertumbuhan pendapatan <?= $analytics_data['growth_pendapatan'] >= 0 ? 'positif' : 'negatif' ?> sebesar <?= number_format(abs($analytics_data['growth_pendapatan']), 1) ?>% dari bulan sebelumnya.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trends Tab -->
                    <div class="tab-pane fade" id="trends" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Trend 6 Bulan Terakhir</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="trendChart" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comparison Tab -->
                    <div class="tab-pane fade" id="comparison" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Perbandingan Bulanan</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="monthlyComparisonChart" height="250"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Performance Metrics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="metric-comparison">
                                            <div class="metric-item">
                                                <div class="metric-name">Bulan Ini</div>
                                                <div class="metric-bars">
                                                    <div class="metric-bar revenue" style="width: <?= $analytics_data['progress_pendapatan'] ?>%">
                                                        <span>Revenue</span>
                                                        <strong><?= number_format($analytics_data['progress_pendapatan'], 0) ?>%</strong>
                                                    </div>
                                                    <div class="metric-bar expense" style="width: <?= $analytics_data['progress_pengeluaran'] ?>%">
                                                        <span>Expense</span>
                                                        <strong><?= number_format($analytics_data['progress_pengeluaran'], 0) ?>%</strong>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="metric-item">
                                                <div class="metric-name">Bulan Lalu</div>
                                                <div class="metric-bars">
                                                    <div class="metric-bar revenue" style="width: <?= $analytics_data['progress_pendapatan_bulan_lalu'] ?>%">
                                                        <span>Revenue</span>
                                                        <strong><?= number_format($analytics_data['progress_pendapatan_bulan_lalu'], 0) ?>%</strong>
                                                    </div>
                                                    <div class="metric-bar expense" style="width: <?= $analytics_data['progress_pengeluaran_bulan_lalu'] ?>%">
                                                        <span>Expense</span>
                                                        <strong><?= number_format($analytics_data['progress_pengeluaran_bulan_lalu'], 0) ?>%</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="window.open('<?= base_url('saldo/export/pdf') ?>', '_blank')">
                    <i class="fas fa-download mr-2"></i>Export Analysis
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Modal -->
<div class="modal fade" id="quickStatsModal" tabindex="-1" role="dialog" aria-labelledby="quickStatsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="quickStatsModalLabel">
                    <i class="fas fa-chart-pie mr-2"></i>Quick Stats - <span id="statsDate"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="quickStatsContent">
                    <!-- Content will be loaded dynamically via AJAX -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern CSS Styles -->
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --warning-gradient: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
}

/* Modern Header dengan text putih */
.page-header-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    border-radius: 15px;
    color: white;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.page-header-modern h1,
.page-header-modern p {
    color: white !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.page-header-modern .opacity-75 {
    opacity: 0.9 !important;
}

/* Quick Actions */
.card-quick-actions {
    border: none;
    border-radius: 15px;
}

.btn-quick-action {
    background: none;
    border: none;
    padding: 1rem 0.5rem;
    width: 100%;
    transition: all 0.3s ease;
    border-radius: 10px;
}

.btn-quick-action:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
}

.btn-quick-action.active {
    background-color: #e3f2fd;
    border: 2px solid #2196f3;
}

.quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    color: white;
    font-size: 1.25rem;
}

.btn-quick-action span {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #495057;
}

/* Stats Cards dengan animasi */
.card-stats {
    background: white;
    border-radius: 20px;
    border: none;
    transition: transform 0.3s ease;
}

.card-stats:hover {
    transform: translateY(-5px);
}

.stats-item {
    border-right: 1px solid #eee;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.stats-item:hover {
    background-color: #f8f9fa;
}

.stats-item:last-child {
    border-right: none;
}

.stats-content {
    display: flex;
    align-items: center;
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.bg-primary { background: var(--primary-gradient); }
.bg-success { background: var(--success-gradient); }
.bg-danger { background: var(--danger-gradient); }
.bg-warning { background: var(--warning-gradient); }
.bg-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.bg-dark { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); }

.stats-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    font-family: 'Courier New', monospace;
}

.stats-label {
    color: #6c757d;
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.stats-change {
    font-size: 0.875rem;
    font-weight: 600;
}

/* Modern Tabs */
.card-modern-tabs {
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.nav-tabs-modern {
    display: flex;
    background: white;
    padding: 0;
    border: none;
}

.nav-tabs-modern .nav-item {
    flex: 1;
}

.nav-tabs-modern .nav-link {
    border: none;
    padding: 1.5rem;
    text-align: center;
    color: #6c757d;
    background: #f8f9fa;
    border-radius: 0;
    transition: all 0.3s ease;
    position: relative;
}

.nav-tabs-modern .nav-link.active {
    background: white;
    color: #495057;
    border-bottom: 3px solid #667eea;
}

.nav-tabs-modern .nav-link:hover {
    background: white;
    color: #495057;
}

.tab-content-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
}

.tab-icon {
    font-size: 1.5rem;
    margin-right: 0.75rem;
    color: #667eea;
}

.tab-title {
    font-weight: 600;
    font-size: 1rem;
}

.tab-subtitle {
    font-size: 0.875rem;
    opacity: 0.7;
}

.tab-badge {
    margin-left: 0.5rem;
}

/* Modern Table */
.table-modern {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.thead-modern th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table-modern td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f8f9fa;
    background: white;
}

.table-row-hover:hover {
    background-color: #f8f9fa !important;
    transform: translateY(-1px);
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Amount Styles */
.amount {
    font-weight: 700;
    font-family: 'Courier New', monospace;
}

.amount.income {
    color: #28a745;
}

.amount.expense {
    color: #dc3545;
}

.amount.positive {
    color: #28a745;
}

.amount.negative {
    color: #dc3545;
}

/* Status Badges */
.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
    min-width: 70px;
}

.status-success {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.2);
}

.status-danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
}

/* Date Cell */
.date-cell {
    display: flex;
    align-items: center;
}

.date-day {
    font-size: 1.5rem;
    font-weight: 700;
    color: #495057;
    margin-right: 0.5rem;
    min-width: 30px;
}

.date-month {
    font-size: 0.875rem;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
}

.date-year {
    font-size: 0.75rem;
    color: #6c757d;
}

/* Action Bar */
.action-bar {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
}

/* Empty State */
.empty-state {
    padding: 3rem 1rem;
    text-align: center;
}

.empty-state i {
    opacity: 0.5;
}

/* Table Footer */
.card-footer {
    background: #f8f9fa;
    border-top: 1px solid #e3e6f0;
    padding: 1rem 1.5rem;
}

.table-info {
    color: #6c757d;
    font-size: 0.875rem;
}

/* Analytics Modal Styles */
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

/* KPI Items */
.kpi-item {
    margin-bottom: 1.5rem;
}

.kpi-item:last-child {
    margin-bottom: 0;
}

.kpi-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.kpi-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.kpi-progress .progress {
    height: 6px;
    border-radius: 3px;
}

/* Insight Items */
.insight-item {
    display: flex;
    align-items: flex-start;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    border-left: 4px solid;
}

.insight-item.positive {
    background: rgba(40, 167, 69, 0.1);
    border-left-color: #28a745;
}

.insight-item.negative {
    background: rgba(220, 53, 69, 0.1);
    border-left-color: #dc3545;
}

.insight-item.info {
    background: rgba(23, 162, 184, 0.1);
    border-left-color: #17a2b8;
}

.insight-item.warning {
    background: rgba(255, 193, 7, 0.1);
    border-left-color: #ffc107;
}

.insight-icon {
    margin-right: 1rem;
    font-size: 1.25rem;
}

.insight-item.positive .insight-icon { color: #28a745; }
.insight-item.negative .insight-icon { color: #dc3545; }
.insight-item.info .insight-icon { color: #17a2b8; }
.insight-item.warning .insight-icon { color: #ffc107; }

.insight-content h6 {
    margin-bottom: 0.25rem;
    font-weight: 600;
}

.insight-content p {
    margin-bottom: 0;
    font-size: 0.875rem;
    color: #6c757d;
}

/* Metric Comparison */
.metric-comparison .metric-item {
    margin-bottom: 1.5rem;
}

.metric-item:last-child {
    margin-bottom: 0;
}

.metric-name {
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #495057;
}

.metric-bars {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.metric-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem;
    border-radius: 4px;
    color: white;
    font-size: 0.75rem;
    font-weight: 600;
}

.metric-bar.revenue {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.metric-bar.expense {
    background: linear-gradient(135deg, #dc3545, #fd7e14);
}

/* Quick Stats Modal */
.quick-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.quick-stat-item {
    text-align: center;
    padding: 1rem;
    border-radius: 8px;
    background: #f8f9fa;
}

.quick-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    font-family: 'Courier New', monospace;
}

.quick-stat-label {
    font-size: 0.875rem;
    color: #6c757d;
}

.transaction-list {
    max-height: 300px;
    overflow-y: auto;
}

.transaction-item {
    padding: 0.75rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.transaction-item:last-child {
    border-bottom: none;
}

.transaction-info {
    flex: 1;
}

.transaction-amount {
    font-weight: 600;
    font-family: 'Courier New', monospace;
}

.transaction-amount.income {
    color: #28a745;
}

.transaction-amount.expense {
    color: #dc3545;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-content {
        flex-direction: column;
        text-align: center;
    }
    
    .stats-icon {
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .tab-content-wrapper {
        flex-direction: column;
        text-align: center;
    }
    
    .tab-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
    }
    
    .action-bar .btn-group {
        margin-bottom: 1rem;
    }
    
    .table-actions {
        margin-top: 1rem;
    }
    
    .quick-action-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card-modern-table {
    animation: fadeIn 0.5s ease-out;
}

/* Loading animation untuk stats */
.stats-value {
    position: relative;
}

.stats-value.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
</style>

<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#dataTableHarian').DataTable({
        "order": [[1, "desc"]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        "pageLength": 10,
        "responsive": true,
        "autoWidth": false
    });

   $('#dataTableBulanan').DataTable({
    "order": [], // Nonaktifkan sorting DataTable
    "ordering": false, // Nonaktifkan fitur sorting
    "language": {
        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
    },
    "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    "pageLength": 10,
    "responsive": true,
    "autoWidth": false
});

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Quick Actions functionality
    $('.btn-quick-action').on('click', function() {
        $('.btn-quick-action').removeClass('active');
        $(this).addClass('active');
    });

    // Initialize dengan data default
    initializeWithCurrentData();
});

// Initialize dengan data yang sudah ada di HTML
function initializeWithCurrentData() {
    console.log('Initializing with current data...');
}

// Format number dengan separator
function formatNumber(num) {
    if (isNaN(num) || num === null || num === undefined) {
        return '0';
    }
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Parse value dari teks dengan aman
function parseValueFromText(text) {
    if (!text || text === 'Rp' || text === 'Rp NaN') return 0;
    
    // Hapus semua karakter non-digit kecuali minus
    const cleaned = text.replace(/[^\d-]/g, '');
    const parsed = parseInt(cleaned);
    return isNaN(parsed) ? 0 : Math.abs(parsed);
}

// Load data by period via AJAX
function loadDataByPeriod(period) {
    console.log('Loading data for period:', period);
    showLoadingStats();
    
    $.ajax({
        url: '<?= base_url('saldo/get_data_by_period/') ?>' + period,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            console.log('AJAX Response:', response);
            if (response.success && response.data) {
                updateStatsWithAnimation(response.data);
                updateQuickActions(period);
            } else {
                console.error('Invalid response format:', response);
                showError('Data tidak valid dari server');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            showError('Error loading data: ' + error);
        }
    });
}

function showLoadingStats() {
    $('.stats-value').addClass('loading');
}

function showError(message) {
    alert(message);
    $('.stats-value').removeClass('loading');
}

function updateStatsWithAnimation(data) {
    console.log('Updating stats with animation:', data);
    
    // Validasi dan parse data
    const totalPendapatan = parseFloat(data.total_pendapatan) || parseFloat(data.total_pembayaran) || 0;
    const totalPengeluaran = parseFloat(data.total_pengeluaran) || 0;
    const saldo = parseFloat(data.saldo) || (totalPendapatan - totalPengeluaran);
    const hariAktif = parseInt(data.hari_aktif) || 0;
    
    console.log('Parsed data for animation:', {
        pendapatan: totalPendapatan,
        pengeluaran: totalPengeluaran,
        saldo: saldo,
        hariAktif: hariAktif
    });

    // Get current values untuk animasi
    const currentRevenue = parseValueFromText($('#totalRevenue').text());
    const currentExpenses = parseValueFromText($('#totalExpenses').text());
    const currentBalance = parseValueFromText($('#netBalance').text());
    const currentDays = parseInt($('#activeDays').text()) || 0;

    console.log('Current values:', {
        revenue: currentRevenue,
        expenses: currentExpenses,
        balance: currentBalance,
        days: currentDays
    });

    // Animate semua values
    animateCounter('#totalRevenue', currentRevenue, totalPendapatan, 'Rp ');
    animateCounter('#totalExpenses', currentExpenses, totalPengeluaran, 'Rp ');
    animateCounter('#netBalance', currentBalance, saldo, 'Rp ');
    animateCounter('#activeDays', currentDays, hariAktif, '');
    
    // Update growth indicators jika ada
    if (data.growth_pendapatan !== undefined) {
        const growthPendapatan = parseFloat(data.growth_pendapatan) || 0;
        $('#revenueChange').html('<i class="fas fa-arrow-' + (growthPendapatan >= 0 ? 'up' : 'down') + '"></i> ' + 
            (growthPendapatan >= 0 ? '+' : '') + growthPendapatan.toFixed(1) + '%');
    }
    
    if (data.growth_pengeluaran !== undefined) {
        const growthPengeluaran = parseFloat(data.growth_pengeluaran) || 0;
        $('#expenseTrend').html('<i class="fas fa-arrow-' + (growthPengeluaran >= 0 ? 'up' : 'down') + '"></i> ' + 
            (growthPengeluaran >= 0 ? '+' : '') + growthPengeluaran.toFixed(1) + '%');
    }
    
    // Update status dengan animasi
    animateBalanceStatus(saldo);
    
    // Remove loading animation setelah animasi selesai
    setTimeout(() => {
        $('.stats-value').removeClass('loading');
    }, 1500);
}

// Animasi counter yang smooth
function animateCounter(selector, startValue, endValue, prefix = '') {
    const element = $(selector);
    const duration = 1200; // 1.2 detik
    const startTime = Date.now();
    
    // Untuk hari aktif, pastikan integer
    if (selector === '#activeDays') {
        startValue = Math.round(startValue);
        endValue = Math.round(endValue);
    } else {
        // Untuk uang, bulatkan ke integer
        startValue = Math.round(startValue);
        endValue = Math.round(endValue);
    }
    
    console.log(`Animating ${selector}: ${startValue} → ${endValue}`);
    
    // Jika nilai sama, langsung update tanpa animasi
    if (startValue === endValue) {
        if (selector === '#activeDays') {
            element.text(endValue);
        } else {
            element.text(prefix + formatNumber(endValue));
        }
        return;
    }
    
    function update() {
        const currentTime = Date.now();
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function untuk animasi yang smooth
        // easeOutQuart - sangat smooth
        const easeOut = 1 - Math.pow(1 - progress, 4);
        
        let currentValue;
        if (selector === '#activeDays') {
            // Untuk hari aktif, gunakan integer
            currentValue = Math.round(startValue + (endValue - startValue) * easeOut);
            element.text(currentValue);
        } else {
            // Untuk nilai uang, gunakan integer
            currentValue = Math.round(startValue + (endValue - startValue) * easeOut);
            element.text(prefix + formatNumber(currentValue));
        }
        
        if (progress < 1) {
            requestAnimationFrame(update);
        } else {
            // Pastikan nilai akhir tepat
            if (selector === '#activeDays') {
                element.text(endValue);
            } else {
                element.text(prefix + formatNumber(endValue));
            }
            console.log(`Animation completed for ${selector}: ${endValue}`);
        }
    }
    
    update();
}

// Animasi untuk status saldo
function animateBalanceStatus(saldo) {
    const balanceStatus = saldo >= 0 ? 'Laba' : 'Rugi';
    const statusClass = saldo >= 0 ? 'success' : 'danger';
    const statusIcon = saldo >= 0 ? 'arrow-up' : 'arrow-down';
    
    // Animasi fade out -> change -> fade in
    $('#balanceStatus')
        .fadeOut(300, function() {
            $(this)
                .text(balanceStatus)
                .removeClass('text-success text-danger')
                .addClass('text-' + statusClass)
                .fadeIn(300);
        });
    
    // Animasi icon
    $('#balanceStatus').prev()
        .fadeOut(200, function() {
            $(this)
                .removeClass('fa-arrow-up fa-arrow-down')
                .addClass('fa-' + statusIcon)
                .fadeIn(200);
        });
        
    // Animasi warna balance
    $('#netBalance')
        .animate({ opacity: 0.5 }, 200, function() {
            $(this)
                .removeClass('text-success text-danger')
                .addClass('text-' + statusClass)
                .animate({ opacity: 1 }, 200);
        });
}

function updateQuickActions(period) {
    const periodText = {
        'today': 'Hari Ini',
        'week': 'Minggu Ini', 
        'month': 'Bulan Ini',
        'quarter': 'Kuartal',
        'year': 'Tahun Ini'
    };
    
    $('#periodInfo').text(periodText[period] || 'Bulan Ini');
}

function searchTable(type) {
    const inputId = type === 'daily' ? '#searchDaily' : '#searchMonthly';
    const tableId = type === 'daily' ? '#dataTableHarian' : '#dataTableBulanan';
    
    const value = $(inputId).val().toLowerCase();
    $(tableId + ' tbody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
}

function showQuickStats(date) {
    $('#statsDate').text(formatDate(date));
    
    // Load quick stats via AJAX
    $.ajax({
        url: '<?= base_url('saldo/get_quick_stats/') ?>' + date,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#quickStatsContent').html(response.html);
                $('#quickStatsModal').modal('show');
            } else {
                alert('Tidak ada data untuk tanggal tersebut');
            }
        },
        error: function(xhr, status, error) {
            console.error('Quick stats error:', error);
            $('#quickStatsContent').html(
                '<div class="alert alert-danger">Error loading quick stats: ' + error + '</div>'
            );
            $('#quickStatsModal').modal('show');
        }
    });
}

function formatDate(dateString) {
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return 'Tanggal tidak valid';
        }
        return date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    } catch (error) {
        return 'Tanggal tidak valid';
    }
}

function showAnalytics() {
    $('#analyticsModal').modal('show');
    // Delay sedikit untuk memastikan modal fully loaded
    setTimeout(initializeAnalyticsCharts, 500);
}

function filterTableByPeriod(period) {
    console.log('Filtering table for period:', period);
    // Implementasi filter bisa ditambahkan kemudian
}

function initializeAnalyticsCharts() {
    try {
        console.log('Initializing analytics charts...');
        
        // Performance Chart - 7 hari terakhir
        const performanceCtx = document.getElementById('performanceChart');
        if (performanceCtx) {
            new Chart(performanceCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode($analytics_data['chart_labels'] ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']) ?>,
                    datasets: [
                        {
                            label: 'Pendapatan',
                            data: <?= json_encode($analytics_data['chart_pendapatan'] ?? [0, 0, 0, 0, 0, 0, 0]) ?>,
                            backgroundColor: '#28a745',
                            borderColor: '#28a745',
                            borderWidth: 1
                        },
                        {
                            label: 'Pengeluaran',
                            data: <?= json_encode($analytics_data['chart_pengeluaran'] ?? [0, 0, 0, 0, 0, 0, 0]) ?>,
                            backgroundColor: '#dc3545',
                            borderColor: '#dc3545',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + formatNumber(value);
                                }
                            }
                        }
                    }
                }
            });
        }

        // Revenue Distribution Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            new Chart(revenueCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Transaksi Utama', 'Layanan Tambahan', 'Penjualan Produk', 'Lainnya'],
                    datasets: [{
                        data: [45, 25, 20, 10],
                        backgroundColor: ['#28a745', '#20c997', '#007bff', '#6c757d']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Trend Chart - 6 bulan terakhir
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            new Chart(trendCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: <?= json_encode($analytics_data['trend_labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) ?>,
                    datasets: [
                        {
                            label: 'Pendapatan',
                            data: <?= json_encode($analytics_data['trend_pendapatan'] ?? [0, 0, 0, 0, 0, 0]) ?>,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Pengeluaran',
                            data: <?= json_encode($analytics_data['trend_pengeluaran'] ?? [0, 0, 0, 0, 0, 0]) ?>,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Monthly Comparison Chart
        const monthlyCtx = document.getElementById('monthlyComparisonChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Pendapatan', 'Pengeluaran', 'Profit'],
                    datasets: [
                        {
                            label: 'Bulan Ini',
                            data: [
                                <?= $analytics_data['total_pendapatan_bulan_ini'] ?? 0 ?>,
                                <?= $analytics_data['total_pengeluaran_bulan_ini'] ?? 0 ?>,
                                <?= $analytics_data['saldo_bulan_ini'] ?? 0 ?>
                            ],
                            backgroundColor: ['#28a745', '#dc3545', '#007bff']
                        },
                        {
                            label: 'Bulan Lalu',
                            data: [
                                <?= $analytics_data['total_pendapatan_bulan_lalu'] ?? 0 ?>,
                                <?= $analytics_data['total_pengeluaran_bulan_lalu'] ?? 0 ?>,
                                <?= $analytics_data['saldo_bulan_lalu'] ?? 0 ?>
                            ],
                            backgroundColor: ['#20c997', '#fd7e14', '#17a2b8']
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + formatNumber(value);
                                }
                            }
                        }
                    }
                }
            });
        }
        
        console.log('All charts initialized successfully');
    } catch (error) {
        console.error('Error initializing charts:', error);
    }
}

// Initialize analytics when modal is shown
$('#analyticsModal').on('shown.bs.modal', function() {
    initializeAnalyticsCharts();
});

// Demo function untuk testing animasi
function demoAnimation() {
    console.log('Demo animation started...');
    
    const demoData = {
        total_pendapatan: 15000000,
        total_pengeluaran: 6500000,
        saldo: 8500000,
        hari_aktif: 25,
        growth_pendapatan: 15.5,
        growth_pengeluaran: -8.2
    };
    
    updateStatsWithAnimation(demoData);
    updateQuickActions('month');
}
</script>