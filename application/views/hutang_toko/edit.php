<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Piutang Pelanggan</h6>
        </div>
        <div class="card-body">
            <form id="formHutang" action="<?= base_url('hutang_toko/update/'.$hutang->id) ?>" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_pelanggan">Nama Pelanggan *</label>
                            <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required
                                   value="<?= htmlspecialchars($hutang->nama_pelanggan) ?>"
                                   placeholder="Masukkan nama pelanggan">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal_pinjam">Tanggal Piutang *</label>
                            <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" required
                                   value="<?= $hutang->tanggal_pinjam ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="2"
                              placeholder="Keterangan tambahan (opsional)"><?= htmlspecialchars($hutang->keterangan) ?></textarea>
                </div>

                <!-- Form Pencarian dan Input Item -->
                <div class="card border-left-primary shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tambah Item ke Keranjang</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search_item">Cari Item</label>
                                    <input type="text" class="form-control" id="search_item" 
                                           placeholder="Ketik nama item, kategori, atau ukuran...">
                                    <div id="search_results" class="mt-2" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; border-radius: 4px; display: none;"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="quantity">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" value="1" min="1">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="harga_satuan">Harga Satuan</label>
                                    <input type="number" class="form-control" id="harga_satuan" placeholder="Harga">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="ukuran_item">Ukuran</label>
                                    <input type="text" class="form-control" id="ukuran_item" placeholder="Ukuran">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" id="btnTambahItem" disabled>
                            <i class="fas fa-plus mr-2"></i>Tambah ke Keranjang
                        </button>
                    </div>
                </div>

                <!-- Keranjang Items -->
                <div class="card border-left-success shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Keranjang Items</h6>
                        <span class="badge badge-primary badge-pill" id="totalItems">0 items</span>
                    </div>
                    <div class="card-body">
                        <div id="keranjangKosong" class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Keranjang masih kosong. Tambahkan item terlebih dahulu.</p>
                        </div>
                        <div id="keranjangItems" class="table-responsive" style="display: none;">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="18%">Nama Item</th>
                                        <th width="12%">Kategori</th>
                                        <th width="10%">Ukuran</th>
                                        <th width="10%">Jenis</th>
                                        <th width="8%" class="text-center">Qty</th>
                                        <th width="12%" class="text-right">Harga Satuan</th>
                                        <th width="12%" class="text-right">Subtotal</th>
                                        <th width="13%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="keranjangBody">
                                    <!-- Items akan ditambahkan di sini -->
                                </tbody>
                                <tfoot class="bg-gray-200">
                                    <tr>
                                        <td colspan="7" class="text-right font-weight-bold">Total Piutang:</td>
                                        <td class="text-right font-weight-bold text-primary" id="totalPiutang">
                                            Rp 0
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="keranjang_data" id="keranjangData">

                <div class="form-group">
                    <button type="submit" class="btn btn-success" id="btnSimpan" disabled>
                        <i class="fas fa-save mr-2"></i>Update Piutang
                    </button>
                    <a href="<?= base_url('hutang_toko') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.keranjang-item {
    transition: all 0.3s ease;
}

.keranjang-item:hover {
    background-color: #f8f9fa;
}

.editable-field {
    border: 1px dashed #ccc;
    padding: 4px 8px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    width: 100%;
}

.editable-field:hover {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.editable-field:focus {
    outline: none;
    border: 1px solid #007bff;
    background-color: white;
}

.search-result-item {
    cursor: pointer;
    padding: 10px;
    border-bottom: 1px solid #eee;
    transition: all 0.3s ease;
}

.search-result-item:hover {
    background-color: #f8f9fa;
}

.search-result-item.active {
    background-color: #e3f2fd;
    border-left: 3px solid #2196f3;
}

.quantity-input, .harga-input, .ukuran-input {
    width: 100%;
    text-align: center;
}

.harga-item {
    font-weight: 600;
    color: #28a745;
}

.subtotal-item {
    font-weight: 700;
    color: #dc3545;
}

.item-details {
    font-size: 0.85rem;
    color: #6c757d;
}

.item-name {
    font-weight: 600;
    color: #343a40;
}

.editable-ukuran {
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.editable-ukuran:hover {
    background-color: #f8f9ff;
    border: 1px dashed #007bff;
}

.btn-action {
    margin: 1px;
    padding: 4px 8px;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 2px;
}
</style>

<script>
// Inisialisasi keranjang dengan data existing
let keranjang = <?= json_encode(array_map(function($item) {
    return [
        'id' => $item->id_jasa . '_' . time() . '_' . uniqid(),
        'original_id' => $item->id_jasa,
        'nama' => $item->nama_item,
        'kategori' => $item->kategori,
        'ukuran' => $item->ukuran,
        'jenis' => $item->jenis,
        'harga' => (int)$item->harga_satuan,
        'qty' => (int)$item->quantity,
        'subtotal' => (int)$item->subtotal
    ];
}, $hutang_items)) ?>;

let selectedItem = null;

// Inisialisasi
$(document).ready(function() {
    updateKeranjangView();
    console.log('Edit Hutang Toko JS Loaded');
    console.log('Initial keranjang:', keranjang);
});

// Pencarian autocomplete
$('#search_item').on('input', function() {
    const searchTerm = $(this).val().trim();
    const searchResults = $('#search_results');
    
    console.log('Search term:', searchTerm);
    
    if (searchTerm.length < 2) {
        searchResults.hide().html('');
        $('#btnTambahItem').prop('disabled', true);
        selectedItem = null;
        return;
    }
    
    // Show loading
    searchResults.show().html('<div class="text-center p-2"><i class="fas fa-spinner fa-spin"></i> Mencari...</div>');
    
    // Debounce untuk mengurangi request
    clearTimeout($(this).data('timeout'));
    $(this).data('timeout', setTimeout(function() {
        performSearch(searchTerm);
    }, 300));
});

// Fungsi pencarian terpisah
function performSearch(searchTerm) {
    $.ajax({
        url: '<?= base_url('hutang_toko/search_autocomplete') ?>',
        type: 'GET',
        data: { term: searchTerm },
        dataType: 'json',
        success: function(data) {
            console.log('Search results:', data);
            displaySearchResults(data);
        },
        error: function(xhr, status, error) {
            console.error('Search error:', error);
            $('#search_results').html('<div class="text-danger p-2">Error saat mencari data</div>');
        }
    });
}

// Menampilkan hasil pencarian
function displaySearchResults(data) {
    const searchResults = $('#search_results');
    
    if (data.length === 0) {
        searchResults.html('<div class="text-muted p-3 text-center">Tidak ada hasil ditemukan</div>').show();
        $('#btnTambahItem').prop('disabled', true);
        selectedItem = null;
        return;
    }
    
    let resultsHtml = '';
    data.forEach(function(item, index) {
        const isActive = index === 0 ? 'active' : '';
        resultsHtml += `
            <div class="search-result-item ${isActive}" 
                 data-item='${JSON.stringify(item).replace(/'/g, "&apos;")}'
                 onclick="selectSearchItem(this)">
                <div class="font-weight-bold">${item.uraian}</div>
                <div class="text-muted small">
                    ${item.kategori} • ${item.ukuran} • ${item.jenis} • Rp ${formatRupiah(item.harga)}
                </div>
            </div>
        `;
    });
    
    searchResults.html(resultsHtml).show();
    
    // Set item pertama sebagai selected secara default
    if (data.length > 0) {
        const firstItem = $('.search-result-item').first();
        selectedItem = firstItem.data('item');
        $('#btnTambahItem').prop('disabled', false);
        // Auto-fill harga dan ukuran dari item yang dipilih
        $('#harga_satuan').val(selectedItem.harga);
        $('#ukuran_item').val(selectedItem.ukuran);
    }
}

// Pilih item dari hasil pencarian
function selectSearchItem(element) {
    $('.search-result-item').removeClass('active');
    $(element).addClass('active');
    
    selectedItem = $(element).data('item');
    $('#search_item').val(selectedItem.uraian);
    $('#search_results').hide();
    $('#btnTambahItem').prop('disabled', false);
    // Auto-fill harga dan ukuran dari item yang dipilih
    $('#harga_satuan').val(selectedItem.harga);
    $('#ukuran_item').val(selectedItem.ukuran);
    
    console.log('Selected item:', selectedItem);
}

// Navigasi dengan keyboard
$('#search_item').on('keydown', function(e) {
    const searchResults = $('#search_results');
    const results = $('.search-result-item');
    
    if (!searchResults.is(':visible') || results.length === 0) {
        return;
    }
    
    const active = $('.search-result-item.active');
    
    if (e.key === 'ArrowDown') {
        e.preventDefault();
        let next = active.next('.search-result-item');
        if (next.length === 0) next = results.first();
        active.removeClass('active');
        next.addClass('active');
        selectedItem = next.data('item');
        $('#harga_satuan').val(selectedItem.harga);
        $('#ukuran_item').val(selectedItem.ukuran);
        scrollToElement(next);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        let prev = active.prev('.search-result-item');
        if (prev.length === 0) prev = results.last();
        active.removeClass('active');
        prev.addClass('active');
        selectedItem = prev.data('item');
        $('#harga_satuan').val(selectedItem.harga);
        $('#ukuran_item').val(selectedItem.ukuran);
        scrollToElement(prev);
    } else if (e.key === 'Enter') {
        e.preventDefault();
        if (selectedItem) {
            $('#search_item').val(selectedItem.uraian);
            $('#search_results').hide();
            $('#btnTambahItem').prop('disabled', false);
            $('#harga_satuan').val(selectedItem.harga);
            $('#ukuran_item').val(selectedItem.ukuran);
        }
    } else if (e.key === 'Escape') {
        searchResults.hide();
    }
});

// Scroll ke element yang aktif
function scrollToElement(element) {
    const container = $('#search_results');
    const elementTop = $(element).position().top;
    const containerScrollTop = container.scrollTop();
    
    if (elementTop < 0) {
        container.scrollTop(containerScrollTop + elementTop);
    } else if (elementTop + $(element).outerHeight() > container.outerHeight()) {
        container.scrollTop(containerScrollTop + (elementTop + $(element).outerHeight() - container.outerHeight()));
    }
}

// Tambah item ke keranjang
$('#btnTambahItem').click(function() {
    if (!selectedItem) {
        showAlert('warning', 'Peringatan', 'Silakan pilih item terlebih dahulu!');
        return;
    }
    
    const quantity = parseInt($('#quantity').val()) || 1;
    const hargaInput = $('#harga_satuan').val();
    const ukuranInput = $('#ukuran_item').val().trim();
    
    if (quantity < 1) {
        showAlert('warning', 'Peringatan', 'Quantity harus minimal 1!');
        return;
    }
    
    if (!hargaInput || hargaInput < 0) {
        showAlert('warning', 'Peringatan', 'Harga satuan harus diisi dengan nilai yang valid!');
        return;
    }
    
    if (!ukuranInput) {
        showAlert('warning', 'Peringatan', 'Ukuran harus diisi!');
        return;
    }
    
    const harga = parseInt(hargaInput);
    const subtotal = harga * quantity;
    
    // Buat item unik dengan timestamp untuk memungkinkan item sama
    const itemId = selectedItem.id + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    
    const item = {
        id: itemId,
        original_id: selectedItem.id,
        nama: selectedItem.uraian,
        kategori: selectedItem.kategori,
        ukuran: ukuranInput,
        jenis: selectedItem.jenis,
        harga: harga,
        qty: quantity,
        subtotal: subtotal
    };
    
    keranjang.push(item);
    updateKeranjangView();
    
    // Reset form
    resetSearchForm();
    
    // Tampilkan notifikasi sukses
    showAlert('success', 'Item Ditambahkan', 'Item berhasil ditambahkan ke keranjang', 1500);
});

// Reset form pencarian
function resetSearchForm() {
    $('#search_item').val('');
    $('#quantity').val(1);
    $('#harga_satuan').val('');
    $('#ukuran_item').val('');
    $('#search_results').hide().html('');
    selectedItem = null;
    $('#btnTambahItem').prop('disabled', true);
}

// Fungsi alert helper
function showAlert(icon, title, text, timer = null) {
    const alertConfig = {
        icon: icon,
        title: title,
        text: text,
        timer: timer,
        showConfirmButton: !timer
    };
    
    Swal.fire(alertConfig);
}

// Update quantity item
$(document).on('change', '.item-quantity', function() {
    const index = $(this).data('index');
    const newQty = parseInt($(this).val()) || 1;
    
    if (newQty < 1) {
        showAlert('warning', 'Peringatan', 'Quantity harus minimal 1!');
        $(this).val(1);
        return;
    }
    
    keranjang[index].qty = newQty;
    keranjang[index].subtotal = keranjang[index].harga * newQty;
    
    updateKeranjangView();
});

// Update harga item
$(document).on('change', '.item-harga', function() {
    const index = $(this).data('index');
    const newHarga = parseInt($(this).val()) || 0;
    
    if (newHarga < 0) {
        showAlert('warning', 'Peringatan', 'Harga tidak boleh negatif!');
        $(this).val(keranjang[index].harga);
        return;
    }
    
    keranjang[index].harga = newHarga;
    keranjang[index].subtotal = newHarga * keranjang[index].qty;
    
    updateKeranjangView();
});

// Edit nama item (inline editing)
$(document).on('click', '.editable-nama', function() {
    const index = $(this).data('index');
    const currentNama = keranjang[index].nama;
    
    $(this).html(`
        <input type="text" class="form-control form-control-sm" 
               value="${currentNama}" 
               onblur="updateNamaItem(${index}, this.value)"
               onkeypress="if(event.keyCode===13) this.blur()"
               autofocus>
    `).find('input').focus();
});

// Fungsi update nama item
function updateNamaItem(index, newNama) {
    if (newNama.trim() === '') {
        showAlert('warning', 'Peringatan', 'Nama item tidak boleh kosong!');
        updateKeranjangView();
        return;
    }
    
    keranjang[index].nama = newNama.trim();
    updateKeranjangView();
}

// Edit ukuran item (inline editing)
$(document).on('click', '.editable-ukuran', function() {
    const index = $(this).data('index');
    const currentUkuran = keranjang[index].ukuran;
    
    $(this).html(`
        <input type="text" class="form-control form-control-sm ukuran-input" 
               value="${currentUkuran}" 
               onblur="updateUkuranItem(${index}, this.value)"
               onkeypress="if(event.keyCode===13) this.blur()"
               autofocus>
    `).find('input').focus();
});

// Fungsi update ukuran item
function updateUkuranItem(index, newUkuran) {
    if (newUkuran.trim() === '') {
        showAlert('warning', 'Peringatan', 'Ukuran item tidak boleh kosong!');
        updateKeranjangView();
        return;
    }
    
    keranjang[index].ukuran = newUkuran.trim();
    updateKeranjangView();
}

// Edit kategori item (inline editing)
$(document).on('click', '.editable-kategori', function() {
    const index = $(this).data('index');
    const currentKategori = keranjang[index].kategori;
    
    $(this).html(`
        <input type="text" class="form-control form-control-sm" 
               value="${currentKategori}" 
               onblur="updateKategoriItem(${index}, this.value)"
               onkeypress="if(event.keyCode===13) this.blur()"
               autofocus>
    `).find('input').focus();
});

// Fungsi update kategori item
function updateKategoriItem(index, newKategori) {
    keranjang[index].kategori = newKategori.trim();
    updateKeranjangView();
}

// Edit jenis item (inline editing)
$(document).on('click', '.editable-jenis', function() {
    const index = $(this).data('index');
    const currentJenis = keranjang[index].jenis;
    
    $(this).html(`
        <input type="text" class="form-control form-control-sm" 
               value="${currentJenis}" 
               onblur="updateJenisItem(${index}, this.value)"
               onkeypress="if(event.keyCode===13) this.blur()"
               autofocus>
    `).find('input').focus();
});

// Fungsi update jenis item
function updateJenisItem(index, newJenis) {
    keranjang[index].jenis = newJenis.trim();
    updateKeranjangView();
}

// Hapus item dari keranjang
$(document).on('click', '.btn-hapus-item', function() {
    const index = $(this).data('index');
    const itemNama = keranjang[index].nama;
    
    Swal.fire({
        title: 'Hapus Item?',
        html: `Apakah Anda yakin ingin menghapus <b>${itemNama}</b> dari keranjang?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            keranjang.splice(index, 1);
            updateKeranjangView();
            showAlert('success', 'Item Dihapus', 'Item berhasil dihapus dari keranjang', 1500);
        }
    });
});

// Duplikat item di keranjang
$(document).on('click', '.btn-duplikat-item', function() {
    const index = $(this).data('index');
    const originalItem = keranjang[index];
    
    // Buat item baru dengan ID yang berbeda
    const newItem = {
        ...originalItem,
        id: originalItem.original_id + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9),
        qty: 1, // Reset quantity ke 1 untuk item duplikat
        subtotal: originalItem.harga // Reset subtotal
    };
    
    keranjang.push(newItem);
    updateKeranjangView();
    
    showAlert('success', 'Item Diduplikat', 'Item berhasil diduplikat di keranjang', 1500);
});

// Update tampilan keranjang
function updateKeranjangView() {
    const keranjangBody = $('#keranjangBody');
    const totalPiutangElement = $('#totalPiutang');
    const totalItemsElement = $('#totalItems');
    const keranjangKosong = $('#keranjangKosong');
    const keranjangItems = $('#keranjangItems');
    const btnSimpan = $('#btnSimpan');
    
    if (keranjang.length === 0) {
        keranjangKosong.show();
        keranjangItems.hide();
        btnSimpan.prop('disabled', true);
        totalItemsElement.text('0 items');
        totalPiutangElement.text('Rp 0');
        $('#keranjangData').val('');
        return;
    }
    
    let totalPiutang = 0;
    let html = '';
    
    keranjang.forEach((item, index) => {
        totalPiutang += item.subtotal;
        
        html += `
            <tr class="keranjang-item">
                <td class="text-center align-middle">${index + 1}</td>
                <td class="align-middle">
                    <div class="editable-nama" data-index="${index}" style="cursor: pointer;" title="Klik untuk mengubah nama">
                        <div class="item-name">${item.nama}</div>
                    </div>
                </td>
                <td class="align-middle">
                    <div class="editable-kategori" data-index="${index}" style="cursor: pointer;" title="Klik untuk mengubah kategori">
                        <div class="item-details">${item.kategori}</div>
                    </div>
                </td>
                <td class="align-middle">
                    <div class="editable-ukuran" data-index="${index}" style="cursor: pointer;" title="Klik untuk mengubah ukuran">
                        <div class="item-details">${item.ukuran}</div>
                    </div>
                </td>
                <td class="align-middle">
                    <div class="editable-jenis" data-index="${index}" style="cursor: pointer;" title="Klik untuk mengubah jenis">
                        <div class="item-details">${item.jenis}</div>
                    </div>
                </td>
                <td class="text-center align-middle">
                    <input type="number" class="form-control form-control-sm item-quantity quantity-input" 
                           value="${item.qty}" min="1" data-index="${index}">
                </td>
                <td class="text-right align-middle">
                    <input type="number" class="form-control form-control-sm item-harga harga-input" 
                           value="${item.harga}" min="0" data-index="${index}">
                </td>
                <td class="text-right align-middle subtotal-item">
                    Rp ${formatRupiah(item.subtotal)}
                </td>
                <td class="text-center align-middle">
                    <div class="action-buttons">
                        <button type="button" class="btn btn-info btn-sm btn-duplikat-item btn-action" 
                                data-index="${index}" title="Duplikat item">
                            <i class="fas fa-copy"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm btn-hapus-item btn-action" 
                                data-index="${index}" title="Hapus item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    keranjangBody.html(html);
    totalPiutangElement.text('Rp ' + formatRupiah(totalPiutang));
    totalItemsElement.text(keranjang.length + ' items');
    
    keranjangKosong.hide();
    keranjangItems.show();
    btnSimpan.prop('disabled', false);
    
    // Simpan data keranjang ke hidden field
    $('#keranjangData').val(JSON.stringify(keranjang));
}

// Format Rupiah
function formatRupiah(angka) {
    return parseInt(angka).toLocaleString('id-ID');
}

// Validasi form sebelum submit
$('#formHutang').on('submit', function(e) {
    if (keranjang.length === 0) {
        e.preventDefault();
        showAlert('warning', 'Peringatan', 'Keranjang tidak boleh kosong!');
        return;
    }
    
    const namaPelanggan = $('#nama_pelanggan').val().trim();
    if (!namaPelanggan) {
        e.preventDefault();
        showAlert('warning', 'Peringatan', 'Nama pelanggan harus diisi!');
        $('#nama_pelanggan').focus();
        return;
    }
    
    // Tampilkan konfirmasi
    e.preventDefault();
    
    const totalPiutang = keranjang.reduce((total, item) => total + item.subtotal, 0);
    
    Swal.fire({
        title: 'Update Piutang?',
        html: `
            <div class="text-left">
                <p><strong>Pelanggan:</strong> ${namaPelanggan}</p>
                <p><strong>Total Items:</strong> ${keranjang.length} items</p>
                <p><strong>Total Piutang:</strong> Rp ${formatRupiah(totalPiutang)}</p>
                <p class="text-muted">Pastikan data sudah benar sebelum diupdate.</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Update!',
        cancelButtonText: 'Periksa Lagi'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit form
            $(this).unbind('submit').submit();
        }
    });
});

// Close search results when clicking outside
$(document).on('click', function(e) {
    if (!$(e.target).closest('#search_item, #search_results').length) {
        $('#search_results').hide();
    }
});

// Auto-fill harga dan ukuran ketika item dipilih dari search
$(document).on('click', '.search-result-item', function() {
    const item = $(this).data('item');
    $('#harga_satuan').val(item.harga);
    $('#ukuran_item').val(item.ukuran);
});

// Debug helper
function debug(message, data = null) {
    console.log('DEBUG:', message, data);
}
</script>