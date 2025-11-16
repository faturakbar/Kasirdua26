<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-plus-circle fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $title ?></h1>
                <p class="text-muted mb-0">Tambah data hutang pribadi baru</p>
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
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Form Tambah Hutang
                    </h6>
                    <span class="badge badge-light badge-pill">
                        <i class="fas fa-info-circle mr-1"></i> Wajib diisi
                    </span>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('hutang_pribadi/tambah') ?>" method="post" id="formTambahHutang">
                        <div class="form-group">
                            <label for="nama_peminjam" class="font-weight-bold text-dark">
                                <i class="fas fa-user mr-2 text-primary"></i>Nama Pemberi Hutang *
                            </label>
                            <input type="text" class="form-control form-control-lg" id="nama_peminjam" name="nama_peminjam" 
                                   value="<?= set_value('nama_peminjam') ?>" 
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
                                       value="<?= set_value('jumlah') ?>" 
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
                                   value="<?= set_value('tanggal_pinjam', date('Y-m-d')) ?>" required>
                            <small class="form-text text-muted">Tanggal saat hutang dilakukan</small>
                            <?= form_error('tanggal_pinjam', '<small class="text-danger font-weight-bold">', '</small>') ?>
                        </div>

                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold text-dark">
                                <i class="fas fa-sticky-note mr-2 text-warning"></i>Keterangan
                            </label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="4" 
                                      placeholder="Tambahkan keterangan tentang hutang ini (opsional)"><?= set_value('keterangan') ?></textarea>
                            <small class="form-text text-muted">Deskripsi hutang, tujuan, atau informasi tambahan</small>
                        </div>

                        <div class="alert alert-info border-left-info">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Informasi Penting</h6>
                            <ul class="mb-0 pl-3">
                                <li>Data hutang akan tercatat secara otomatis</li>
                                <li>Status awal hutang adalah "Belum Lunas"</li>
                                <li>Anda dapat melakukan pembayaran cicilan nanti</li>
                                <li>Data dapat diedit atau dihapus kapan saja</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="<?= base_url('hutang_pribadi') ?>" class="btn btn-secondary btn-icon-split shadow">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <button type="submit" class="btn btn-primary btn-icon-split shadow-lg">
                                <span class="icon text-white-50">
                                    <i class="fas fa-save"></i>
                                </span>
                                <span class="text">Simpan Hutang</span>
                            </button>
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
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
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

.card-header.bg-gradient-primary {
    background: linear-gradient(45deg, #4e73df, #2e59d9) !important;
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
            // Format dengan titik setiap 3 digit
            value = parseInt(value).toLocaleString('id-ID');
            this.value = value;
        }
    });

    // Validasi form sebelum submit
    $('#formTambahHutang').on('submit', function(e) {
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
        
        if (!valid) {
            e.preventDefault();
            // Kembalikan format setelah validasi
            jumlahInput.val(parseInt(jumlahValue).toLocaleString('id-ID'));
        }
    });

    // Add animation to form elements
    $('.form-control').addClass('animate__animated animate__fadeIn');
});
</script>