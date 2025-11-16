<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Flash Alerts -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-ban mr-2"></i><strong>Error!</strong> <?= $this->session->flashdata('error'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <div>
            <a href="<?= base_url('saldo'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card shadow mb-4">
        <div class="card-body py-3">
            <form method="get" action="<?= base_url('saldo/harian') ?>" class="form-inline">
                <div class="form-group mr-3 mb-2">
                    <label for="tanggal" class="mr-2 font-weight-bold text-gray-700">Cari Tanggal Tertentu:</label>
                    <input type="date" class="form-control form-control-sm" id="tanggal" name="tanggal">
                </div>
                <button type="submit" class="btn btn-primary btn-sm mb-2">
                    <i class="fas fa-search mr-1"></i> Cari
                </button>
                <a href="<?= base_url('saldo/harian') ?>" class="btn btn-secondary btn-sm ml-2 mb-2">
                    <i class="fas fa-sync mr-1"></i> Reset
                </a>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Semua Pembayaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pembayaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($saldo_harian, 'total_pembayaran')), 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Semua Pengeluaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($saldo_harian, 'total_pengeluaran')), 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saldo Keseluruhan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <?php 
            $total_saldo = array_sum(array_column($saldo_harian, 'saldo'));
            $card_color = $total_saldo >= 0 ? 'success' : 'danger';
            $text_color = $total_saldo >= 0 ? 'text-success' : 'text-danger';
            ?>
            <div class="card border-left-<?= $card_color ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $card_color ?> text-uppercase mb-1">
                                Saldo Keseluruhan</div>
                            <div class="h5 mb-0 font-weight-bold <?= $text_color ?>">
                                Rp <?= number_format($total_saldo, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Hari -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Hari Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($saldo_harian) ?> Hari
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-day mr-2"></i>Data Saldo Harian
            </h6>
            <div>
                <span class="badge badge-primary">Total: <?= count($saldo_harian) ?> hari</span>
            </div>
        </div>
        <div class="card-body">
            <?php if(!empty($saldo_harian)): ?>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTableHarian" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Total Pengeluaran</th>
                            <th>Saldo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($saldo_harian as $sld) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= date('d F Y', strtotime($sld['tanggal'])); ?></td>
                                <td>Rp <?= number_format($sld['total_pembayaran'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format($sld['total_pengeluaran'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="font-weight-bold <?= $sld['saldo'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                        Rp <?= number_format($sld['saldo'], 0, ',', '.'); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('saldo/harian?tanggal=') . $sld['tanggal']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="<?= base_url('saldo/cetak_harian/') . $sld['tanggal']; ?>" class="btn btn-success btn-sm" target="_blank">
                                        <i class="fas fa-print"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <td colspan="2" class="text-right font-weight-bold">Total:</td>
                            <td class="font-weight-bold">Rp <?= number_format(array_sum(array_column($saldo_harian, 'total_pembayaran')), 0, ',', '.'); ?></td>
                            <td class="font-weight-bold">Rp <?= number_format(array_sum(array_column($saldo_harian, 'total_pengeluaran')), 0, ',', '.'); ?></td>
                            <td class="font-weight-bold <?= $total_saldo >= 0 ? 'text-success' : 'text-danger'; ?>">
                                Rp <?= number_format($total_saldo, 0, ',', '.'); ?>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">Tidak ada data saldo harian</h5>
                <p class="text-muted">Belum ada transaksi yang tercatat.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }

.table th {
    background-color: #f8f9fc;
    border-color: #e3e6f0;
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
        "pageLength": 25
    });
});
</script>