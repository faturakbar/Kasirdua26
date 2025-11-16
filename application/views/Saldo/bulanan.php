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
                <h1 class="h2 text-gradient-primary mb-1">Laporan Bulanan</h1>
                <p class="text-muted mb-0">Analisis performa keuangan per bulan</p>
            </div>
            <div class="header-actions">
                <a href="<?= base_url('saldo') ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card card-modern-filter shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="<?= base_url('saldo/bulanan') ?>" class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tahun" class="font-weight-bold text-gray-700">Tahun:</label>
                        <select class="form-control" id="tahun" name="tahun">
                            <option value="">Pilih Tahun</option>
                            <?php 
                            $current_year = date('Y');
                            for ($year = $current_year; $year >= 2020; $year--): 
                            ?>
                                <option value="<?= $year ?>" <?= (isset($_GET['tahun']) && $_GET['tahun'] == $year) ? 'selected' : '' ?>>
                                    <?= $year ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="bulan" class="font-weight-bold text-gray-700">Bulan:</label>
                        <select class="form-control" id="bulan" name="bulan">
                            <option value="">Pilih Bulan</option>
                            <?php
                            $months = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                            foreach ($months as $key => $month): 
                            ?>
                                <option value="<?= $key ?>" <?= (isset($_GET['bulan']) && $_GET['bulan'] == $key) ? 'selected' : '' ?>>
                                    <?= $month ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-group w-100">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                        <?php if (isset($_GET['tahun']) || isset($_GET['bulan'])): ?>
                        <a href="<?= base_url('saldo/bulanan') ?>" class="btn btn-secondary btn-block mt-2">
                            <i class="fas fa-times mr-2"></i>Reset
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Pembayaran Keseluruhan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stats-item border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($saldo_bulanan, 'total_pembayaran')), 0, ',', '.') ?>
                            </div>
                            <div class="text-xs text-muted mt-1">
                                Seluruh Periode
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran Keseluruhan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stats-item border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($saldo_bulanan, 'total_pengeluaran')), 0, ',', '.') ?>
                            </div>
                            <div class="text-xs text-muted mt-1">
                                Seluruh Periode
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saldo Bersih Keseluruhan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <?php 
            $total_saldo_all_time = array_sum(array_column($saldo_bulanan, 'saldo'));
            $card_color_all = $total_saldo_all_time >= 0 ? 'success' : 'danger';
            $text_color_all = $total_saldo_all_time >= 0 ? 'text-success' : 'text-danger';
            ?>
            <div class="card card-stats-item border-left-<?= $card_color_all ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $card_color_all ?> text-uppercase mb-1">
                                Saldo Bersih</div>
                            <div class="h5 mb-0 font-weight-bold <?= $text_color_all ?>">
                                Rp <?= number_format($total_saldo_all_time, 0, ',', '.') ?>
                            </div>
                            <div class="text-xs text-muted mt-1">
                                Seluruh Periode
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Bulan Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stats-item border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Bulan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($saldo_bulanan) ?> Bulan
                            </div>
                            <div class="text-xs text-muted mt-1">
                                Dengan Transaksi
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Data Table -->
    <div class="card card-modern-table shadow-lg">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table mr-2"></i>
                    Data Saldo Bulanan
                </h5>
                <div class="table-actions">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input type="text" class="form-control" placeholder="Cari..." id="searchInput">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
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
                                        <div class="date-month"><?= date('F', mktime(0, 0, 0, $sld['bulan'], 1, $sld['tahun'])) ?></div>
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
                                           class="btn btn-outline-primary" 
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
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="2" class="text-right font-weight-bold">Total:</td>
                            <td class="text-right font-weight-bold">Rp <?= number_format(array_sum(array_column($saldo_bulanan, 'total_pembayaran')), 0, ',', '.') ?></td>
                            <td class="text-right font-weight-bold">Rp <?= number_format(array_sum(array_column($saldo_bulanan, 'total_pengeluaran')), 0, ',', '.') ?></td>
                            <td class="text-right font-weight-bold <?= $total_saldo_all_time >= 0 ? 'text-success' : 'text-danger' ?>">
                                Rp <?= number_format($total_saldo_all_time, 0, ',', '.') ?>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="table-info">
                        Menampilkan <?= count($saldo_bulanan) ?> catatan bulanan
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
<!-- /.container-fluid -->

<style>
.card-modern-filter {
    border: none;
    border-radius: 15px;
}

.card-stats-item {
    border-radius: 10px;
    transition: transform 0.2s ease;
}

.card-stats-item:hover {
    transform: translateY(-2px);
}

.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }

.date-cell {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.date-month {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    text-transform: capitalize;
}

.date-year {
    font-size: 0.875rem;
    color: #6c757d;
}

/* Gunakan style yang sama dengan file sebelumnya */
</style>

<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#dataTableBulanan').DataTable({
        "order": [[1, "desc"]],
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

    // Search functionality
    $('#searchButton').on('click', function() {
        var value = $('#searchInput').val().toLowerCase();
        $('#dataTableBulanan tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#dataTableBulanan tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>