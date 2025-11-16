<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-money-bill-wave fa-2x text-success mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $title ?></h1>
                <p class="text-muted mb-0">Bayar hutang pribadi</p>
            </div>
        </div>
        <a href="<?= base_url('hutang_pribadi') ?>" class="d-none d-sm-inline-block btn btn-secondary btn-icon-split shadow">
            <span class="icon text-white-50">
                <i class="fas fa-arrow-left"></i>
            </span>
            <span class="text">Kembali</span>
        </a>
    </div>

    <!-- Alert Messages -->
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Terjadi Kesalahan!</h5>
                <?= $this->session->flashdata('error') ?>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <?php if (validation_errors()): ?>
    <div class="alert alert-warning alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-circle fa-2x mr-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Periksa Kembali Data!</h5>
                <?= validation_errors() ?>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Informasi Hutang -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header bg-gradient-info py-3">
                    <h6 class="m-0 font-weight-bold text-white text-center">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Hutang
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px; border: 3px solid #36b9cc;">
                            <i class="fas fa-user fa-2x text-info"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark"><?= htmlspecialchars($hutang->nama_pemberi) ?></h5>
                        <p class="text-muted">Pemberi Hutang</p>
                    </div>

                    <div class="space-y-3">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <i class="fas fa-money-bill-wave text-success mr-2"></i>
                                <span class="font-weight-bold">Total Hutang</span>
                            </div>
                            <span class="font-weight-bold text-success">
                                Rp <?= number_format($hutang->jumlah, 0, ',', '.') ?>
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div>
                                <i class="fas fa-check-circle text-primary mr-2"></i>
                                <span class="font-weight-bold">Sudah Dibayar</span>
                            </div>
                            <span class="font-weight-bold text-primary">
                                Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?>
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 bg-warning rounded">
                            <div>
                                <i class="fas fa-clock text-dark mr-2"></i>
                                <span class="font-weight-bold text-dark">Sisa Hutang</span>
                            </div>
                            <span class="font-weight-bold text-dark">
                                Rp <?= number_format($hutang->jumlah - $hutang->jumlah_bayar, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                    <?php if(!empty($hutang->keterangan)): ?>
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-sticky-note text-warning mr-2"></i>Keterangan
                        </h6>
                        <p class="text-muted mb-0"><?= htmlspecialchars($hutang->keterangan) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-success">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-cash-register mr-2"></i>Form Pembayaran
                    </h6>
                    <span class="badge badge-light badge-pill">
                        <?php if($hutang->status == 'lunas'): ?>
                            <i class="fas fa-check mr-1"></i>LUNAS
                        <?php else: ?>
                            <i class="fas fa-clock mr-1"></i>BELUM LUNAS
                        <?php endif; ?>
                    </span>
                </div>
                <div class="card-body">
                    <?php if($hutang->status == 'lunas'): ?>
                        <div class="text-center py-5">
                            <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center mb-4" 
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-check fa-3x text-white"></i>
                            </div>
                            <h4 class="font-weight-bold text-success mb-3">Hutang Sudah Lunas!</h4>
                            <p class="text-muted mb-4">Tidak ada pembayaran yang perlu dilakukan</p>
                            <a href="<?= base_url('hutang_pribadi') ?>" class="btn btn-primary btn-icon-split shadow">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali ke Daftar</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <form action="<?= base_url('hutang_pribadi/bayar/'.$hutang->id) ?>" method="post" id="formBayarHutang">
                            <div class="form-group">
                                <label for="jumlah_bayar" class="font-weight-bold text-dark">
                                    <i class="fas fa-money-bill mr-2 text-success"></i>Jumlah Bayar *
                                </label>
                                <div class="input-group input-group-lg">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light">Rp</span>
                                    </div>
                                    <input type="text" class="form-control" id="jumlah_bayar" name="jumlah_bayar" 
                                           placeholder="0" required>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="form-text text-muted">Masukkan jumlah pembayaran</small>
                                    <small class="form-text text-warning font-weight-bold">
                                        Maks: Rp <?= number_format($hutang->jumlah - $hutang->jumlah_bayar, 0, ',', '.') ?>
                                    </small>
                                </div>
                                <?= form_error('jumlah_bayar', '<small class="text-danger font-weight-bold">', '</small>') ?>
                            </div>

                            <!-- Preview Pembayaran -->
                            <div class="alert alert-info" id="previewPembayaran" style="display: none;">
                                <h6 class="font-weight-bold mb-3">
                                    <i class="fas fa-eye mr-2"></i>Preview Pembayaran
                                </h6>
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Dibayar</small>
                                            <span class="font-weight-bold text-success" id="previewBayar">Rp 0</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Total Dibayar</small>
                                            <span class="font-weight-bold text-primary" id="previewTotal">Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Sisa</small>
                                            <span class="font-weight-bold text-warning" id="previewSisa">Rp <?= number_format($hutang->jumlah - $hutang->jumlah_bayar, 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning border-left-warning">
                                <h6><i class="fas fa-exclamation-triangle mr-2"></i>Perhatian</h6>
                                <ul class="mb-0 pl-3">
                                    <li>Pastikan jumlah pembayaran tidak melebihi sisa hutang</li>
                                    <li>Status akan otomatis berubah menjadi "LUNAS" jika sudah terbayar penuh</li>
                                    <li>Pembayaran tidak dapat dibatalkan setelah disimpan</li>
                                </ul>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="<?= base_url('hutang_pribadi') ?>" class="btn btn-secondary btn-icon-split shadow">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-arrow-left"></i>
                                    </span>
                                    <span class="text">Kembali</span>
                                </a>
                                <button type="submit" class="btn btn-success btn-icon-split shadow-lg">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-cash-register"></i>
                                    </span>
                                    <span class="text">Proses Pembayaran</span>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card-header.bg-gradient-success {
    background: linear-gradient(45deg, #1cc88a, #13855c) !important;
    border-radius: 15px 15px 0 0 !important;
}

.card-header.bg-gradient-info {
    background: linear-gradient(45deg, #36b9cc, #258391) !important;
    border-radius: 15px 15px 0 0 !important;
}

.space-y-3 > * + * {
    margin-top: 1rem;
}

.btn-icon-split {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn-icon-split:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.form-control {
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #1cc88a;
    box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
}

.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}

.rounded-circle {
    transition: all 0.3s ease;
}

.rounded-circle:hover {
    transform: scale(1.05);
}
</style>

<script>
$(document).ready(function() {
    const maxAmount = <?= $hutang->jumlah - $hutang->jumlah_bayar ?>;
    const sudahBayar = <?= $hutang->jumlah_bayar ?>;

    // Format input jumlah bayar
    $('#jumlah_bayar').on('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            // Format dengan titik setiap 3 digit
            value = parseInt(value).toLocaleString('id-ID');
            this.value = value;
            
            // Tampilkan preview
            updatePreview(parseInt(value.replace(/\./g, '')));
        } else {
            $('#previewPembayaran').hide();
        }
    });

    function updatePreview(jumlahBayar) {
        if (jumlahBayar > 0 && jumlahBayar <= maxAmount) {
            const totalBayarBaru = sudahBayar + jumlahBayar;
            const sisaBaru = <?= $hutang->jumlah ?> - totalBayarBaru;
            
            $('#previewBayar').text('Rp ' + jumlahBayar.toLocaleString('id-ID'));
            $('#previewTotal').text('Rp ' + totalBayarBaru.toLocaleString('id-ID'));
            $('#previewSisa').text('Rp ' + sisaBaru.toLocaleString('id-ID'));
            $('#previewPembayaran').show();
        } else {
            $('#previewPembayaran').hide();
        }
    }

    // Validasi form sebelum submit
    $('#formBayarHutang').on('submit', function(e) {
        let valid = true;
        const jumlahInput = $('#jumlah_bayar');
        
        // Hapus format titik sebelum submit
        let jumlahValue = jumlahInput.val().replace(/\./g, '');
        jumlahInput.val(jumlahValue);
        
        // Validasi jumlah
        if (!jumlahValue || parseInt(jumlahValue) < 1) {
            valid = false;
            jumlahInput.focus();
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Jumlah bayar harus diisi dengan nilai yang valid!',
                confirmButtonColor: '#3085d6',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            });
        } else if (parseInt(jumlahValue) > maxAmount) {
            valid = false;
            jumlahInput.focus();
            Swal.fire({
                icon: 'error',
                title: 'Jumlah Melebihi',
                text: 'Jumlah bayar tidak boleh melebihi sisa hutang!',
                confirmButtonColor: '#d33',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            });
        }
        
        if (!valid) {
            e.preventDefault();
            // Kembalikan format setelah validasi
            jumlahInput.val(parseInt(jumlahValue).toLocaleString('id-ID'));
        } else {
            // Konfirmasi pembayaran
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                html: `
                    <div class="text-left">
                        <p>Anda akan melakukan pembayaran sebesar:</p>
                        <h4 class="text-success font-weight-bold">Rp ${parseInt(jumlahValue).toLocaleString('id-ID')}</h4>
                        <p class="mt-3">Apakah Anda yakin?</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1cc88a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Bayar Sekarang',
                cancelButtonText: 'Batal',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#formBayarHutang').off('submit').submit();
                } else {
                    // Kembalikan format jika batal
                    jumlahInput.val(parseInt(jumlahValue).toLocaleString('id-ID'));
                }
            });
        }
    });

    // Add animation
    $('.card').addClass('animate__animated animate__fadeIn');
});
</script>