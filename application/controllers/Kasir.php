<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kasir extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        
        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Cek hak akses - hanya admin dan superadmin yang bisa akses kasir
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses ke halaman kasir.', 403, 'Akses Ditolak');
        }
        
        $this->load->model('Kategori_model');
        $this->load->model('Master_model');
        $this->load->model('Kasir_model');
    }

    public function index()
    {
        $data['title'] = 'Kasir';
        $data['data_master'] = $this->Master_model->getAllDataMaster();
        $data['invoice'] = $this->Kasir_model->generateInvoiceNumber();
        
        // Ambil kategori
        $data['kategori_barang'] = $this->db->where('jenis', 'Barang')->get('kategori')->result_array();
        $data['kategori_jasa'] = $this->db->where('jenis', 'Jasa')->get('kategori')->result_array();
        
        $data['kasir'] = $this->Kasir_model->getAllDataKasir();
        $data['total_belanja'] = $this->Kasir_model->getTotalKasir();
        $data['user_role'] = $this->session->userdata('role');

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('kasir/index', $data);
        $this->load->view('Template/footer');
    }

    public function getUraianByKategori()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $id_kategori = $this->input->post('id_kategori');
        $data = $this->Kasir_model->getUraianByKategori($id_kategori);

        $result = [];
        foreach ($data as $row) {
            $result[] = [
                'id' => $row['id_jasa'],
                'uraian' => $row['uraian'],
                'harga' => $row['harga'],
                'jenis' => $row['jenis_kategori'],
                'ukuran' => $row['ukuran']
            ];
        }

        echo json_encode($result);
    }

    public function getHargaByUraian()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $id_jasa = $this->input->post('uraian');
        $data = $this->Kasir_model->getDataMasterById($id_jasa);

        echo json_encode([
            'harga' => $data['harga'],
            'jenis' => $data['jenis']
        ]);
    }

    public function get_id_jasa()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $id_kategori = $this->input->post('id_kategori');
        $result = $this->Kasir_model->getIdJasaByKategori($id_kategori);
        
        if ($result) {
            echo json_encode(['id_jasa' => $result['id_jasa']]);
        } else {
            echo json_encode(['id_jasa' => '']);
        }
    }

    public function tambah()
    {
        // Cek apakah user memiliki akses untuk menambah data di kasir
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk menambah data di kasir.', 403, 'Akses Ditolak');
        }
        
        $this->form_validation->set_rules('id_jasa', 'ID Jasa', 'required');
        $this->form_validation->set_rules('banyaknya', 'Banyaknya', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            if ($this->Kasir_model->tambah_data_kasir()) {
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan ke struk');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data');
            }
        }
        redirect('kasir');
    }

    public function hapus($id_kasir)
    {
        // Cek apakah user memiliki akses untuk menghapus data di kasir
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk menghapus data di kasir.', 403, 'Akses Ditolak');
        }
        
        if ($this->Kasir_model->hapus_kasir($id_kasir)) {
            $this->session->set_flashdata('success', 'Item berhasil dihapus dari struk');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus item');
        }
        redirect('kasir');
    }

 public function input_struk()
{
    // Cek apakah user memiliki akses untuk input struk
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Anda tidak memiliki akses untuk melakukan transaksi.', 403, 'Akses Ditolak');
    }
    
    $total = $this->Kasir_model->getTotalKasir();
    $dibayar = preg_replace('/[^\d]/', '', $this->input->post('dibayar'));
    $kembalian = $dibayar - $total;

    // Insert ke transaksi
    $transaksi_data = [
        'invoice' => $this->Kasir_model->generateInvoiceNumber(),
        'tanggal' => date('Y-m-d H:i:s'),
        'total' => $total,
        'dibayar' => $dibayar,
        'kembalian' => $kembalian
    ];
    
    $this->db->insert('transaksi', $transaksi_data);
    $id_transaksi = $this->db->insert_id();

    // Pindah data dari kasir ke detail_transaksi
    $kasir_data = $this->db->get('kasir')->result_array();
    foreach ($kasir_data as $row) {
        $detail_data = [
            'id_transaksi' => $id_transaksi,
            'id_jasa' => $row['id_jasa'],
            'banyaknya' => $row['banyaknya'],
            'total' => $row['jumlah']
        ];
        
        $fields = $this->db->list_fields('detail_transaksi');
        if (in_array('uraian', $fields)) {
            $detail_data['uraian'] = $row['uraian'];
        }
        if (in_array('ukuran', $fields)) {
            $detail_data['ukuran'] = $row['ukuran'];
        }
        if (in_array('harga', $fields)) {
            $detail_data['harga'] = $row['harga'];
        }
        
        $this->db->insert('detail_transaksi', $detail_data);
    }

    // Kosongkan kasir
    $this->db->empty_table('kasir');
    
    // Simpan ID transaksi di session
    $this->session->set_userdata('last_transaction_id', $id_transaksi);
    
    // Set flashdata untuk Sweet Alert
    $this->session->set_flashdata('transaction_success', true);
    
    // Redirect ke halaman konfirmasi cetak
    redirect('kasir/konfirmasi_cetak');
}

    public function getAllDataMaster()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $this->db->select('data_master.*, kategori.kategori, kategori.jenis');
        $this->db->from('data_master');
        $this->db->join('kategori', 'data_master.id_kategori = kategori.id_kategori');
        $data = $this->db->get()->result_array();
        
        // Format data untuk search yang lebih lengkap
        $formatted_data = [];
        foreach ($data as $item) {
            $formatted_data[] = [
                'id_jasa' => $item['id_jasa'],
                'uraian' => $item['uraian'],
                'kategori' => $item['kategori'],
                'ukuran' => $item['ukuran'],
                'harga' => $item['harga'],
                'jenis' => $item['jenis'],
                'search_text' => strtolower($item['uraian'] . ' ' . $item['kategori'] . ' ' . $item['ukuran'] . ' ' . $item['jenis']),
                'display_text' => $item['uraian'] . ' - ' . $item['kategori'] . ' (' . $item['ukuran'] . ')'
            ];
        }
        
        echo json_encode($formatted_data);
    }

    // Fungsi untuk membersihkan cart kasir (opsional)
    public function clear_cart()
    {
        // Cek apakah user memiliki akses untuk membersihkan cart
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk membersihkan cart.', 403, 'Akses Ditolak');
        }
        
        $this->db->empty_table('kasir');
        $this->session->set_flashdata('success', 'Cart berhasil dikosongkan');
        redirect('kasir');
    }
   public function konfirmasi_cetak()
{
    // Cek apakah user memiliki akses
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
    }
    
    $id_transaksi = $this->session->userdata('last_transaction_id');
    
    if (!$id_transaksi) {
        redirect('kasir');
    }
    
    // Ambil data transaksi dari database
    $transaksi = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row_array();
    
    if (!$transaksi) {
        redirect('kasir');
    }
    
    $data['title'] = 'Konfirmasi Cetak Struk';
    $data['transaksi'] = $transaksi;
    $data['id_transaksi'] = $id_transaksi;
    $data['user_role'] = $this->session->userdata('role');
    
    $this->load->view('Template/header', $data);
    $this->load->view('Template/sidebar', $data);
    $this->load->view('Template/topbar', $data);
    $this->load->view('kasir/konfirmasi_cetak', $data);
    $this->load->view('Template/footer');
}

public function selesai_transaksi($cetak = false)
{
    $id_transaksi = $this->session->userdata('last_transaction_id');
    
    // Hapus session
    $this->session->unset_userdata('last_transaction_id');
    
    if ($cetak == 'true' && $id_transaksi) {
        // Redirect langsung ke cetak struk
        redirect('kasir/cetak_struk/' . $id_transaksi);
    }
    
    // Jika tidak cetak, langsung redirect ke kasir
    redirect('kasir');
}

public function cetak_struk($id_transaksi)
{
    // Cek apakah user memiliki akses
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
    }
    
    // Ambil data transaksi
    $transaksi = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row_array();
    
    if (!$transaksi) {
        show_404();
    }
    
    // Ambil detail transaksi dengan join yang lengkap
    $this->db->select('dt.*, dm.uraian, dm.ukuran, dm.harga, k.kategori');
    $this->db->from('detail_transaksi dt');
    $this->db->join('data_master dm', 'dt.id_jasa = dm.id_jasa');
    $this->db->join('kategori k', 'dm.id_kategori = k.id_kategori');
    $this->db->where('dt.id_transaksi', $id_transaksi);
    $detail_transaksi = $this->db->get()->result_array();
    
    $data = [
        'transaksi' => $transaksi,
        'detail_transaksi' => $detail_transaksi
    ];
    
    $this->load->view('kasir/cetak_struk', $data);
}
public function scan_barcode()
{
    // Cek apakah user memiliki akses
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
        return;
    }
    
    $barcode = $this->input->post('barcode');
    
    // Cari data by barcode
    $product = $this->Kasir_model->getDataMasterByBarcode($barcode);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        return;
    }
    
    // Cek apakah item sudah ada di keranjang
    $existing_item = $this->Kasir_model->checkItemExists($product['id_jasa']);
    
    if ($existing_item) {
        // Update quantity jika sudah ada
        $this->Kasir_model->updateItemQuantity($existing_item['id_kasir'], 1);
    } else {
        // Tambah baru jika belum ada
        $data = [
            "id_jasa" => $product['id_jasa'],
            "tanggal" => date('Y-m-d'),
            "banyaknya" => 1,
            "jumlah" => $product['harga']
        ];
        $this->db->insert('kasir', $data);
    }
    
    // Get updated data
    $total_belanja = $this->Kasir_model->getTotalKasir();
    $cart_count = $this->db->from('kasir')->count_all_results();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Produk berhasil ditambahkan',
        'total_belanja' => $total_belanja,
        'total_belanja_formatted' => 'Rp ' . number_format($total_belanja, 0, ',', '.'),
        'cart_count' => $cart_count
    ]);
}

public function update_quantity()
{
    // Cek apakah user memiliki akses
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Akses ditolak']);
        return;
    }
    
    $id_kasir = $this->input->post('id_kasir');
    $banyaknya = $this->input->post('banyaknya');
    
    if ($banyaknya < 1) {
        echo json_encode(['success' => false, 'message' => 'Quantity minimal 1']);
        return;
    }
    
    if ($this->Kasir_model->updateQuantity($id_kasir, $banyaknya)) {
        // Get updated subtotal for this item
        $item_data = $this->db->get_where('kasir', ['id_kasir' => $id_kasir])->row_array();
        $product_data = $this->Kasir_model->getDataMasterById($item_data['id_jasa']);
        
        // Hitung total belanja baru
        $total_belanja = $this->Kasir_model->getTotalKasir();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Quantity berhasil diupdate',
            'subtotal' => $item_data['jumlah'],
            'subtotal_formatted' => 'Rp ' . number_format($item_data['jumlah'], 0, ',', '.'),
            'total_belanja' => $total_belanja,
            'total_belanja_formatted' => 'Rp ' . number_format($total_belanja, 0, ',', '.'),
            'harga_satuan' => $product_data['harga']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update quantity']);
    }
}

// Method untuk get cart data (refresh keranjang)
public function get_cart_data()
{
    $kasir = $this->Kasir_model->getAllDataKasir();
    $total_belanja = $this->Kasir_model->getTotalKasir();
    
    $cart_html = '';
    
    if(!empty($kasir)) {
        $cart_html .= '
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
                <tbody id="cartItems">';
        
        $j = 1;
        foreach ($kasir as $ksr) {
            $cart_html .= '
            <tr class="table-row-hover" id="row-'.$ksr['id_kasir'].'">
                <td class="align-middle">'.$j++.'</td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="badge badge-'.($ksr['jenis_kategori'] == 'Barang' ? 'primary' : 'success').' mr-2">
                            '.($ksr['jenis_kategori'] == 'Barang' ? '📦' : '🔧').'
                        </span>
                        <div>
                            <div class="font-weight-bold text-dark">'.$ksr['uraian'].'</div>
                            <small class="text-muted">'.$ksr['kategori'].' • '.$ksr['ukuran'].'</small>
                            <div class="small text-info">
                                Rp '.number_format($ksr['harga'], 0, ',', '.').' / item
                            </div>
                        </div>
                    </div>
                </td>
                <td class="align-middle text-center">
                    <div class="quantity-control-inline">
                        <button type="button" class="quantity-btn-sm decrease-qty" 
                                data-id="'.$ksr['id_kasir'].'" 
                                data-price="'.$ksr['harga'].'">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" 
                               class="form-control quantity-input-sm text-center" 
                               value="'.$ksr['banyaknya'].'" 
                               min="1" 
                               data-id="'.$ksr['id_kasir'].'"
                               data-price="'.$ksr['harga'].'"
                               id="qty-'.$ksr['id_kasir'].'">
                        <button type="button" class="quantity-btn-sm increase-qty" 
                                data-id="'.$ksr['id_kasir'].'" 
                                data-price="'.$ksr['harga'].'">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </td>
                <td class="align-middle text-right">
                    <span class="font-weight-bold text-success subtotal" id="subtotal-'.$ksr['id_kasir'].'">
                        Rp '.number_format($ksr['jumlah'], 0, ',', '.').'
                    </span>
                </td>
                <td class="align-middle text-center">
                    <a href="'.base_url('kasir/hapus/'.$ksr['id_kasir']).'" 
                       class="btn btn-outline-danger btn-sm rounded-circle delete-item" 
                       data-id="'.$ksr['id_kasir'].'"
                       title="Hapus">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>';
        }
        
        $cart_html .= '
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-top-0">
            <div class="total-section bg-light rounded p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold text-dark">Total Belanja:</span>
                    <span class="h4 mb-0 font-weight-bold text-primary" id="totalBelanjaDisplay">
                        Rp '.number_format($total_belanja, 0, ',', '.').'
                    </span>
                </div>
            </div>
        </div>';
    } else {
        $cart_html = '
        <div class="empty-state text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-light mb-3"></i>
            <h5 class="text-muted font-weight-normal">Keranjang Kosong</h5>
            <p class="text-muted small">Scan barcode atau tambah item untuk memulai transaksi</p>
        </div>';
    }
    
    echo json_encode([
        'cart_html' => $cart_html,
        'total_belanja' => $total_belanja,
        'total_belanja_formatted' => 'Rp ' . number_format($total_belanja, 0, ',', '.'),
        'cart_count' => count($kasir)
    ]);
}

}