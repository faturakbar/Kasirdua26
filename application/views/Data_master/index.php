<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-database fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Master</h1>
                <p class="text-muted mb-0">Kelola data barang dan jasa</p>
                <?php if (isset($jenis)): ?>
                    <span class="badge badge-<?= $jenis == 'barang' ? 'primary' : 'success'; ?> badge-pill">
                        <i class="fas fa-<?= $jenis == 'barang' ? 'box' : 'tools'; ?> mr-1"></i>
                        <?= ucfirst($jenis) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <button type="button" class="d-none d-sm-inline-block btn btn-primary btn-icon-split shadow-lg" data-toggle="modal" data-target="#tambahModal">
            <span class="icon text-white-50">
                <i class="fas fa-plus-circle"></i>
            </span>
            <span class="text">Tambah Data</span>
        </button>
    </div>

    <!-- Flash Alerts -->
    <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>
    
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

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Data -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Data</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($data_master) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-database fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Barang -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Data Barang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($data_master, function($dm) { 
                                    return isset($dm['jenis_kategori']) && $dm['jenis_kategori'] == 'barang'; 
                                })) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Jasa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Data Jasa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($data_master, function($dm) { 
                                    return isset($dm['jenis_kategori']) && $dm['jenis_kategori'] == 'jasa'; 
                                })) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Quick Filter</div>
                            <div class="btn-group" role="group">
                                <a href="<?= base_url('data_master') ?>" class="btn btn-sm btn-<?= !isset($jenis) ? 'warning' : 'outline-warning'; ?>">
                                    Semua
                                </a>
                                <a href="<?= base_url('data_master/barang') ?>" class="btn btn-sm btn-<?= (isset($jenis) && $jenis == 'barang') ? 'info' : 'outline-info'; ?>">
                                    Barang
                                </a>
                                <a href="<?= base_url('data_master/jasa') ?>" class="btn btn-sm btn-<?= (isset($jenis) && $jenis == 'jasa') ? 'success' : 'outline-success'; ?>">
                                    Jasa
                                </a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-filter fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table mr-2"></i>Daftar Data Master
            </h6>
            <div class="d-flex">
                <span class="badge badge-light badge-pill py-2 px-3 mr-2">
                    <i class="fas fa-list mr-1"></i> <?= count($data_master) ?> Data
                </span>
                <button type="button" class="btn btn-light btn-sm d-sm-none" data-toggle="modal" data-target="#tambahModal">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="20%">Kategori & Jenis</th>
                            <th width="25%">Uraian</th>
                            <th width="10%" class="text-center">Ukuran</th>
                            <th width="15%" class="text-right">Harga</th>
                            <th width="15%">Keterangan</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data_master)): ?>
                            <?php $i = 1; foreach ($data_master as $dm) : ?>
                                <tr class="animate__animated animate__fadeIn">
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-pill py-2 px-3"><?= $i++; ?></span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <i class="fas fa-tag mr-2 text-primary"></i>
                                            <?= htmlspecialchars($dm['nama_kategori']); ?>
                                        </div>
                                        <?php if (isset($dm['jenis_kategori'])): ?>
                                            <span class="badge badge-<?= $dm['jenis_kategori'] == 'barang' ? 'info' : 'success'; ?> badge-pill">
                                                <i class="fas <?= $dm['jenis_kategori'] == 'barang' ? 'fa-box' : 'fa-tools'; ?> mr-1"></i>
                                                <?= ucfirst($dm['jenis_kategori']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark"><?= htmlspecialchars($dm['uraian']); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if(!empty($dm['ukuran'])): ?>
                                            <span class="badge badge-secondary badge-pill py-2 px-3">
                                                <?= htmlspecialchars($dm['ukuran']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="font-weight-bold text-success">
                                            Rp <?= number_format($dm['harga'], 0, ',', '.'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if(!empty($dm['keterangan'])): ?>
                                            <small class="text-muted"><?= htmlspecialchars($dm['keterangan']); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Tombol Edit -->
                                            <a href="<?= base_url('data_master/edit/') . $dm['id_jasa']; ?>" 
                                               class="btn btn-warning btn-sm rounded-left" 
                                               data-toggle="tooltip" 
                                               title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- Tombol Hapus -->
                                            <a href="<?= base_url('data_master/hapus/') . $dm['id_jasa']; ?>" 
                                               class="btn btn-danger btn-sm rounded-right tombol-hapus" 
                                               data-toggle="tooltip" 
                                               title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-database fa-4x mb-3 text-gray-300"></i>
                                        <h5 class="font-weight-light">Belum ada data master</h5>
                                        <p class="mb-4">Mulai dengan menambahkan data pertama Anda</p>
                                        <button type="button" class="btn btn-primary btn-lg shadow" data-toggle="modal" data-target="#tambahModal">
                                            <i class="fas fa-plus-circle mr-2"></i>Tambah Data Pertama
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title text-white" id="tambahModalLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Tambah Data Master Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="text-white" aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('data_master/tambah') ?>" method="post" id="formTambahMaster">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_kategori" class="font-weight-bold text-dark">
                                    <i class="fas fa-tag mr-2 text-primary"></i>Kategori *
                                </label>
                                <select name="id_kategori" id="id_kategori" class="form-control form-control-lg" required onchange="checkDuplicate()">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $ktg) : ?>
                                        <option value="<?= $ktg['id_kategori']; ?>">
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
                                <input type="text" name="ukuran" id="ukuran" class="form-control form-control-lg" placeholder="Contoh: kg, pcs, meter">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="uraian" class="font-weight-bold text-dark">
                            <i class="fas fa-file-alt mr-2 text-warning"></i>Uraian *
                        </label>
                        <input type="text" name="uraian" id="uraian" class="form-control form-control-lg" 
                               placeholder="Masukkan uraian lengkap" required onkeyup="checkDuplicate()">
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
                                          placeholder="Keterangan tambahan (opsional)" rows="1"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info border-left-info">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Informasi Penting</h6>
                        <ul class="mb-0 pl-3">
                            <li>Data dengan uraian dan kategori yang sama tidak dapat disimpan</li>
                            <li>Pastikan harga sudah sesuai sebelum menyimpan</li>
                            <li>Data dapat diedit atau dihapus kapan saja</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-icon-split" data-dismiss="modal">
                        <span class="icon text-white-50">
                            <i class="fas fa-times"></i>
                        </span>
                        <span class="text">Batal</span>
                    </button>
                    <button type="submit" class="btn btn-primary btn-icon-split" id="btnSubmit">
                        <span class="icon text-white-50">
                            <i class="fas fa-save"></i>
                        </span>
                        <span class="text">Simpan Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Modal -->

<style>
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.card-header.bg-gradient-primary {
    background: linear-gradient(45deg, #4e73df, #2e59d9) !important;
    border-radius: 15px 15px 0 0 !important;
}

.btn-icon-split {
    padding: 0.375rem 0.75rem;
    border-radius: 0.35rem;
}

.btn-icon-split .icon {
    display: inline-flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    background-color: rgba(255, 255, 255, 0.2);
}

.btn-icon-split .text {
    padding: 0.375rem 0.75rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
    border-color: #f8f9fc;
}

.badge-pill {
    border-radius: 50px;
    font-size: 0.75rem;
}

.btn {
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.btn-group .btn {
    border-radius: 0;
    margin: 0 1px;
}

.btn-group .btn:first-child {
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
}

.btn-group .btn:last-child {
    border-top-right-radius: 8px;
    border-bottom-right-radius: 8px;
}

.animate__animated {
    animation-duration: 0.5s;
}

/* Hover effects for table rows */
.table-hover tbody tr:hover {
    background-color: #f8f9fc;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

/* Modal styles */
.modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.modal-header.bg-gradient-primary {
    border-radius: 15px 15px 0 0;
}

.form-control-lg {
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control-lg:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.input-group-text {
    border-radius: 10px 0 0 10px;
    border: 2px solid #e3e6f0;
    border-right: none;
    background: linear-gradient(45deg, #f8f9fc, #eaecf4);
}

.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
</style>

<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Add hover effects to cards
    $('.card').hover(
        function() {
            $(this).addClass('animate__animated animate__pulse');
        },
        function() {
            $(this).removeClass('animate__animated animate__pulse');
        }
    );

    // Add animation to table rows on load
    $('tbody tr').each(function(i) {
        $(this).delay(i * 100).queue(function() {
            $(this).addClass('animate__animated animate__fadeIn').dequeue();
        });
    });

    // SweetAlert for delete confirmation
    $('.tombol-hapus').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        
        Swal.fire({
            title: 'Hapus Data Master?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#fff',
            backdrop: 'rgba(0,0,0,0.4)'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });

    // Focus on input when modal is shown
    $('#tambahModal').on('shown.bs.modal', function () {
        $('#uraian').focus();
    });

    // Format input harga
    $('#harga').on('input', function() {
        let value = this.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            this.value = value;
        }
    });
});

function checkDuplicate() {
    var uraian = $('#uraian').val();
    var id_kategori = $('#id_kategori').val();

    if (uraian && id_kategori) {
        $.ajax({
            url: "<?= base_url('data_master/check_duplicate_ajax') ?>",
            method: "POST",
            data: {
                uraian: uraian,
                id_kategori: id_kategori
            },
            dataType: "json",
            success: function(response) {
                var messageElement = $('#duplicate_message');
                var submitButton = $('#btnSubmit');

                if (response.is_duplicate) {
                    messageElement.html('<span class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>' + response.message + '</span>');
                    submitButton.prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary');
                } else {
                    messageElement.html('<span class="text-success"><i class="fas fa-check-circle mr-1"></i>' + response.message + '</span>');
                    submitButton.prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
                }
            }
        });
    } else {
        $('#duplicate_message').html('');
        $('#btnSubmit').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
    }
}

// Reset form ketika modal ditutup
$('#tambahModal').on('hidden.bs.modal', function() {
    $('#formTambahMaster')[0].reset();
    $('#duplicate_message').html('');
    $('#btnSubmit').prop('disabled', false).addClass('btn-primary').removeClass('btn-secondary');
});

// Validasi sebelum submit form
$('#formTambahMaster').on('submit', function(e) {
    var uraian = $('#uraian').val();
    var id_kategori = $('#id_kategori').val();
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
                id_kategori: id_kategori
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
</script>