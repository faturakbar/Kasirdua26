<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-money-bill-wave fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><?= $title ?></h1>
                <p class="text-muted mb-0">Kelola hutang pribadi dengan mudah</p>
            </div>
        </div>
        <a href="<?= base_url('hutang_pribadi/tambah') ?>" class="d-none d-sm-inline-block btn btn-primary btn-icon-split shadow-lg">
            <span class="icon text-white-50">
                <i class="fas fa-plus-circle"></i>
            </span>
            <span class="text">Tambah Hutang</span>
        </a>
    </div>

    <!-- Alert Messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle fa-2x mr-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Berhasil!</h5>
                <?= $this->session->flashdata('success') ?>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Perhatian!</h5>
                <?= $this->session->flashdata('error') ?>
            </div>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Hutang -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Hutang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($hutang_pribadi, 'jumlah')), 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hutang Aktif -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Belum Lunas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($hutang_pribadi, function($h) { return $h->status == 'belum_lunas'; })) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hutang Lunas -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Sudah Lunas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count(array_filter($hutang_pribadi, function($h) { return $h->status == 'lunas'; })) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisa Hutang -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Sisa Hutang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_map(function($h) { 
                                    return ($h->status == 'belum_lunas') ? ($h->jumlah - $h->jumlah_bayar) : 0; 
                                }, $hutang_pribadi)), 0, ',', '.') ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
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
                <i class="fas fa-list-alt mr-2"></i>Daftar Hutang Pribadi
            </h6>
            <div class="d-flex">
                <span class="badge badge-light badge-pill py-2 px-3 mr-2">
                    <i class="fas fa-list mr-1"></i> <?= count($hutang_pribadi) ?> Data
                </span>
                <a href="<?= base_url('hutang_pribadi/tambah') ?>" class="btn btn-light btn-sm d-sm-none">
                    <i class="fas fa-plus"></i>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th>Pemberi Hutang</th>
                            <th class="text-right">Total Hutang</th>
                            <th class="text-right">Dibayar</th>
                            <th class="text-right">Sisa</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($hutang_pribadi)): ?>
                            <?php $no = 1; foreach($hutang_pribadi as $h): ?>
                            <?php 
                                $sisa_hutang = $h->jumlah - $h->jumlah_bayar;
                                $progress = $h->jumlah > 0 ? ($h->jumlah_bayar / $h->jumlah) * 100 : 0;
                                $status_class = $h->status == 'lunas' ? 'success' : ($sisa_hutang > 0 ? 'warning' : 'secondary');
                                $status_text = $h->status == 'lunas' ? 'LUNAS' : 'BELUM LUNAS';
                                $status_icon = $h->status == 'lunas' ? 'fa-check-circle' : 'fa-clock';
                            ?>
                            <tr class="animate__animated animate__fadeIn">
                                <td class="text-center">
                                    <span class="badge badge-primary badge-pill py-2 px-3"><?= $no ?></span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark">
                                        <i class="fas fa-user mr-2 text-primary"></i>
                                        <?= htmlspecialchars($h->nama_pemberi) ?>
                                    </div>
                                    <?php if(!empty($h->keterangan)): ?>
                                    <small class="text-muted"><?= htmlspecialchars($h->keterangan) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right font-weight-bold text-primary">
                                    Rp <?= number_format($h->jumlah, 0, ',', '.') ?>
                                </td>
                                <td class="text-right">
                                    <div class="text-success">Rp <?= number_format($h->jumlah_bayar, 0, ',', '.') ?></div>
                                    <?php if($h->status == 'belum_lunas'): ?>
                                    <div class="progress mt-1" style="height: 5px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?= $progress ?>%" 
                                             aria-valuenow="<?= $progress ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted"><?= round($progress) ?>% terbayar</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <?php if($h->status == 'lunas'): ?>
                                        <span class="badge badge-success badge-pill py-2 px-3">
                                            <i class="fas fa-check mr-1"></i>LUNAS
                                        </span>
                                    <?php else: ?>
                                        <div class="font-weight-bold text-warning">
                                            Rp <?= number_format($sisa_hutang, 0, ',', '.') ?>
                                        </div>
                                        <small class="text-muted">menunggu pembayaran</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="text-dark"><?= date('d/m/Y', strtotime($h->tanggal_hutang)) ?></div>
                                    <?php if($h->tanggal_bayar): ?>
                                    <small class="text-muted">Lunas: <?= date('d/m/Y', strtotime($h->tanggal_bayar)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $status_class ?> badge-pill py-2">
                                        <i class="fas <?= $status_icon ?> mr-1"></i><?= $status_text ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <?php if($h->status == 'belum_lunas'): ?>
                                        <a href="<?= base_url('hutang_pribadi/bayar/'.$h->id) ?>" 
                                           class="btn btn-success btn-sm rounded-left" 
                                           data-toggle="tooltip" 
                                           title="Bayar Hutang">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                        <?php else: ?>
                                        <button class="btn btn-outline-success btn-sm rounded-left" disabled
                                                data-toggle="tooltip" 
                                                title="Hutang sudah lunas">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?= base_url('hutang_pribadi/edit/'.$h->id) ?>" 
                                           class="btn btn-warning btn-sm" 
                                           data-toggle="tooltip" 
                                           title="Edit Hutang">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" 
                                           class="btn btn-danger btn-sm rounded-right" 
                                           onclick="confirmDelete(<?= $h->id ?>, '<?= htmlspecialchars($h->nama_pemberi) ?>')"
                                           data-toggle="tooltip" 
                                           title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php $no++; endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-money-bill-wave fa-4x mb-3 text-gray-300"></i>
                                        <h5 class="font-weight-light">Tidak ada data hutang</h5>
                                        <p class="mb-4">Belum ada hutang pribadi yang tercatat</p>
                                        <a href="<?= base_url('hutang_pribadi/tambah') ?>" class="btn btn-primary btn-lg shadow">
                                            <i class="fas fa-plus-circle mr-2"></i>Tambah Hutang Pertama
                                        </a>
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

.progress {
    border-radius: 10px;
    background-color: #eaecf4;
}

.progress-bar {
    border-radius: 10px;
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

/* Custom badge styles */
.badge-warning {
    background: linear-gradient(45deg, #f6c23e, #dda20a);
}

.badge-success {
    background: linear-gradient(45deg, #1cc88a, #13855c);
}

/* Icon styles */
.fa-user {
    color: #4e73df;
}

.fa-money-bill-wave {
    color: #1cc88a;
}
</style>

<script>
// Initialize tooltips
$(document).ready(function() {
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
});

// Fungsi konfirmasi hapus dengan SweetAlert
function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Hapus Data Hutang?',
        html: `Yakin ingin menghapus data hutang <b>${nama}</b>?`,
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
            window.location.href = '<?= base_url('hutang_pribadi/hapus/') ?>' + id;
        }
    });
}
</script>