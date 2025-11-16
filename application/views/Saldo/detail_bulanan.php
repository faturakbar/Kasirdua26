<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Flash Alerts -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h6><i class="fas fa-ban"></i><b> Stop!</b></h6>
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
    <!-- End Alerts -->

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
        <div>
            <a href="<?= base_url('saldo/cetak_bulanan/') . $tahun . '/' . $bulan ?>" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm" target="_blank">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
            </a>
            <a href="<?= base_url('saldo/bulanan') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Pembayaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pembayaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($detail_bulanan['total_pembayaran'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($detail_bulanan['total_pengeluaran'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-share-square fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saldo Bulanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <?php 
            $saldo = $detail_bulanan['saldo'];
            $card_color = $saldo >= 0 ? 'success' : 'danger';
            $icon_color = $saldo >= 0 ? 'success' : 'danger';
            ?>
            <div class="card border-left-<?= $card_color ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-<?= $icon_color ?> text-uppercase mb-1">
                                Saldo Bulanan</div>
                            <div class="h5 mb-0 font-weight-bold text-<?= $icon_color ?>">
                                Rp <?= number_format($saldo, 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Periode -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Periode</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?>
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

    <div class="row">
        <!-- Detail Pembayaran -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-money-bill-wave mr-2"></i>Detail Pembayaran
                        <span class="badge badge-primary ml-2"><?= count($detail_bulanan['pembayaran']) ?> Transaksi</span>
                    </h6>
                </div>
                <div class="card-body">
                    <?php if(!empty($detail_bulanan['pembayaran'])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Invoice</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($detail_bulanan['pembayaran'] as $index => $pembayaran): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($pembayaran['tanggal'])) ?></td>
                                    <td><?= $pembayaran['invoice'] ?></td>
                                    <td class="text-right">Rp <?= number_format($pembayaran['total'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-success">
                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                    <td class="text-right"><strong>Rp <?= number_format($detail_bulanan['total_pembayaran'], 0, ',', '.') ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-receipt fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">Tidak ada data pembayaran</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Detail Pengeluaran -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-share-square mr-2"></i>Detail Pengeluaran
                        <span class="badge badge-danger ml-2"><?= count($detail_bulanan['pengeluaran']) ?> Transaksi</span>
                    </h6>
                </div>
                <div class="card-body">
                    <?php if(!empty($detail_bulanan['pengeluaran'])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($detail_bulanan['pengeluaran'] as $index => $pengeluaran): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($pengeluaran['tanggal'])) ?></td>
                                    <td><?= $pengeluaran['keterangan'] ?></td>
                                    <td class="text-right">Rp <?= number_format($pengeluaran['jumlah'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-danger">
                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                    <td class="text-right"><strong>Rp <?= number_format($detail_bulanan['total_pengeluaran'], 0, ',', '.') ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-file-invoice-dollar fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">Tidak ada data pengeluaran</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
</style>