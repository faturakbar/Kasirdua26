<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Flash Alerts -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Terjadi Kesalahan!</h5>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x mr-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Berhasil!</h5>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-edit fa-2x text-warning mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Pengeluaran</h1>
                <p class="text-muted mb-0">Ubah data pengeluaran toko</p>
            </div>
        </div>
        <a href="<?= base_url('pengeluaran') ?>" class="d-none d-sm-inline-block btn btn-secondary btn-icon-split shadow">
            <span class="icon text-white-50">
                <i class="fas fa-arrow-left"></i>
            </span>
            <span class="text">Kembali</span>
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Form Edit Pengeluaran
                    </h6>
                    <span class="badge badge-light badge-pill">
                        <i class="fas fa-info-circle mr-1"></i> ID: <?= $pengeluaran['id_pengeluaran'] ?>
                    </span>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('pengeluaran/edit/'.$pengeluaran['id_pengeluaran']) ?>" method="post" id="formEditPengeluaran">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal" class="font-weight-bold text-dark">
                                        <i class="fas fa-calendar-alt mr-2 text-primary"></i>Tanggal *
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0">
                                                <i class="fas fa-calendar-alt text-primary"></i>
                                            </span>
                                        </div>
                                        <input type="date" name="tanggal" id="tanggal" class="form-control border-left-0" 
                                               value="<?= set_value('tanggal', $pengeluaran['tanggal']) ?>" required>
                                    </div>
                                    <?= form_error('tanggal', '<small class="text-danger font-weight-bold">', '</small>') ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_pengeluaran" class="font-weight-bold text-dark">
                                        <i class="fas fa-tag mr-2 text-primary"></i>Jenis Pengeluaran *
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0">
                                                <i class="fas fa-tag text-primary"></i>
                                            </span>
                                        </div>
                                        <select name="jenis_pengeluaran" id="jenis_pengeluaran" class="form-control border-left-0" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="Operasional" <?= set_select('jenis_pengeluaran', 'Operasional', $pengeluaran['jenis_pengeluaran'] == 'Operasional') ?>>Operasional</option>
                                            <option value="Pembelian Barang" <?= set_select('jenis_pengeluaran', 'Pembelian Barang', $pengeluaran['jenis_pengeluaran'] == 'Pembelian Barang') ?>>Pembelian Barang</option>
                                            <option value="Gaji Karyawan" <?= set_select('jenis_pengeluaran', 'Gaji Karyawan', $pengeluaran['jenis_pengeluaran'] == 'Gaji Karyawan') ?>>Gaji Karyawan</option>
                                            <option value="Pemeliharaan" <?= set_select('jenis_pengeluaran', 'Pemeliharaan', $pengeluaran['jenis_pengeluaran'] == 'Pemeliharaan') ?>>Pemeliharaan</option>
                                            <option value="Lainnya" <?= set_select('jenis_pengeluaran', 'Lainnya', $pengeluaran['jenis_pengeluaran'] == 'Lainnya') ?>>Lainnya</option>
                                        </select>
                                    </div>
                                    <?= form_error('jenis_pengeluaran', '<small class="text-danger font-weight-bold">', '</small>') ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold text-dark">
                                <i class="fas fa-sticky-note mr-2 text-primary"></i>Keterangan *
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0">
                                        <i class="fas fa-sticky-note text-primary"></i>
                                    </span>
                                </div>
                                <input type="text" name="keterangan" id="keterangan" class="form-control border-left-0" 
                                       value="<?= set_value('keterangan', $pengeluaran['keterangan']) ?>" 
                                       placeholder="Masukkan keterangan pengeluaran..." required>
                            </div>
                            <?= form_error('keterangan', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="jumlah" class="font-weight-bold text-dark">
                                <i class="fas fa-money-bill-wave mr-2 text-primary"></i>Jumlah Pengeluaran *
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-right-0">
                                        <i class="fas fa-money-bill-wave text-primary"></i>
                                    </span>
                                </div>
                                <input type="text" name="jumlah" id="jumlah" class="form-control border-left-0" 
                                       value="<?= set_value('jumlah', number_format($pengeluaran['jumlah'], 0, ',', '.')) ?>" 
                                       placeholder="0" required>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-light border-left-0">Rp</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Masukkan jumlah tanpa titik atau koma</small>
                            <?= form_error('jumlah', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>

                        <!-- Informasi Tambahan -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card border-left-primary">
                                    <div class="card-body py-2">
                                        <h6 class="font-weight-bold text-primary mb-1">
                                            <i class="fas fa-info-circle mr-2"></i>Informasi Data
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            Dibuat: <?= date('d/m/Y H:i', strtotime($pengeluaran['created_at'] ?? date('Y-m-d H:i:s'))) ?>
                                        </p>
                                        <?php if(isset($pengeluaran['updated_at'])): ?>
                                        <p class="mb-0 small text-muted">
                                            Diupdate: <?= date('d/m/Y H:i', strtotime($pengeluaran['updated_at'])) ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-left-info">
                                    <div class="card-body py-2">
                                        <h6 class="font-weight-bold text-info mb-1">
                                            <i class="fas fa-history mr-2"></i>Data Asli
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            Tanggal: <?= date('d/m/Y', strtotime($pengeluaran['tanggal'])) ?>
                                        </p>
                                        <p class="mb-0 small text-muted">
                                            Jumlah: Rp <?= number_format($pengeluaran['jumlah'], 0, ',', '.') ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-left-warning mt-4">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Informasi Penting</h6>
                            <ul class="mb-0 pl-3">
                                <li>Field dengan tanda (*) wajib diisi</li>
                                <li>Pastikan data yang diinput sudah benar sebelum disimpan</li>
                                <li>Data yang sudah diupdate tidak dapat dikembalikan ke keadaan semula</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="<?= base_url('pengeluaran') ?>" class="btn btn-secondary btn-icon-split shadow">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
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
                                    <span class="text">Update Data</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<style>
.form-control {
    border-radius: 8px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #f6c23e;
    box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
    transform: translateY(-2px);
}

.input-group-text {
    border-radius: 8px 0 0 8px;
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
    border-radius: 8px;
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

.border-left-primary {
    border-left: 4px solid #4e73df !important;
}

.border-left-info {
    border-left: 4px solid #36b9cc !important;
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
    $('#formEditPengeluaran').on('submit', function(e) {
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
                text: 'Jumlah pengeluaran harus diisi dengan nilai yang valid!',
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
                $('#formEditPengeluaran').trigger('reset');
                // Format ulang input jumlah
                const jumlahValue = '<?= $pengeluaran['jumlah'] ?>';
                $('#jumlah').val(parseInt(jumlahValue).toLocaleString('id-ID'));
            }
        });
    });

    // Add animation to form elements
    $('.form-control').addClass('animate__animated animate__fadeIn');
});
</script>