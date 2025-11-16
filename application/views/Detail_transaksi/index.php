<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-file-invoice-dollar fa-2x text-primary mr-3"></i>
            <div>
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Detail Transaksi</h1>
                <p class="text-muted mb-0">Rincian lengkap transaksi pembayaran</p>
            </div>
        </div>
        <div class="d-none d-sm-inline-block">
            <span class="badge badge-primary badge-pill py-2 px-3">
                <i class="fas fa-list mr-1"></i> <?= count($detail_transaksi) ?> Item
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
        <!-- Total Items -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Items</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($detail_transaksi) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Quantity -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Quantity</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= array_sum(array_column($detail_transaksi, 'banyaknya')) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_column($detail_transaksi, 'total')), 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rata-rata per Item -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Rata-rata per Item</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php 
                                $totalItems = count($detail_transaksi);
                                $totalAmount = array_sum(array_column($detail_transaksi, 'total'));
                                $average = $totalItems > 0 ? $totalAmount / $totalItems : 0;
                                ?>
                                Rp <?= number_format($average, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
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
                <i class="fas fa-list-alt mr-2"></i>Detail Item Transaksi
            </h6>
            <div class="d-flex">
                <a href="<?= base_url('detail_transaksi/tampil_bukti_pembayaran/' . $transaksi); ?>" 
                   class="btn btn-light btn-icon-split shadow-sm" 
                   target="_blank"
                   data-toggle="tooltip" 
                   title="Cetak Struk Transaksi">
                    <span class="icon text-white-50">
                        <i class="fas fa-print"></i>
                    </span>
                    <span class="text">Cetak Struk</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gray-200">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="20%">Kategori & Item</th>
                            <th width="15%" class="text-center">Ukuran</th>
                            <th width="15%" class="text-right">Harga Satuan</th>
                            <th width="10%" class="text-center">Qty</th>
                            <th width="15%" class="text-right">Subtotal</th>
                            <th width="20%" class="text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($detail_transaksi)): ?>
                            <?php 
                            $i = 1; 
                            $total_keseluruhan = 0;
                            foreach ($detail_transaksi as $transaksi_item) : 
                                $subtotal = $transaksi_item['harga'] * $transaksi_item['banyaknya'];
                                $total_keseluruhan += $subtotal;
                            ?>
                                <tr class="animate__animated animate__fadeIn">
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-pill py-2 px-3"><?= $i++; ?></span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            <i class="fas fa-tag mr-2 text-primary"></i>
                                            <?= htmlspecialchars($transaksi_item['kategori']); ?>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <i class="fas fa-file-alt mr-1"></i>
                                            <?= htmlspecialchars($transaksi_item['uraian']); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php if(!empty($transaksi_item['ukuran'])): ?>
                                            <span class="badge badge-secondary badge-pill py-2 px-3">
                                                <?= htmlspecialchars($transaksi_item['ukuran']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right">
                                        <div class="font-weight-bold text-info">
                                            Rp <?= number_format($transaksi_item['harga'], 0, ',', '.'); ?>
                                        </div>
                                        <small class="text-muted">per item</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-pill py-2 px-3">
                                            <?= $transaksi_item['banyaknya']; ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="font-weight-bold text-success">
                                            Rp <?= number_format($subtotal, 0, ',', '.'); ?>
                                        </div>
                                        <small class="text-muted">
                                            <?= $transaksi_item['banyaknya']; ?> × Rp <?= number_format($transaksi_item['harga'], 0, ',', '.'); ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Tombol Info -->
                                            <button type="button" 
                                                    class="btn btn-info btn-sm rounded-left btn-detail-item"
                                                    data-toggle="tooltip" 
                                                    title="Lihat Detail Item"
                                                    data-item="<?= htmlspecialchars($transaksi_item['uraian']) ?>"
                                                    data-kategori="<?= htmlspecialchars($transaksi_item['kategori']) ?>"
                                                    data-ukuran="<?= htmlspecialchars($transaksi_item['ukuran']) ?>"
                                                    data-harga="Rp <?= number_format($transaksi_item['harga'], 0, ',', '.') ?>"
                                                    data-qty="<?= $transaksi_item['banyaknya'] ?>"
                                                    data-subtotal="Rp <?= number_format($subtotal, 0, ',', '.') ?>">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                            <!-- Tombol Copy -->
                                            <button type="button" 
                                                    class="btn btn-secondary btn-sm btn-copy-item"
                                                    data-toggle="tooltip" 
                                                    title="Salin Info Item"
                                                    data-item="<?= htmlspecialchars($transaksi_item['uraian']) ?>">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-shopping-cart fa-4x mb-3 text-gray-300"></i>
                                        <h5 class="font-weight-light">Tidak ada item transaksi</h5>
                                        <p class="mb-4">Detail transaksi tidak ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($detail_transaksi)): ?>
                    <tfoot class="bg-gray-200">
                        <tr>
                            <td colspan="5" class="text-right font-weight-bold">
                                <i class="fas fa-calculator mr-2"></i>Total Keseluruhan:
                            </td>
                            <td class="text-right font-weight-bold text-primary" style="font-size: 1.1rem;">
                                Rp <?= number_format($total_keseluruhan, 0, ',', '.'); ?>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-left-success shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="font-weight-bold text-success mb-1">
                                <i class="fas fa-bolt mr-2"></i>Quick Actions
                            </h6>
                            <p class="text-muted mb-0">Aksi cepat untuk transaksi ini</p>
                        </div>
                        <div class="btn-group">
                            <a href="<?= base_url('pembayaran'); ?>" class="btn btn-secondary btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="fas fa-arrow-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <a href="<?= base_url('detail_transaksi/tampil_bukti_pembayaran/' . $transaksi); ?>" 
                               class="btn btn-success btn-icon-split" 
                               target="_blank">
                                <span class="icon text-white-50">
                                    <i class="fas fa-print"></i>
                                </span>
                                <span class="text">Cetak Ulang</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

<!-- Modal Detail Item -->
<div class="modal fade" id="detailItemModal" tabindex="-1" role="dialog" aria-labelledby="detailItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-info">
                <h5 class="modal-title text-white" id="detailItemModalLabel">
                    <i class="fas fa-info-circle mr-2"></i>Detail Item
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="text-white" aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Nama Item</label>
                            <p class="text-muted" id="modalItemName">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Kategori</label>
                            <p class="text-muted" id="modalItemCategory">-</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Ukuran</label>
                            <p class="text-muted" id="modalItemSize">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Harga Satuan</label>
                            <p class="text-success font-weight-bold" id="modalItemPrice">-</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Quantity</label>
                            <p class="text-primary font-weight-bold" id="modalItemQty">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Subtotal</label>
                            <p class="text-success font-weight-bold" id="modalItemSubtotal">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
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

.border-left-success {
    border-left: 4px solid #1cc88a !important;
}

/* Modal styles */
.modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.modal-header.bg-gradient-info {
    background: linear-gradient(45deg, #36b9cc, #258391) !important;
    border-radius: 15px 15px 0 0;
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

    // Detail item modal
    $('.btn-detail-item').on('click', function() {
        const itemName = $(this).data('item');
        const itemCategory = $(this).data('kategori');
        const itemSize = $(this).data('ukuran');
        const itemPrice = $(this).data('harga');
        const itemQty = $(this).data('qty');
        const itemSubtotal = $(this).data('subtotal');

        $('#modalItemName').text(itemName);
        $('#modalItemCategory').text(itemCategory);
        $('#modalItemSize').text(itemSize || '-');
        $('#modalItemPrice').text(itemPrice);
        $('#modalItemQty').text(itemQty);
        $('#modalItemSubtotal').text(itemSubtotal);

        $('#detailItemModal').modal('show');
    });

    // Copy item info
    $('.btn-copy-item').on('click', function() {
        const itemName = $(this).data('item');
        
        // Copy to clipboard
        navigator.clipboard.writeText(itemName).then(function() {
            // Show success message
            const $btn = $(this);
            const originalHtml = $btn.html();
            
            $btn.html('<i class="fas fa-check"></i>');
            $btn.removeClass('btn-secondary').addClass('btn-success');
            
            setTimeout(function() {
                $btn.html(originalHtml);
                $btn.removeClass('btn-success').addClass('btn-secondary');
            }, 2000);
            
            // Show toast notification
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Item disalin ke clipboard',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }.bind(this));
    });

    // DataTable initialization
    $('#dataTable').DataTable({
        "language": {
            "search": "Cari item:",
            "lengthMenu": "Tampilkan _MENU_ item",
            "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ item",
            "infoEmpty": "Menampilkan 0 hingga 0 dari 0 item",
            "infoFiltered": "(disaring dari _MAX_ total item)",
            "zeroRecords": "Tidak ada item yang ditemukan",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        },
        "order": [[0, 'asc']],
        "pageLength": 25,
        "responsive": true,
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
    });
});
</script>