<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-cash-register fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Riwayat Pembayaran</h1>
                <p class="text-muted mb-0">Kelola dan pantau semua transaksi pembayaran</p>
            </div>
        </div>
        <div class="d-none d-sm-inline-block">
            <span class="badge badge-primary badge-pill py-2 px-3">
               <i class="fas fa-list mr-1"></i> <?= $total_transaksi ?> Transaksi
            </span>
        </div>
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
        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                              <i class="fas fa-list mr-1"></i> <?= $total_transaksi ?> Transaksi
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                 Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rata-rata Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Rata-rata Transaksi</div>
                          <div class="h5 mb-0 font-weight-bold text-gray-800">
    <?php 
    $rataRata = $total_transaksi > 0 ? $total_pendapatan / $total_transaksi : 0;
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

        <!-- Total Kembalian -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Kembalian</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($total_kembalian, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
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
                <i class="fas fa-history mr-2"></i>Riwayat Transaksi Pembayaran
            </h6>
            <div class="d-flex">
                <span class="badge badge-light badge-pill py-2 px-3 mr-2">
                    <i class="fas fa-filter mr-1"></i> Semua Transaksi
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="15%">Invoice</th>
                            <th width="15%" class="text-center">Tanggal</th>
                            <th width="15%" class="text-right">Total</th>
                            <th width="15%" class="text-right">Dibayar</th>
                            <th width="15%" class="text-right">Kembalian</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         
                    </tbody>
                </table>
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

/* Custom badge styles */
.badge-warning {
    background: linear-gradient(45deg, #f6c23e, #dda20a);
}

.badge-success {
    background: linear-gradient(45deg, #1cc88a, #13855c);
}

.badge-primary {
    background: linear-gradient(45deg, #4e73df, #2e59d9);
}

/* Status colors */
.text-success {
    color: #1cc88a !important;
}

.text-warning {
    color: #f6c23e !important;
}

.text-primary {
    color: #4e73df !important;
}

.smaller {
    font-size: 0.75rem;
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
        const invoice = $(this).closest('tr').find('td:nth-child(2)').text().trim();
        
        Swal.fire({
            title: 'Hapus Transaksi?',
            html: `Yakin ingin menghapus transaksi <b>${invoice}</b>?<br><small class="text-danger">Data yang dihapus tidak dapat dikembalikan!</small>`,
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
    // DataTable initialization dengan Server-side Processing
// DataTable initialization dengan Server-side Processing
$('#dataTable').DataTable({
    "processing": true,
    "serverSide": true,
    "ajax": {
        "url": "<?= base_url('pembayaran/get_pembayaran_ajax') ?>",
        "type": "GET"
    },
    "language": {
        "search": "Cari:",
        "lengthMenu": "Tampilkan _MENU_ transaksi",
        "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ transaksi",
        "infoEmpty": "Menampilkan 0 hingga 0 dari 0 transaksi",
        "infoFiltered": "(disaring dari _MAX_ total transaksi)",
        "zeroRecords": "Tidak ada transaksi yang ditemukan",
        "paginate": {
            "first": "Pertama",
            "last": "Terakhir",
            "next": "Berikutnya",
            "previous": "Sebelumnya"
        }
    },
    "order": [], // Nonaktifkan sorting default
    "pageLength": 25,
    "responsive": true
});

// Handle delete buttons yang di-load via AJAX
$(document).on('click', '.tombol-hapus', function(e) {
    e.preventDefault();
    const href = $(this).attr('href');
    const invoice = $(this).closest('tr').find('td:nth-child(2)').text().trim();
    
    Swal.fire({
        title: 'Hapus Transaksi?',
        html: `Yakin ingin menghapus transaksi <b>${invoice}</b>?<br><small class="text-danger">Data yang dihapus tidak dapat dikembalikan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = href;
        }
    });
});

  
});

// Format angka dengan separator
function formatNumber(num) {
    if (!num) return '0';
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Export functionality (jika diperlukan)
function exportToExcel() {
    Swal.fire({
        title: 'Ekspor Data',
        text: 'Apakah Anda ingin mengekspor data pembayaran ke Excel?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Ekspor',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect ke controller export
            window.location.href = '<?= base_url('pembayaran/export_excel') ?>';
        }
    });
}
</script>