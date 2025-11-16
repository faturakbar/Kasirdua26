<!-- Begin Page Content -->
<div class="container-fluid">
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
    <!-- End Alerts -->

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-money-bill-wave fa-2x text-danger mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Pengeluaran</h1>
                <p class="text-muted mb-0">Kelola dan pantau semua pengeluaran toko</p>
            </div>
        </div>
        <div class="d-none d-sm-inline-block">
            <span class="badge badge-danger badge-pill py-2 px-3">
                <i class="fas fa-list mr-1"></i> <?= count($pengeluaran) ?> Data
            </span>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <!-- Total Pengeluaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pengeluaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $totalPengeluaran = array_sum(array_column($pengeluaran, 'jumlah'));
                                ?>
                                Rp <?= number_format($totalPengeluaran, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rata-rata Pengeluaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Rata-rata per Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $rataRata = count($pengeluaran) > 0 ? $totalPengeluaran / count($pengeluaran) : 0;
                                ?>
                                Rp <?= number_format($rataRata, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($pengeluaran) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengeluaran Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $bulanIni = 0;
                                foreach ($pengeluaran as $pgl) {
                                    if (date('Y-m', strtotime($pgl['tanggal'])) == date('Y-m')) {
                                        $bulanIni += $pgl['jumlah'];
                                    }
                                }
                                ?>
                                Rp <?= number_format($bulanIni, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-gradient-danger">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-history mr-2"></i>Riwayat Pengeluaran
            </h6>
            <div class="d-flex">
                <span class="badge badge-light badge-pill py-2 px-3 mr-2">
                    <i class="fas fa-filter mr-1"></i> Semua Data
                </span>
                <!-- Tombol Tambah Data (trigger modal) -->
                <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#tambahModal">
                    <i class="fas fa-plus mr-1"></i> Tambah Data
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="15%" class="text-center">Tanggal</th>
                            <th width="25%">Keterangan</th>
                            <th width="15%" class="text-right">Jumlah</th>
                            <th width="20%" class="text-center">Jenis Pengeluaran</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pengeluaran)): ?>
                            <?php $i = 1; foreach ($pengeluaran as $pgl) : ?>
                                <tr class="animate__animated animate__fadeIn">
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-pill py-2 px-3"><?= $i++; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="text-dark font-weight-bold">
                                            <?= date('d', strtotime($pgl['tanggal'])); ?>
                                        </div>
                                        <div class="text-muted small">
                                            <?= date('M Y', strtotime($pgl['tanggal'])); ?>
                                        </div>
                                        <div class="text-muted smaller">
                                            <?= date('H:i', strtotime($pgl['tanggal'])); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <i class="fas fa-sticky-note mr-2 text-info"></i>
                                            <?= $pgl['keterangan']; ?>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <div class="font-weight-bold text-danger">
                                            <i class="fas fa-arrow-down mr-1"></i>
                                            Rp <?= number_format($pgl['jumlah'], 0, ',', '.'); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        $badge_class = [
                                            'Operasional' => 'primary',
                                            'Pembelian Barang' => 'success',
                                            'Gaji Karyawan' => 'warning',
                                            'Pemeliharaan' => 'info',
                                            'Lainnya' => 'secondary'
                                        ];
                                        $jenis = $pgl['jenis_pengeluaran'];
                                        $class = isset($badge_class[$jenis]) ? $badge_class[$jenis] : 'secondary';
                                        ?>
                                        <span class="badge badge-<?= $class ?> badge-pill py-2">
                                            <i class="fas fa-tag mr-1"></i><?= $jenis; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Tombol Edit -->
                                            <button type="button" class="btn btn-warning btn-sm rounded-left" 
                                                    data-toggle="tooltip" title="Edit Data"
                                                    onclick="editPengeluaran(<?= $pgl['id_pengeluaran'] ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <!-- Tombol Hapus -->
                                            <a href="<?= base_url('pengeluaran/hapus/') . $pgl['id_pengeluaran']; ?>" 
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
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-money-bill-wave fa-4x mb-3 text-gray-300"></i>
                                        <h5 class="font-weight-light">Belum ada data pengeluaran</h5>
                                        <p class="mb-4">Data pengeluaran akan muncul di sini</p>
                                        <button type="button" class="btn btn-danger btn-lg shadow" data-toggle="modal" data-target="#tambahModal">
                                            <i class="fas fa-plus-circle mr-2"></i>Tambah Pengeluaran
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
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('pengeluaran/tambah') ?>" method="post">
            <div class="modal-content">
                <div class="modal-header bg-gradient-danger">
                    <h5 class="modal-title text-white" id="tambahModalLabel">
                        <i class="fas fa-plus-circle mr-2"></i>Tambah Data Pengeluaran
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal" class="font-weight-bold text-dark">Tanggal</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-calendar-alt text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="date" name="tanggal" id="tanggal" class="form-control border-left-0" required value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jenis_pengeluaran" class="font-weight-bold text-dark">Jenis Pengeluaran</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-tag text-primary"></i>
                                        </span>
                                    </div>
                                    <select name="jenis_pengeluaran" id="jenis_pengeluaran" class="form-control border-left-0" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="Operasional">Operasional</option>
                                        <option value="Pembelian Barang">Pembelian Barang</option>
                                        <option value="Gaji Karyawan">Gaji Karyawan</option>
                                        <option value="Pemeliharaan">Pemeliharaan</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan" class="font-weight-bold text-dark">Keterangan</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0">
                                    <i class="fas fa-sticky-note text-primary"></i>
                                </span>
                            </div>
                            <input type="text" name="keterangan" id="keterangan" class="form-control border-left-0" placeholder="Masukkan keterangan pengeluaran..." required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="jumlah" class="font-weight-bold text-dark">Jumlah Pengeluaran</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0">
                                    <i class="fas fa-money-bill-wave text-primary"></i>
                                </span>
                            </div>
                            <input type="number" name="jumlah" id="jumlah" class="form-control border-left-0" min="0" placeholder="0" required>
                            <div class="input-group-append">
                                <span class="input-group-text bg-light border-left-0">Rp</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-save mr-1"></i>Simpan Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- End Modal -->

</div>
<!-- End of Main Content -->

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

.card-header.bg-gradient-danger {
    background: linear-gradient(45deg, #e74a3b, #be2617) !important;
    border-radius: 15px 15px 0 0 !important;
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

/* Input group styling */
.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #d1d3e2;
}

.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

/* Modal styling */
.modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-radius: 15px 15px 0 0;
}

.smaller {
    font-size: 0.75rem;
}

/* Custom badge colors */
.badge-primary {
    background: linear-gradient(45deg, #4e73df, #2e59d9);
}

.badge-success {
    background: linear-gradient(45deg, #1cc88a, #13855c);
}

.badge-warning {
    background: linear-gradient(45deg, #f6c23e, #dda20a);
}

.badge-info {
    background: linear-gradient(45deg, #36b9cc, #258391);
}

.badge-secondary {
    background: linear-gradient(45deg, #858796, #6c757d);
}

.badge-danger {
    background: linear-gradient(45deg, #e74a3b, #be2617);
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
        const keterangan = $(this).closest('tr').find('td:nth-child(3)').text().trim();
        const jumlah = $(this).closest('tr').find('td:nth-child(4)').text().trim();
        
        Swal.fire({
            title: 'Hapus Data Pengeluaran?',
            html: `Yakin ingin menghapus pengeluaran:<br>
                  <b>${keterangan}</b><br>
                  <span class="text-danger">${jumlah}</span><br>
                  <small class="text-danger">Data yang dihapus tidak dapat dikembalikan!</small>`,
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

    // DataTable initialization
    $('#dataTable').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
            "infoEmpty": "Menampilkan 0 hingga 0 dari 0 data",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "zeroRecords": "Tidak ada data yang ditemukan",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        },
        "pageLength": 25,
        "responsive": true
    });

    // Format input jumlah dengan separator
    $('#jumlah').on('input', function() {
        let value = $(this).val().replace(/\./g, '');
        if (value) {
            $(this).val(parseInt(value).toLocaleString('id-ID'));
        }
    });
});

// Function untuk edit data
function editPengeluaran(id) {
    window.location.href = '<?= base_url('pengeluaran/edit/') ?>' + id;
}
</script>