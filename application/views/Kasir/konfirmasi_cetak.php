<div class="container-fluid">
    <!-- Flash Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show alert-floating" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-lg mr-3"></i>
                <div>
                    <h6 class="mb-0 font-weight-bold">Berhasil!</h6>
                    <span class="small"><?= $this->session->flashdata('success'); ?></span>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-success text-white text-center py-4 border-0">
                    <i class="fas fa-check-circle fa-4x mb-3"></i>
                    <h3 class="font-weight-bold mb-1">Transaksi Berhasil!</h3>
                    <p class="mb-0">Invoice: <strong><?= $transaksi['invoice'] ?></strong></p>
                </div>
                
                <div class="card-body p-5">
                    <!-- Ringkasan Transaksi -->
                    <div class="transaction-summary mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total Transaksi:</span>
                            <span class="h5 font-weight-bold text-primary mb-0">
                                Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Dibayar:</span>
                            <span class="h5 font-weight-bold text-success mb-0">
                                Rp <?= number_format($transaksi['dibayar'], 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Kembalian:</span>
                            <span class="h5 font-weight-bold text-info mb-0">
                                Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Konfirmasi Cetak -->
                    <div class="text-center mb-4">
                        <h5 class="font-weight-bold text-dark mb-3">Cetak Struk Pembayaran?</h5>
                        <p class="text-muted">Apakah Anda ingin mencetak struk untuk transaksi ini?</p>
                    </div>

      <!-- Tombol Aksi -->
<div class="row">
    <div class="col-md-6 mb-3">
        <button type="button" 
                class="btn btn-success btn-lg btn-block py-3 shadow-sm"
                onclick="cetakStruk()">
            <i class="fas fa-print mr-2"></i>Ya, Cetak Struk
        </button>
    </div>
    <div class="col-md-6 mb-3">
        <a href="<?= base_url('kasir') ?>" 
           class="btn btn-outline-secondary btn-lg btn-block py-3">
            <i class="fas fa-times mr-2"></i>Tidak, Lanjutkan
        </a>
    </div>
</div>

<script>
function cetakStruk() {
    // Buka halaman cetak di tab baru
    var printUrl = '<?= base_url('kasir/cetak_struk/' . $id_transaksi) ?>';
    window.open(printUrl, '_blank');
    
    // Tunggu sebentar lalu redirect ke kasir
    setTimeout(function() {
        window.location.href = '<?= base_url('kasir') ?>';
    }, 1000);
}
</script>

                    <!-- Info Tambahan -->
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Struk dapat dicetak nanti melalui menu Pembayaran
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 20px;
    margin-top: 50px;
}

.transaction-summary {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 20px;
    border-radius: 15px;
    border-left: 4px solid #28a745;
}

.btn {
    border-radius: 12px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.alert-floating {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}
</style>

<script>
// Auto close alerts setelah 5 detik
setTimeout(function() {
    $('.alert').alert('close');
}, 5000);

// Jika user memilih tidak cetak, tetap tampilkan konfirmasi sebentar
$(document).ready(function() {
    $('.btn-outline-secondary').on('click', function(e) {
        // Biarkan link bekerja normal
    });
});
</script>