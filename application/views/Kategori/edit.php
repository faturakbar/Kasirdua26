<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-edit fa-2x text-warning mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Kategori</h1>
                <p class="text-muted mb-0">Ubah data kategori yang sudah ada</p>
            </div>
        </div>
        <a href="<?= base_url('kategori'); ?>" class="d-none d-sm-inline-block btn btn-secondary btn-icon-split shadow">
            <span class="icon text-white-50">
                <i class="fas fa-arrow-left"></i>
            </span>
            <span class="text">Kembali</span>
        </a>
    </div>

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

    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Form Edit Kategori
                    </h6>
                    <span class="badge badge-light badge-pill">
                        ID: <?= $kategori['id_kategori'] ?>
                    </span>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kategori/edit/') . $kategori['id_kategori']; ?>" method="post" id="formEditKategori">
                        <div class="form-group">
                            <label for="kategori" class="font-weight-bold text-dark">
                                <i class="fas fa-tag mr-2 text-primary"></i>Nama Kategori
                            </label>
                            <input type="text" name="kategori" id="kategori" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($kategori['kategori']); ?>" 
                                   placeholder="Masukkan nama kategori" required>
                            <small class="form-text text-muted">Ubah nama kategori sesuai kebutuhan</small>
                        </div>
                        <div class="form-group">
                            <label for="jenis" class="font-weight-bold text-dark">
                                <i class="fas fa-cubes mr-2 text-info"></i>Jenis Kategori
                            </label>
                            <select name="jenis" id="jenis" class="form-control form-control-lg" required>
                                <option value="barang" <?= $kategori['jenis'] == 'barang' ? 'selected' : ''; ?>>Barang</option>
                                <option value="jasa" <?= $kategori['jenis'] == 'jasa' ? 'selected' : ''; ?>>Jasa</option>
                            </select>
                            <small class="form-text text-muted">Pilih jenis kategori yang sesuai</small>
                        </div>

                        <!-- Preview Card -->
                        <div class="card border-left-info shadow mb-4">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-info mb-3">
                                    <i class="fas fa-eye mr-2"></i>Preview Perubahan
                                </h6>
                                <div class="row text-center">
                                    <div class="col-md-6 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Kategori</small>
                                            <span class="font-weight-bold text-primary" id="previewKategori"><?= htmlspecialchars($kategori['kategori']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Jenis</small>
                                            <span class="badge badge-<?= $kategori['jenis'] == 'barang' ? 'info' : 'success'; ?> badge-pill" id="previewJenis">
                                                <i class="fas <?= $kategori['jenis'] == 'barang' ? 'fa-box' : 'fa-tools'; ?> mr-1"></i>
                                                <?= ucfirst($kategori['jenis']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info border-left-info">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Informasi</h6>
                            <ul class="mb-0 pl-3">
                                <li>Perubahan akan langsung diterapkan ke semua produk/jasa terkait</li>
                                <li>Pastikan data sudah benar sebelum menyimpan</li>
                                <li>Anda dapat mengubah data kapan saja</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?= base_url('kategori'); ?>" class="btn btn-secondary btn-icon-split shadow">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <button type="submit" class="btn btn-warning btn-icon-split shadow-lg">
                                <span class="icon text-white-50">
                                    <i class="fas fa-save"></i>
                                </span>
                                <span class="text">Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<style>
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

.form-control-lg {
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #f6c23e;
    box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
}

.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
</style>

<script>
$(document).ready(function() {
    // Update preview when input changes
    $('#kategori').on('input', function() {
        $('#previewKategori').text(this.value || '<?= htmlspecialchars($kategori['kategori']); ?>');
    });

    $('#jenis').on('change', function() {
        const jenis = this.value;
        const badgeClass = jenis === 'barang' ? 'info' : 'success';
        const icon = jenis === 'barang' ? 'fa-box' : 'fa-tools';
        const text = jenis.charAt(0).toUpperCase() + jenis.slice(1);
        
        $('#previewJenis').removeClass('badge-info badge-success')
                          .addClass('badge-' + badgeClass)
                          .html('<i class="fas ' + icon + ' mr-1"></i>' + text);
    });

    // Form validation
    $('#formEditKategori').on('submit', function(e) {
        const kategori = $('#kategori').val().trim();
        
        if (!kategori) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Nama kategori tidak boleh kosong!',
                confirmButtonColor: '#3085d6',
                background: '#fff',
                backdrop: 'rgba(0,0,0,0.4)'
            });
            $('#kategori').focus();
        }
    });

    // Add animation
    $('.card').addClass('animate__animated animate__fadeIn');
});
</script>