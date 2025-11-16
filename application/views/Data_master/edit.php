<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-edit fa-2x text-warning mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Data Master</h1>
                <p class="text-muted mb-0">Ubah data master yang sudah ada</p>
            </div>
        </div>
        <a href="<?= base_url('data_master'); ?>" class="d-none d-sm-inline-block btn btn-secondary btn-icon-split shadow">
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
        <div class="col-xl-8 col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-edit mr-2"></i>Form Edit Data Master
                    </h6>
                    <span class="badge badge-light badge-pill">
                        ID: <?= $data_master['id_jasa'] ?>
                    </span>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('data_master/edit/') . $data_master['id_jasa']; ?>" method="post" id="formEditMaster">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_kategori" class="font-weight-bold text-dark">
                                        <i class="fas fa-tag mr-2 text-primary"></i>Kategori *
                                    </label>
                                    <select name="id_kategori" id="id_kategori" class="form-control form-control-lg" required onchange="checkDuplicateEdit()">
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategori as $ktg) : ?>
                                            <option value="<?= $ktg['id_kategori']; ?>" <?= $ktg['id_kategori'] == $data_master['id_kategori'] ? 'selected' : ''; ?>>
                                                <?= $ktg['kategori']; ?> 
                                                <small class="text-muted">(<?= ucfirst($ktg['jenis']); ?>)</small>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ukuran" class="font-weight-bold text-dark">
                                        <i class="fas fa-ruler mr-2 text-info"></i>Ukuran/Satuan
                                    </label>
                                    <input type="text" name="ukuran" id="ukuran" class="form-control form-control-lg" 
                                           value="<?= htmlspecialchars($data_master['ukuran']); ?>" 
                                           placeholder="Contoh: kg, pcs, meter">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="uraian" class="font-weight-bold text-dark">
                                <i class="fas fa-file-alt mr-2 text-warning"></i>Uraian *
                            </label>
                            <input type="text" name="uraian" id="uraian" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($data_master['uraian']); ?>" 
                                   placeholder="Masukkan uraian lengkap" required onkeyup="checkDuplicateEdit()">
                            <small id="duplicate_message" class="form-text"></small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harga" class="font-weight-bold text-dark">
                                        <i class="fas fa-money-bill-wave mr-2 text-success"></i>Harga *
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light">Rp</span>
                                        </div>
                                        <input type="text" name="harga" id="harga" class="form-control" 
                                               value="<?= number_format($data_master['harga'], 0, ',', '.'); ?>" 
                                               placeholder="0" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="keterangan" class="font-weight-bold text-dark">
                                        <i class="fas fa-sticky-note mr-2 text-secondary"></i>Keterangan
                                    </label>
                                    <textarea name="keterangan" id="keterangan" class="form-control" 
                                              placeholder="Keterangan tambahan (opsional)" rows="1"><?= htmlspecialchars($data_master['keterangan']); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div class="card border-left-info shadow mb-4">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-info mb-3">
                                    <i class="fas fa-eye mr-2"></i>Preview Perubahan
                                </h6>
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Kategori</small>
                                            <span class="font-weight-bold text-primary" id="previewKategori"><?= htmlspecialchars($data_master['nama_kategori']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Uraian</small>
                                            <span class="font-weight-bold text-dark" id="previewUraian"><?= htmlspecialchars($data_master['uraian']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 bg-light rounded">
                                            <small class="text-muted d-block">Harga</small>
                                            <span class="font-weight-bold text-success" id="previewHarga">Rp <?= number_format($data_master['harga'], 0, ',', '.'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-left-warning">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Perhatian</h6>
                            <ul class="mb-0 pl-3">
                                <li>Pastikan data sudah benar sebelum menyimpan perubahan</li>
                                <li>Data dengan uraian dan kategori yang sama tidak dapat disimpan</li>
                                <li>Perubahan akan langsung diterapkan ke transaksi terkait</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?= base_url('data_master'); ?>" class="btn btn-secondary btn-icon-split shadow">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <button type="submit" class="btn btn-warning btn-icon-split shadow-lg" id="btnSubmit">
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

.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}
</style>

<script>
$(document).ready(function() {
    // Format input harga
    $('#harga').on('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            this.value = value;
        }
    });

    // Update preview when input changes
    $('#uraian').on('input', function() {
        $('#previewUraian').text(this.value || '<?= htmlspecialchars($data_master['uraian']); ?>');
    });

    $('#id_kategori').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const kategoriText = selectedOption.text().split(' (')[0];
        $('#previewKategori').text(kategoriText);
    });

    $('#harga').on('input', function() {
        const harga = this.value || '<?= number_format($data_master['harga'], 0, ',', '.'); ?>';
        $('#previewHarga').text('Rp ' + harga);
    });

    // Add animation
    $('.card').addClass('animate__animated animate__fadeIn');
});

function checkDuplicateEdit() {
    var uraian = $('#uraian').val();
    var id_kategori = $('#id_kategori').val();
    var id_jasa = '<?= $data_master['id_jasa']; ?>';
    
    if (uraian && id_kategori) {
        $.ajax({
            url: "<?= base_url('data_master/check_duplicate_ajax') ?>",
            method: "POST",
            data: {
                uraian: uraian,
                id_kategori: id_kategori,
                id_jasa: id_jasa
            },
            dataType: "json",
            success: function(response) {
                var messageElement = $('#duplicate_message');
                var submitButton = $('#btnSubmit');
                
                if (response.is_duplicate) {
                    messageElement.html('<span class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>' + response.message + '</span>');
                    submitButton.prop('disabled', true).addClass('btn-secondary').removeClass('btn-warning');
                } else {
                    messageElement.html('<span class="text-success"><i class="fas fa-check-circle mr-1"></i>' + response.message + '</span>');
                    submitButton.prop('disabled', false).addClass('btn-warning').removeClass('btn-secondary');
                }
            }
        });
    } else {
        $('#duplicate_message').html('');
        $('#btnSubmit').prop('disabled', false).addClass('btn-warning').removeClass('btn-secondary');
    }
}

// Validasi sebelum submit form
$('#formEditMaster').on('submit', function(e) {
    var uraian = $('#uraian').val();
    var id_kategori = $('#id_kategori').val();
    var id_jasa = '<?= $data_master['id_jasa']; ?>';
    var harga = $('#harga').val().replace(/\./g, '');
    
    // Set harga tanpa format
    $('#harga').val(harga);
    
    if (uraian && id_kategori) {
        // Cek duplikasi sekali lagi sebelum submit
        $.ajax({
            url: "<?= base_url('data_master/check_duplicate_ajax') ?>",
            method: "POST",
            data: {
                uraian: uraian,
                id_kategori: id_kategori,
                id_jasa: id_jasa
            },
            async: false, // Synchronous request
            dataType: "json",
            success: function(response) {
                if (response.is_duplicate) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Data Duplikat',
                        text: response.message,
                        confirmButtonColor: '#d33',
                        background: '#fff',
                        backdrop: 'rgba(0,0,0,0.4)'
                    });
                    $('#uraian').focus();
                    // Kembalikan format harga
                    $('#harga').val(parseInt(harga).toLocaleString('id-ID'));
                }
            }
        });
    }
});

// Jalankan validasi saat page load
$(document).ready(function() {
    checkDuplicateEdit();
});
</script>