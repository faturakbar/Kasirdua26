<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-edit fa-2x text-warning mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $title ?></h1>
                <p class="text-muted mb-0">Edit data hutang pribadi</p>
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

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Form Edit Hutang
                    </h6>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-light badge-pill mr-3">
                            <i class="fas fa-info-circle mr-1"></i> Wajib diisi
                        </span>
                        <?php if($hutang->status == 'lunas'): ?>
                        <span class="badge badge-success badge-pill">
                            <i class="fas fa-check-circle mr-1"></i> LUNAS
                        </span>
                        <?php else: ?>
                        <span class="badge badge-warning badge-pill">
                            <i class="fas fa-clock mr-1"></i> BELUM LUNAS
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informasi Status Hutang -->
                    <?php if($hutang->status == 'lunas'): ?>
                    <div class="alert alert-success border-left-success">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fa-2x mr-3"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">Hutang Sudah Lunas</h6>
                                <p class="mb-0">Total dibayar: <strong>Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?></strong> 
                                pada <?= date('d/m/Y', strtotime($hutang->tanggal_bayar)) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info border-left-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x mr-3"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">Status Hutang: Belum Lunas</h6>
                                <p class="mb-0">
                                    Total Hutang: <strong>Rp <?= number_format($hutang->jumlah, 0, ',', '.') ?></strong> | 
                                    Dibayar: <strong>Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?></strong> | 
                                    Sisa: <strong class="text-warning">Rp <?= number_format($hutang->jumlah - $hutang->jumlah_bayar, 0, ',', '.') ?></strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <form action="<?= base_url('hutang_pribadi/edit/'.$hutang->id) ?>" method="post" id="formEditHutang">
                        <div class="form-group">
                            <label for="nama_peminjam" class="font-weight-bold text-dark">
                                <i class="fas fa-user mr-2 text-primary"></i>Nama Pemberi Hutang *
                            </label>
                            <input type="text" class="form-control form-control-lg" id="nama_peminjam" name="nama_peminjam" 
                                   value="<?= set_value('nama_peminjam', $hutang->nama_pemberi) ?>" 
                                   placeholder="Masukkan nama pemberi hutang" required>
                            <small class="form-text text-muted">Contoh: Bank ABC, Teman, Keluarga, dll.</small>
                            <?= form_error('nama_peminjam', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>

                        <div class="form-group">
                            <label for="jumlah" class="font-weight-bold text-dark">
                                <i class="fas fa-money-bill-wave mr-2 text-success"></i>Jumlah Hutang *
                            </label>
                            <div class="input-group input-group-lg">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">Rp</span>
                                </div>
                                <input type="text" class="form-control" id="jumlah" name="jumlah" 
                                       value="<?= set_value('jumlah', $hutang->jumlah) ?>" 
                                       placeholder="0" required>
                            </div>
                            <small class="form-text text-muted">Masukkan jumlah hutang tanpa titik atau koma</small>
                            <?= form_error('jumlah', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pinjam" class="font-weight-bold text-dark">
                                <i class="fas fa-calendar-alt mr-2 text-info"></i>Tanggal Pinjam *
                            </label>
                            <input type="date" class="form-control form-control-lg" id="tanggal_pinjam" name="tanggal_pinjam" 
                                   value="<?= set_value('tanggal_pinjam', $hutang->tanggal_hutang) ?>" required>
                            <small class="form-text text-muted">Tanggal saat hutang dilakukan</small>
                            <?= form_error('tanggal_pinjam', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>

                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold text-dark">
                                <i class="fas fa-sticky-note mr-2 text-warning"></i>Keterangan
                            </label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="4" 
                                      placeholder="Tambahkan keterangan tentang hutang ini (opsional)"><?= set_value('keterangan', $hutang->keterangan) ?></textarea>
                            <small class="form-text text-muted">Deskripsi hutang, tujuan, atau informasi tambahan</small>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-left-primary">
                                    <div class="card-body">
                                        <h6 class="font-weight-bold text-primary">
                                            <i class="fas fa-calendar-plus mr-2"></i>Informasi Pembuatan
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            Dibuat: <?= date('d/m/Y H:i', strtotime($hutang->created_at)) ?>
                                        </p>
                                        <?php if($hutang->updated_at): ?>
                                        <p class="mb-0 small text-muted">
                                            Diupdate: <?= date('d/m/Y H:i', strtotime($hutang->updated_at)) ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-left-info">
                                    <div class="card-body">
                                        <h6 class="font-weight-bold text-info">
                                            <i class="fas fa-chart-line mr-2"></i>Status Pembayaran
                                        </h6>
                                        <div class="progress mb-2" style="height: 10px;">
                                            <?php 
                                            $progress = $hutang->jumlah > 0 ? ($hutang->jumlah_bayar / $hutang->jumlah) * 100 : 0;
                                            $progress_class = $progress == 100 ? 'bg-success' : ($progress > 0 ? 'bg-info' : 'bg-warning');
                                            ?>
                                            <div class="progress-bar <?= $progress_class ?>" role="progressbar" 
                                                 style="width: <?= $progress ?>%" 
                                                 aria-valuenow="<?= $progress ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                            </div>
                                        </div>
                                        <p class="mb-0 small text-muted">
                                            <?= round($progress) ?>% terbayar (Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?>)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-left-warning mt-3">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Informasi Penting</h6>
                            <ul class="mb-0 pl-3">
                                <li>Mengedit data hutang tidak akan mempengaruhi riwayat pembayaran</li>
                                <li>Jika jumlah hutang dikurangi, pastikan jumlah bayar tidak melebihi jumlah hutang baru</li>
                                <li>Status hutang akan otomatis menyesuaikan dengan pembayaran</li>
                                <li>Untuk melakukan pembayaran, gunakan menu "Bayar Hutang"</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <div>
                                <a href="<?= base_url('hutang_pribadi') ?>" class="btn btn-secondary btn-icon-split shadow mr-3">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-arrow-left"></i>
                                    </span>
                                    <span class="text">Kembali</span>
                                </a>
                                <?php if($hutang->status == 'belum_lunas'): ?>
                                <a href="<?= base_url('hutang_pribadi/bayar/'.$hutang->id) ?>" class="btn btn-success btn-icon-split shadow">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </span>
                                    <span class="text">Bayar Hutang</span>
                                </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-outline-secondary btn-icon-split shadow mr-3">
                                    <span class="icon">
                                        <i class="fas fa-undo"></i>
                                    </span>
                                    <span class="text">Reset</span>
                                </button>
                                <button type="submit" class="btn btn-warning btn-icon-split shadow-lg">
                                    <span class="icon text-white-50">
                                        <i class="fas fa-save"></i>
                                    </span>
                                    <span class="text">Update Hutang</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control-lg {
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #f6c23e;
    box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
    transform: translateY(-2px);
}

.input-group-text {
    border-radius: 10px 0 0 10px;
    border: 2px solid #e3e6f0;
    border-right: none;
    background: linear-gradient(45deg, #f8f9fc, #eaecf4);
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card-header.bg-gradient-warning {
    background: linear-gradient(45deg, #f6c23e, #dda20a) !important;
    border-radius: 15px 15px 0 0 !important;
}

.btn-icon-split {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn-icon-split:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.alert {
    border-radius: 10px;
    border: none;
}

.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}

.border-left-success {
    border-left: 4px solid #1cc88a !important;
}

.border-left-info {
    border-left: 4px solid #36b9cc !important;
}

.border-left-primary {
    border-left: 4px solid #4e73df !important;
}

.progress {
    border-radius: 10px;
    background-color: #eaecf4;
}

.progress-bar {
    border-radius: 10px;
}
</style>

<script>
$(document).ready(function() {
    // Format input jumlah
    $('#jumlah').on('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            this.value = value;
        }
    });

    // Validasi form sebelum submit
    $('#formEditHutang').on('submit', function(e) {
        let valid = true;
        const jumlahInput = $('#jumlah');
        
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
                text: 'Jumlah hutang harus diisi dengan nilai yang valid!',
                confirmButtonColor: '#3085d6',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            });
        }
        
        // Validasi jika jumlah hutang dikurangi
        const jumlahHutangBaru = parseInt(jumlahValue);
        const jumlahBayarSekarang = <?= $hutang->jumlah_bayar ?>;
        
        if (jumlahHutangBaru < jumlahBayarSekarang) {
            valid = false;
            jumlahInput.focus();
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                html: `Jumlah hutang baru (Rp ${parseInt(jumlahValue).toLocaleString('id-ID')}) tidak boleh kurang dari jumlah yang sudah dibayar (Rp <?= number_format($hutang->jumlah_bayar, 0, ',', '.') ?>)`,
                confirmButtonColor: '#3085d6',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            });
        }
        
        if (!valid) {
            e.preventDefault();
            // Kembalikan format setelah validasi
            jumlahInput.val(parseInt(jumlahValue).toLocaleString('id-ID'));
        }
    });

    // Konfirmasi reset form
    $('button[type="reset"]').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Reset Form?',
            text: 'Semua perubahan yang belum disimpan akan dikembalikan ke nilai semula',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal',
            background: '#fff',
            backdrop: 'rgba(0,0,0,0.4)'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#formEditHutang').trigger('reset');
                // Format ulang input jumlah
                const jumlahValue = '<?= $hutang->jumlah ?>';
                $('#jumlah').val(parseInt(jumlahValue).toLocaleString('id-ID'));
            }
        });
    });

    // Add animation to form elements
    $('.form-control').addClass('animate__animated animate__fadeIn');
});
</script>