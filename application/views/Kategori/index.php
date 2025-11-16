<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-tags fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Manajemen Kategori</h1>
                <p class="text-muted mb-0">Kelola kategori barang dan jasa</p>
            </div>
        </div>
        <button type="button" class="d-none d-sm-inline-block btn btn-primary btn-icon-split shadow-lg" data-toggle="modal" data-target="#tambahModal">
            <span class="icon text-white-50">
                <i class="fas fa-plus-circle"></i>
            </span>
            <span class="text">Tambah Kategori</span>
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
        <!-- Total Kategori -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($kategori) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kategori Barang -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Kategori Barang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($kategori, function($k) { return $k['jenis'] == 'barang'; })) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kategori Jasa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Kategori Jasa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($kategori, function($k) { return $k['jenis'] == 'jasa'; })) ?>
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
                                Quick Action</div>
                            <div class="h5 mb-0">
                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#tambahModal">
                                    <i class="fas fa-plus mr-1"></i>Tambah Baru
                                </button>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bolt fa-2x text-gray-300"></i>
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
                <i class="fas fa-list-alt mr-2"></i>Daftar Kategori
            </h6>
            <div class="d-flex">
                <span class="badge badge-light badge-pill py-2 px-3 mr-2">
                    <i class="fas fa-list mr-1"></i> <?= count($kategori) ?> Data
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
                            <th width="8%" class="text-center">#</th>
                            <th width="45%">Kategori</th>
                            <th width="22%" class="text-center">Jenis</th>
                            <th width="25%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kategori)): ?>
                            <?php $i = 1; foreach ($kategori as $ktg) : ?>
                                <tr class="animate__animated animate__fadeIn">
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-pill py-2 px-3"><?= $i++; ?></span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <i class="fas fa-tag mr-2 text-primary"></i>
                                            <?= htmlspecialchars($ktg['kategori']); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $ktg['jenis'] == 'barang' ? 'info' : 'success'; ?> badge-pill py-2 px-3">
                                            <i class="fas <?= $ktg['jenis'] == 'barang' ? 'fa-box' : 'fa-tools'; ?> mr-1"></i>
                                            <?= ucfirst($ktg['jenis']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Tombol Edit -->
                                            <a href="<?= base_url('kategori/edit/') . $ktg['id_kategori']; ?>" 
                                               class="btn btn-warning btn-sm rounded-left" 
                                               data-toggle="tooltip" 
                                               title="Edit Kategori">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- Tombol Hapus -->
                                            <a href="<?= base_url('kategori/hapus/') . $ktg['id_kategori']; ?>" 
                                               class="btn btn-danger btn-sm rounded-right tombol-hapus" 
                                               data-toggle="tooltip" 
                                               title="Hapus Kategori">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-tags fa-4x mb-3 text-gray-300"></i>
                                        <h5 class="font-weight-light">Belum ada data kategori</h5>
                                        <p class="mb-4">Mulai dengan menambahkan kategori pertama Anda</p>
                                        <button type="button" class="btn btn-primary btn-lg shadow" data-toggle="modal" data-target="#tambahModal">
                                            <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori Pertama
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
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title text-white" id="tambahModalLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Tambah Kategori Baru
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="text-white" aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('kategori/tambah') ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kategori" class="font-weight-bold text-dark">
                            <i class="fas fa-tag mr-2 text-primary"></i>Nama Kategori
                        </label>
                        <input type="text" name="kategori" id="kategori" class="form-control form-control-lg" 
                               placeholder="Masukkan nama kategori" required>
                        <small class="form-text text-muted">Contoh: Elektronik, Furniture, Jasa Servis, dll.</small>
                    </div>
                    <div class="form-group">
                        <label for="jenis" class="font-weight-bold text-dark">
                            <i class="fas fa-cubes mr-2 text-info"></i>Jenis Kategori
                        </label>
                        <select name="jenis" id="jenis" class="form-control form-control-lg" required>
                            <option value="">Pilih Jenis...</option>
                            <option value="barang">Barang</option>
                            <option value="jasa">Jasa</option>
                        </select>
                        <small class="form-text text-muted">Pilih apakah kategori untuk barang atau jasa</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-icon-split" data-dismiss="modal">
                        <span class="icon text-white-50">
                            <i class="fas fa-times"></i>
                        </span>
                        <span class="text">Batal</span>
                    </button>
                    <button type="submit" class="btn btn-primary btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-save"></i>
                        </span>
                        <span class="text">Simpan</span>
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
            title: 'Hapus Kategori?',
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
        $('#kategori').focus();
    });
});
</script>