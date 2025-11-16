<div class="container-fluid">
    <!-- Flash Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show alert-floating" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-lg mr-3"></i>
                <div>
                    <h6 class="mb-0 font-weight-bold">Berhasil!</h6>
                    <span class="small"><?= $this->session->flashdata('success'); ?></span>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-floating" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg mr-3"></i>
                <div>
                    <h6 class="mb-0 font-weight-bold">Oops!</h6>
                    <span class="small"><?= $this->session->flashdata('error'); ?></span>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Header dengan Gradient -->
    <div class="header-gradient rounded-lg shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center p-4">
            <div>
                <h1 class="h3 mb-1 text-white font-weight-bold"><i class="fas fa-cash-register mr-2"></i>Kasir Digital</h1>
                <p class="mb-0 text-white-50">Sistem Point of Sale Modern</p>
            </div>
            <div class="text-right">
                <div class="text-white-50 small">Tanggal</div>
                <div class="text-white font-weight-bold"><?= date('d F Y') ?></div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Form Input -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3 border-0">
                    <h5 class="mb-0 font-weight-bold">
                        <i class="fas fa-barcode mr-2"></i>Scan Barcode / Input Manual
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Barcode Scanner Input -->
                    <div class="form-group mb-4">
                        <label for="barcodeInput" class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-qrcode mr-2"></i>Scan Barcode
                        </label>
                        <div class="input-group input-group-lg">
                            <input type="text" 
                                   class="form-control" 
                                   id="barcodeInput" 
                                   placeholder="Scan barcode atau ketik kode..."
                                   autocomplete="off"
                                   autofocus>
                            <div class="input-group-append">
                                <button class="btn btn-success" type="button" id="scanBtn">
                                    <i class="fas fa-camera mr-1"></i> Scan
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">Tekan Enter setelah scan atau input kode</small>
                    </div>

                    <div class="text-center my-4">
                        <span class="text-muted">ATAU</span>
                    </div>

                    <!-- Manual Input Form -->
                    <form action="<?= base_url('kasir/tambah'); ?>" method="post" id="formInputKasir">
                        <input type="hidden" id="id_jasa" name="id_jasa" required>
                        
                        <!-- Tanggal -->
                        <div class="form-group mb-4">
                            <label for="tanggal" class="font-weight-bold text-dark mb-2">
                                <i class="fas fa-calendar-alt mr-2"></i>Tanggal Transaksi
                            </label>
                            <input type="date" class="form-control form-control-lg border-left-3 border-primary" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required readonly>
                        </div>

                        <!-- Search Uraian -->
                        <div class="form-group">
                            <label for="searchUraian" class="font-weight-bold text-dark mb-2">
                                <i class="fas fa-search mr-2"></i>Cari Layanan / Produk
                            </label>
                            <div class="search-container">
                                <input type="text" class="form-control form-control-lg" id="searchUraian" name="searchUraian" placeholder="Ketik nama layanan atau produk..." autocomplete="off">
                                <div class="search-results" id="searchResults"></div>
                            </div>
                            <small class="form-text text-muted">Ketik minimal 1 karakter untuk mencari</small>
                        </div>

                        <!-- Info Produk Terpilih -->
                        <div class="selected-product card border-success mb-4" id="selectedProduct" style="display: none;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="font-weight-bold mb-1" id="selectedUraian"></h6>
                                        <small class="text-muted" id="selectedInfo"></small>
                                    </div>
                                    <span class="badge badge-success" id="selectedHarga"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Harga & Quantity -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harga" class="font-weight-bold text-dark mb-2">
                                        <i class="fas fa-tag mr-2"></i>Harga Satuan
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light border-right-0">Rp</span>
                                        </div>
                                        <input type="text" class="form-control border-left-0" id="harga" name="harga" required readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="banyaknya" class="font-weight-bold text-dark mb-2">
                                        <i class="fas fa-sort-amount-up mr-2"></i>Quantity
                                    </label>
                                    <div class="quantity-controls">
                                        <button type="button" class="quantity-btn" id="decreaseQty">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="form-control form-control-lg text-center quantity-input" 
                                               id="banyaknya" name="banyaknya" min="1" value="1" required>
                                        <button type="button" class="quantity-btn" id="increaseQty">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Preview -->
                        <div class="form-group">
                            <div class="price-breakdown" id="totalPreview" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Subtotal:</span>
                                    <span class="font-weight-bold text-success" id="previewSubtotal">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-success btn-lg btn-block mt-3 py-3 shadow-sm" id="submitBtn" disabled>
                            <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Struk Penjualan -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-gradient-info text-white py-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 font-weight-bold">
                            <i class="fas fa-receipt mr-2"></i>Keranjang Belanja
                            <span class="badge badge-light ml-2" id="cartCount"><?= count($kasir) ?></span>
                        </h5>
                        <?php if(!empty($kasir)): ?>
                        <div>
                            <button class="btn btn-light btn-sm shadow-sm mr-2" id="refreshCart">
                                <i class="fas fa-sync-alt mr-1"></i> Refresh
                            </button>
                            <button class="btn btn-warning btn-sm shadow-sm" data-toggle="modal" data-target="#inputStrukModal">
                                <i class="fas fa-credit-card mr-1"></i> Checkout
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="cartTable">
                        <?php if(!empty($kasir)): ?>
                        <div class="table-container">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 py-3">#</th>
                                        <th class="border-0 py-3">Item</th>
                                        <th class="border-0 py-3 text-center">Qty</th>
                                        <th class="border-0 py-3 text-right">Subtotal</th>
                                        <th class="border-0 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems">
                                    <?php $j = 1; ?>
                                    <?php foreach ($kasir as $ksr) : ?>
                                    <tr class="table-row-hover" id="row-<?= $ksr['id_kasir'] ?>">
                                        <td class="align-middle"><?= $j++; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-<?= $ksr['jenis_kategori'] == 'Barang' ? 'primary' : 'success'; ?> mr-2">
                                                    <?= $ksr['jenis_kategori'] == 'Barang' ? '📦' : '🔧' ?>
                                                </span>
                                                <div>
                                                    <div class="font-weight-bold text-dark"><?= $ksr['uraian']; ?></div>
                                                    <small class="text-muted"><?= $ksr['kategori']; ?> • <?= $ksr['ukuran']; ?></small>
                                                    <div class="small text-info">
                                                        Rp <?= number_format($ksr['harga'], 0, ',', '.'); ?> / item
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="quantity-control-inline">
                                                <button type="button" class="quantity-btn-sm decrease-qty" 
                                                        data-id="<?= $ksr['id_kasir'] ?>" 
                                                        data-price="<?= $ksr['harga'] ?>">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" 
                                                       class="form-control quantity-input-sm text-center" 
                                                       value="<?= $ksr['banyaknya'] ?>" 
                                                       min="1" 
                                                       data-id="<?= $ksr['id_kasir'] ?>"
                                                       data-price="<?= $ksr['harga'] ?>"
                                                       id="qty-<?= $ksr['id_kasir'] ?>">
                                                <button type="button" class="quantity-btn-sm increase-qty" 
                                                        data-id="<?= $ksr['id_kasir'] ?>" 
                                                        data-price="<?= $ksr['harga'] ?>">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="align-middle text-right">
                                            <span class="font-weight-bold text-success subtotal" id="subtotal-<?= $ksr['id_kasir'] ?>">
                                                Rp <?= number_format($ksr['jumlah'], 0, ',', '.'); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <a href="<?= base_url('kasir/hapus/' . $ksr['id_kasir']); ?>" 
                                               class="btn btn-outline-danger btn-sm rounded-circle delete-item" 
                                               data-id="<?= $ksr['id_kasir'] ?>"
                                               title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <div class="total-section bg-light rounded p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-dark">Total Belanja:</span>
                                    <span class="h4 mb-0 font-weight-bold text-primary" id="totalBelanjaDisplay">
                                        Rp <?= number_format($total_belanja, 0, ',', '.'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-shopping-cart fa-4x text-light mb-3"></i>
                            <h5 class="text-muted font-weight-normal">Keranjang Kosong</h5>
                            <p class="text-muted small">Scan barcode atau tambah item untuk memulai transaksi</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Input Struk -->
<div class="modal fade" id="inputStrukModal" tabindex="-1" role="dialog" aria-labelledby="inputStrukModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-success text-white">
                <h5 class="modal-title font-weight-bold" id="inputStrukModalLabel">
                    <i class="fas fa-credit-card mr-2"></i>Pembayaran
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('kasir/input_struk') ?>" method="post" id="paymentForm">
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Nomor Invoice</label>
                        <input type="text" name="invoice" class="form-control form-control-lg bg-light" value="<?= $invoice; ?>" readonly>
                    </div>
                    
                    <div class="payment-summary bg-light rounded p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Total Belanja:</span>
                            <span class="font-weight-bold" id="modalTotalBelanja">Rp <?= number_format($total_belanja, 0, ',', '.'); ?></span>
                        </div>
                        <input type="hidden" name="total_belanja" id="totalBelanja" value="<?= $total_belanja ?>">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Jumlah Bayar</label>
                        <div class="input-group input-group-lg">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0">Rp</span>
                            </div>
                            <input type="text" name="dibayar" id="dibayar" class="form-control border-left-0 rupiah-input" placeholder="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Kembalian</label>
                        <input type="text" name="kembalian" id="kembalian" class="form-control form-control-lg bg-light font-weight-bold text-success" readonly>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4" id="submitPayment">
                        <i class="fas fa-check mr-2"></i>Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

<style>
.header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    border-radius: 15px;
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.search-container {
    position: relative;
}

.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 0 0 10px 10px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.search-result-item {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
}

.search-result-item:hover,
.search-result-item.active {
    background-color: #f8f9fa;
    transform: translateX(2px);
}

.search-result-item:last-child {
    border-bottom: none;
}

.search-result-item .item-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.search-result-item .item-details {
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 4px;
}

.search-result-item .item-price {
    align-self: flex-end;
}

.search-results-info {
    padding: 8px 15px;
    background-color: #f8f9fa;
    font-size: 0.8rem;
    color: #666;
    border-top: 1px solid #e9ecef;
}

mark {
    background-color: #fff3cd;
    padding: 1px 3px;
    border-radius: 3px;
    font-weight: bold;
}

.selected-product {
    border-left: 4px solid #28a745 !important;
    animation: slideIn 0.3s ease;
}

.price-breakdown {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 15px;
    border-radius: 10px;
    border-left: 4px solid #28a745;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: center;
}

.quantity-btn {
    width: 45px;
    height: 45px;
    border: 2px solid #007bff;
    background: white;
    color: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: bold;
}

.quantity-btn:hover {
    background: #007bff;
    color: white;
    transform: scale(1.1);
}

.quantity-input {
    text-align: center;
    font-weight: bold;
    font-size: 1.1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    width: 80px;
}

.quantity-control-inline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.quantity-btn-sm {
    width: 30px;
    height: 30px;
    border: 1px solid #007bff;
    background: white;
    color: #007bff;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.8rem;
}

.quantity-btn-sm:hover {
    background: #007bff;
    color: white;
}

.quantity-input-sm {
    width: 60px;
    height: 30px;
    text-align: center;
    font-weight: bold;
    border: 1px solid #e9ecef;
    border-radius: 5px;
    font-size: 0.9rem;
    padding: 0 5px;
}

.total-highlight {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 10px;
}

.quantity-badge {
    display: inline-block;
    padding: 5px 12px;
    background: #007bff;
    color: white;
    border-radius: 20px;
    font-weight: bold;
    min-width: 40px;
}

.table-container {
    max-height: 400px;
    overflow-y: auto;
}

.table-row-hover:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.empty-state {
    opacity: 0.7;
}

.alert-floating {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.btn {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.badge {
    border-radius: 10px;
    padding: 6px 12px;
}

.total-section {
    border-left: 4px solid #007bff;
}

.modal-content {
    border-radius: 20px;
}

.payment-summary {
    border-left: 4px solid #28a745;
}

.input-group-text {
    border-radius: 10px 0 0 10px;
}

.form-control {
    border-radius: 10px;
}

.form-control-lg {
    border-radius: 12px;
}

.border-left-3 {
    border-left: 3px solid !important;
}

.border-primary {
    border-left-color: #007bff !important;
}

#barcodeInput:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.rupiah-input {
    text-align: right;
    font-weight: bold;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.total-updated {
    animation: pulse 0.5s ease;
}

/* SweetAlert Custom Position */
.swal2-container {
    z-index: 10000;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let searchTimeout;
    let allDataMaster = [];
    let currentProduct = null;

    // Load semua data master saat halaman dimuat
    function loadAllDataMaster() {
        $.ajax({
            url: "<?= base_url('kasir/getAllDataMaster') ?>",
            method: "GET",
            dataType: "json",
            success: function(data) {
                allDataMaster = data;
                console.log('Data loaded:', allDataMaster);
            },
            error: function(xhr, status, error) {
                console.log('Error loading data:', error);
            }
        });
    }

    loadAllDataMaster();

    // Barcode Scanner Functionality
    $('#barcodeInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            scanBarcode();
        }
    });

    $('#scanBtn').on('click', function() {
        scanBarcode();
    });

    function scanBarcode() {
        const barcode = $('#barcodeInput').val().trim();
        
        if (!barcode) {
            showAlert('error', 'Masukkan kode barcode terlebih dahulu');
            return;
        }
        
        $('#scanBtn').html('<i class="fas fa-spinner fa-spin mr-1"></i> Scanning...').prop('disabled', true);
        
        $.ajax({
            url: "<?= base_url('kasir/scan_barcode') ?>",
            method: "POST",
            data: { barcode: barcode },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Clear barcode input
                    $('#barcodeInput').val('');
                    
                    // Refresh cart
                    refreshCart();
                    
                    // Show success message
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Terjadi kesalahan saat scanning');
            },
            complete: function() {
                $('#scanBtn').html('<i class="fas fa-camera mr-1"></i> Scan').prop('disabled', false);
                $('#barcodeInput').focus();
            }
        });
    }

    // Calculate total function untuk form input
    function calculateTotal() {
        if (!currentProduct) return;
        
        const quantity = parseInt($('#banyaknya').val()) || 0;
        const harga = parseFloat(currentProduct.harga) || 0;
        const total = quantity * harga;
        
        // Update preview
        $('#previewSubtotal').text('Rp ' + total.toLocaleString('id-ID'));
        $('#totalPreview').show();
        
        // Enable/disable submit button
        $('#submitBtn').prop('disabled', quantity < 1);
    }

    // Select product from search results
    function selectProduct(product) {
        currentProduct = product;
        $('#searchUraian').val(product.uraian);
        $('#searchResults').hide();
        
        // Set hidden fields
        $('#id_jasa').val(product.id_jasa);
        $('#harga').val(product.harga);
        
        // Display selected product info
        $('#selectedUraian').text(product.uraian);
        $('#selectedInfo').text(`${product.kategori} • ${product.ukuran} • ${product.jenis}`);
        $('#selectedHarga').text(`Rp ${parseInt(product.harga).toLocaleString('id-ID')}`);
        $('#selectedProduct').show();
        
        // Show total preview
        $('#totalPreview').show();
        
        // Calculate initial total
        calculateTotal();
        
        // Focus on quantity field
        $('#banyaknya').focus().select();
    }

    // Event listener untuk quantity change di form input
    $('#banyaknya').on('input change', function() {
        calculateTotal();
    });

    // Tombol quantity controls di form input
    $('#increaseQty').on('click', function() {
        const currentVal = parseInt($('#banyaknya').val()) || 0;
        $('#banyaknya').val(currentVal + 1).trigger('change');
    });

    $('#decreaseQty').on('click', function() {
        const currentVal = parseInt($('#banyaknya').val()) || 0;
        if (currentVal > 1) {
            $('#banyaknya').val(currentVal - 1).trigger('change');
        }
    });

    // Prevent negative numbers
    $('#banyaknya').on('change', function() {
        const value = parseInt($(this).val()) || 0;
        if (value < 1) {
            $(this).val(1);
        }
        calculateTotal();
    });

    // Reset form
    function resetForm() {
        currentProduct = null;
        $('#selectedProduct').hide();
        $('#submitBtn').prop('disabled', true);
        $('#harga').val('');
        $('#totalPreview').hide();
        $('#id_jasa').val('');
        $('#banyaknya').val(1);
        $('#searchUraian').val('');
    }

    // Search functionality
    $('#searchUraian').on('input', function() {
        const searchTerm = $(this).val().toLowerCase().trim();
        const resultsContainer = $('#searchResults');
        
        clearTimeout(searchTimeout);
        
        if (searchTerm.length < 1) {
            resultsContainer.hide().empty();
            resetForm();
            return;
        }

        searchTimeout = setTimeout(function() {
            const filteredResults = allDataMaster.filter(item => {
                const searchFields = [
                    item.uraian.toLowerCase(),
                    item.kategori.toLowerCase(),
                    item.ukuran.toLowerCase(),
                    item.jenis.toLowerCase(),
                    item.display_text.toLowerCase()
                ];
                
                return searchFields.some(field => field.includes(searchTerm)) ||
                       searchTerm.split(' ').every(word => 
                           item.search_text.includes(word)
                       );
            });

            const sortedResults = filteredResults.sort((a, b) => {
                const aScore = calculateRelevanceScore(a, searchTerm);
                const bScore = calculateRelevanceScore(b, searchTerm);
                return bScore - aScore;
            });

            displaySearchResults(sortedResults, resultsContainer, searchTerm);
        }, 200);
    });

    // Fungsi untuk menghitung skor relevansi
    function calculateRelevanceScore(item, searchTerm) {
        let score = 0;
        const searchWords = searchTerm.split(' ');
        
        // Exact match di uraian
        if (item.uraian.toLowerCase() === searchTerm) {
            score += 100;
        }
        
        // Exact match di kategori
        if (item.kategori.toLowerCase() === searchTerm) {
            score += 80;
        }
        
        // Exact match di ukuran
        if (item.ukuran.toLowerCase() === searchTerm) {
            score += 60;
        }
        
        // Partial matches
        searchWords.forEach(word => {
            if (item.uraian.toLowerCase().includes(word)) score += 30;
            if (item.kategori.toLowerCase().includes(word)) score += 20;
            if (item.ukuran.toLowerCase().includes(word)) score += 15;
            if (item.jenis.toLowerCase().includes(word)) score += 10;
        });
        
        return score;
    }

    // Display search results dengan highlight
    function displaySearchResults(results, container, searchTerm) {
        container.empty();
        
        if (results.length === 0) {
            container.html(`
                <div class="search-result-item text-muted">
                    <i class="fas fa-search mr-2"></i>
                    Tidak ditemukan hasil untuk "<strong>${searchTerm}</strong>"
                </div>
            `).show();
            return;
        }

        results.slice(0, 15).forEach(item => {
            const resultItem = $('<div class="search-result-item"></div>');
            
            // Highlight search term dalam hasil
            const highlightedName = highlightText(item.display_text, searchTerm);
            const highlightedDetails = highlightText(
                `${item.kategori} • ${item.jenis} • Rp ${parseInt(item.harga).toLocaleString('id-ID')}`,
                searchTerm
            );
            
            resultItem.html(`
                <div class="item-name">${highlightedName}</div>
                <div class="item-details">${highlightedDetails}</div>
                <div class="item-price">
                    <span class="badge badge-success">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</span>
                </div>
            `);
            
            resultItem.on('click', function() {
                selectProduct(item);
            });
            
            resultItem.on('mouseenter', function() {
                $(this).addClass('active');
            }).on('mouseleave', function() {
                $(this).removeClass('active');
            });
            
            container.append(resultItem);
        });
        
        // Tambahkan info jumlah hasil
        const resultsInfo = $(`<div class="search-results-info">${results.length} hasil ditemukan</div>`);
        container.append(resultsInfo);
        
        container.show();
    }

    // Fungsi untuk highlight text
    function highlightText(text, searchTerm) {
        if (!searchTerm) return text;
        
        const searchWords = searchTerm.split(' ').filter(word => word.length > 0);
        let highlightedText = text;
        
        searchWords.forEach(word => {
            const regex = new RegExp(`(${word})`, 'gi');
            highlightedText = highlightedText.replace(regex, '<mark>$1</mark>');
        });
        
        return highlightedText;
    }

    // Hide search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-container').length) {
            $('#searchResults').hide();
        }
    });

    // Keyboard navigation for search results
    $('#searchUraian').on('keydown', function(e) {
        const results = $('#searchResults .search-result-item:not(.search-results-info)');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const activeResult = results.filter('.active');
            if (activeResult.length) {
                const next = activeResult.next();
                if (next.length) {
                    activeResult.removeClass('active');
                    next.addClass('active');
                    next[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            } else {
                results.first().addClass('active');
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            const activeResult = results.filter('.active');
            if (activeResult.length) {
                const prev = activeResult.prev();
                if (prev.length) {
                    activeResult.removeClass('active');
                    prev.addClass('active');
                    prev[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const active = results.filter('.active');
            if (active.length) {
                const productName = active.find('.item-name').text().replace(/<[^>]*>/g, '');
                const productData = allDataMaster.find(item => 
                    item.uraian === productName
                );
                if (productData) {
                    selectProduct(productData);
                }
            } else if (results.length === 1) {
                // Jika hanya ada 1 hasil, langsung pilih
                const productName = results.find('.item-name').text().replace(/<[^>]*>/g, '');
                const productData = allDataMaster.find(item => 
                    item.uraian === productName
                );
                if (productData) {
                    selectProduct(productData);
                }
            }
        } else if (e.key === 'Escape') {
            $('#searchResults').hide();
        }
    });

    // Clear search when escape pressed on empty field
    $('#searchUraian').on('keydown', function(e) {
        if (e.key === 'Escape' && $(this).val() === '') {
            resetForm();
        }
    });

    // Quantity controls di cart
    $(document).on('click', '.increase-qty', function() {
        const id = $(this).data('id');
        const input = $('#qty-' + id);
        const currentVal = parseInt(input.val()) || 0;
        input.val(currentVal + 1).trigger('change');
    });

    $(document).on('click', '.decrease-qty', function() {
        const id = $(this).data('id');
        const input = $('#qty-' + id);
        const currentVal = parseInt(input.val()) || 0;
        if (currentVal > 1) {
            input.val(currentVal - 1).trigger('change');
        }
    });

    $(document).on('change', '.quantity-input-sm', function() {
        const id = $(this).data('id');
        const quantity = $(this).val();
        
        if (quantity < 1) {
            $(this).val(1);
            return;
        }
        
        updateQuantity(id, quantity);
    });

    // Update quantity via AJAX - TANPA ALERT
    function updateQuantity(id, quantity) {
        $.ajax({
            url: "<?= base_url('kasir/update_quantity') ?>",
            method: "POST",
            data: {
                id_kasir: id,
                banyaknya: quantity
            },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Update subtotal display
                    $('#subtotal-' + id).text(response.subtotal_formatted);
                    
                    // Update total belanja
                    $('#totalBelanjaDisplay').text(response.total_belanja_formatted);
                    $('#totalBelanja').val(response.total_belanja);
                    $('#modalTotalBelanja').text(response.total_belanja_formatted);
                    
                    // HILANGKAN ALERT: showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                    // Refresh cart to get correct values
                    refreshCart();
                }
            },
            error: function() {
                showAlert('error', 'Terjadi kesalahan saat update quantity');
                refreshCart();
            }
        });
    }

    // Format Rupiah untuk input jumlah bayar
    function formatRupiahInput(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function formatToNumber(value) {
        return value.replace(/[^\d]/g, '');
    }

    // Format input jumlah bayar
    $('#dibayar').on('input', function() {
        let value = $(this).val();
        let numericValue = formatToNumber(value);
        
        if (numericValue) {
            $(this).val('Rp ' + formatRupiahInput(numericValue));
        } else {
            $(this).val('');
        }
        
        // Hitung kembalian
        calculateKembalian();
    });

    // Fungsi hitung kembalian
    function calculateKembalian() {
        let total = parseFloat($('#totalBelanja').val()) || 0;
        let dibayar = parseFloat(formatToNumber($('#dibayar').val())) || 0;
        let kembalian = dibayar - total;

        if (!isNaN(kembalian)) {
            if (kembalian >= 0) {
                $('#kembalian').val('Rp ' + kembalian.toLocaleString('id-ID'));
                $('#kembalian').removeClass('text-danger');
                $('#kembalian').addClass('text-success');
            } else {
                $('#kembalian').val('Rp 0');
                $('#kembalian').removeClass('text-success');
                $('#kembalian').addClass('text-danger');
            }
        }
    }

    // Refresh cart
$('#refreshCart').on('click', function() {
    refreshCart();
});

function refreshCart() {
    $.ajax({
        url: "<?= base_url('kasir/get_cart_data') ?>",
        method: "GET",
        dataType: "json",
        success: function(response) {
            // Replace seluruh konten cartTable
            $('#cartTable').html(response.cart_html);
            
            // Update total belanja di berbagai tempat
            $('#totalBelanjaDisplay').text(response.total_belanja_formatted);
            $('#totalBelanja').val(response.total_belanja);
            $('#modalTotalBelanja').text(response.total_belanja_formatted);
            $('#cartCount').text(response.cart_count || 0);
            
            // Update kembalian jika modal terbuka
            if ($('#inputStrukModal').hasClass('show')) {
                calculateKembalian();
            }
            
            // Show/hide checkout button berdasarkan apakah keranjang kosong
            if (response.cart_count > 0) {
                $('.card-header .btn').show();
            } else {
                $('.card-header .btn').hide();
            }
        },
        error: function() {
            showAlert('error', 'Gagal memuat data keranjang');
        }
    });
}

    // Delete item with confirmation
    $(document).on('click', '.delete-item', function(e) {
        e.preventDefault();
        const deleteUrl = $(this).attr('href');
        const itemId = $(this).data('id');
        
        if (confirm('Hapus item ini dari keranjang?')) {
            $.ajax({
                url: deleteUrl,
                method: "GET",
                success: function() {
                    refreshCart();
                    showAlert('success', 'Item berhasil dihapus');
                },
                error: function() {
                    showAlert('error', 'Gagal menghapus item');
                }
            });
        }
    });

    // Utility function to show alerts
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show alert-floating" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas ${icon} fa-lg mr-3"></i>
                    <div>
                        <h6 class="mb-0 font-weight-bold">${type === 'success' ? 'Berhasil!' : 'Error!'}</h6>
                        <span class="small">${message}</span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        
        // Remove existing alerts
        $('.alert-floating').remove();
        
        // Prepend new alert
        $('.container-fluid').prepend(alertHtml);
        
        // Auto dismiss after 3 seconds
        setTimeout(function() {
            $('.alert-floating').alert('close');
        }, 3000);
    }

    // Validasi form pembayaran
    $('#paymentForm').on('submit', function(e) {
        const dibayar = parseFloat(formatToNumber($('#dibayar').val()));
        const total = parseFloat($('#totalBelanja').val());
        
        if (dibayar < total) {
            e.preventDefault();
            showAlert('error', 'Jumlah pembayaran tidak boleh kurang dari total belanja!');
            $('#dibayar').focus();
            return false;
        }
        
        // Tampilkan loading
        $('#submitPayment').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);
        
        // Sweet Alert setelah transaksi berhasil
        setTimeout(function() {
            Swal.fire({
                icon: 'success',
                title: 'Transaksi Berhasil!',
                text: 'Transaksi telah selesai dan struk telah dicetak',
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                toast: true,
                background: '#28a745',
                color: 'white',
                iconColor: 'white'
            });
        }, 1000);
    });

    // Auto dismiss alerts setelah 5 detik
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);

    // Focus on barcode input when page loads
    $('#barcodeInput').focus();

    // Reset format ketika modal ditutup
    $('#inputStrukModal').on('hidden.bs.modal', function () {
        $('#dibayar').val('');
        $('#kembalian').val('');
    });
    
});
</script>