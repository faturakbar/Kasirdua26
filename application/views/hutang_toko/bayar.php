<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Bayar Piutang Pelanggan</h6>
        </div>
        <div class="card-body">
            <!-- Informasi Piutang -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <strong>Nama Pelanggan:</strong> <?= htmlspecialchars($hutang->nama_pelanggan) ?>
                </div>
                <div class="col-md-6">
                    <strong>Total Piutang:</strong> <span class="text-primary font-weight-bold">Rp <?= number_format($hutang->jumlah, 0, ',', '.') ?></span>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <?php 
                    $total_dari_riwayat = 0;
                    if(isset($riwayat_pembayaran) && !empty($riwayat_pembayaran)) {
                        foreach($riwayat_pembayaran as $p) {
                            $total_dari_riwayat += $p->jumlah_bayar;
                        }
                    }
                    ?>
                    <strong>Sudah Dibayar:</strong> <span class="text-success font-weight-bold">Rp <?= number_format($total_dari_riwayat, 0, ',', '.') ?></span>
                </div>
                <div class="col-md-6">
                    <strong>Sisa Piutang:</strong> <span class="text-warning font-weight-bold">Rp <?= number_format($hutang->jumlah - $total_dari_riwayat, 0, ',', '.') ?></span>
                </div>
            </div>

            <?php if($hutang->status == 'lunas'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Piutang sudah lunas
                </div>
            <?php else: ?>
                <!-- Form Pembayaran -->
                <form action="<?= base_url('hutang_toko/bayar/'.$hutang->id) ?>" method="post">
                    <div class="form-group">
                        <label for="jumlah_bayar">Jumlah Bayar *</label>
                        <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" 
                               required min="1" max="<?= $hutang->jumlah - $total_dari_riwayat ?>"
                               placeholder="Masukkan jumlah pembayaran (contoh: 5000)"
                               step="1"> <!-- step="1" untuk bilangan bulat -->
                        <small class="form-text text-muted">
                            Maksimal: Rp <?= number_format($hutang->jumlah - $total_dari_riwayat, 0, ',', '.') ?>
                        </small>
                        <?= form_error('jumlah_bayar', '<small class="text-danger">', '</small>') ?>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-cash-register mr-2"></i>Bayar Piutang
                    </button>
                    <a href="<?= base_url('hutang_toko') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Riwayat Pembayaran -->
    <?php if(isset($riwayat_pembayaran) && !empty($riwayat_pembayaran)): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-history mr-2"></i>Riwayat Pembayaran
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Tanggal Bayar</th>
                            <th class="text-right" width="25%">Jumlah Bayar</th>
                            <th width="45%">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        $total_pembayaran = 0;
                        foreach($riwayat_pembayaran as $p): 
                            $total_pembayaran += $p->jumlah_bayar;
                        ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($p->tanggal_bayar)) ?></td>
                            <td class="text-right text-success font-weight-bold">
                                Rp <?= number_format($p->jumlah_bayar, 0, ',', '.') ?>
                            </td>
                            <td class="text-muted">
                                Pembayaran cicilan ke-<?= $no ?>
                            </td>
                        </tr>
                        <?php $no++; endforeach; ?>
                        <tr class="table-info font-weight-bold">
                            <td colspan="2" class="text-right">Total Dibayar:</td>
                            <td class="text-right">Rp <?= number_format($total_pembayaran, 0, ',', '.') ?></td>
                            <td>
                                <?php if($hutang->status == 'lunas'): ?>
                                    <span class="badge badge-success">LUNAS</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">BELUM LUNAS</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Informasi Items -->
<div class="card shadow">
    <div class="card-header py-3 bg-light">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-boxes mr-2"></i>Detail Items
        </h6>
    </div>
    <div class="card-body">
        <?php if(!empty($hutang_items)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Nama Item</th>
                            <th width="15%" class="text-center">Qty</th>
                            <th width="20%" class="text-right">Harga Satuan</th>
                            <th width="25%" class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $total_keseluruhan = 0;
                        foreach($hutang_items as $item): 
                            $total_keseluruhan += $item->subtotal;
                        ?>
                        <tr>
                            <td class="text-center"><?= $no ?></td>
                            <td>
                                <strong><?= htmlspecialchars($item->nama_item) ?></strong>
                                <?php if(!empty($item->kategori) || !empty($item->ukuran)): ?>
                                <br>
                                <small class="text-muted">
                                    <?php 
                                    $details = [];
                                    if(!empty($item->kategori)) $details[] = $item->kategori;
                                    if(!empty($item->ukuran)) $details[] = $item->ukuran;
                                    if(!empty($item->jenis)) $details[] = $item->jenis;
                                    echo implode(' • ', $details);
                                    ?>
                                </small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-primary badge-pill px-3 py-2">
                                    <?= $item->quantity ?>
                                </span>
                            </td>
                            <td class="text-right">
                                Rp <?= number_format($item->harga_satuan, 0, ',', '.') ?>
                            </td>
                            <td class="text-right font-weight-bold text-primary">
                                Rp <?= number_format($item->subtotal, 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php $no++; endforeach; ?>
                        <tr class="table-info font-weight-bold">
                            <td colspan="4" class="text-right">Total Piutang:</td>
                            <td class="text-right">Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Tidak ada data items</p>
            </div>
        <?php endif; ?>
        
        <?php if(!empty($hutang->keterangan)): ?>
        <div class="row mt-3">
            <div class="col-12">
                <strong>Keterangan:</strong> 
                <span class="text-muted"><?= htmlspecialchars($hutang->keterangan) ?></span>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>

<!-- HAPUS SEMUA JAVASCRIPT YANG MEMFORMAT INPUT -->
<script>
// Validasi client-side untuk jumlah bayar
document.getElementById('jumlah_bayar').addEventListener('input', function() {
    var maxAmount = <?= $hutang->jumlah - $total_dari_riwayat ?>;
    var inputAmount = parseFloat(this.value) || 0;
    
    if (inputAmount > maxAmount) {
        this.setCustomValidity('Jumlah bayar tidak boleh melebihi sisa piutang');
    } else {
        this.setCustomValidity('');
    }
});
</script>