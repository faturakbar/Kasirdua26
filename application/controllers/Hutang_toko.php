<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hutang_toko extends CI_Controller {

 public function __construct()
    {
        parent::__construct();
        
        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Cek hak akses - hanya admin dan superadmin yang bisa akses
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
        }
        
        // Load model yang diperlukan
        $this->load->model('Pembayaran_model');
        $this->load->model('Hutang_model'); // jika ada model hutang
    }


    public function index() {
        $data['title'] = 'Piutang Pelanggan';
        $data['hutang_toko'] = $this->Hutang_model->get_hutang_toko();
        
        // Get items untuk setiap hutang
        $data['hutang_items'] = [];
        foreach ($data['hutang_toko'] as $hutang) {
            $data['hutang_items'][$hutang->id] = $this->Hutang_model->get_hutang_items($hutang->id);
        }
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_toko/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah() {
        $data['title'] = 'Tambah Piutang Pelanggan';
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_toko/tambah');
        $this->load->view('template/footer');
    }

    public function simpan() {
        $this->form_validation->set_rules('nama_pelanggan', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Piutang', 'required');
        
        if ($this->form_validation->run() == TRUE) {
            $keranjang_data = json_decode($this->input->post('keranjang_data'), true);
            
            if (empty($keranjang_data)) {
                $this->session->set_flashdata('error', 'Keranjang tidak boleh kosong');
                redirect('hutang_toko/tambah');
            }
            
            // Hitung total piutang dari semua items
            $total_piutang = 0;
            foreach ($keranjang_data as $item) {
                $total_piutang += $item['subtotal'];
            }
            
            // Simpan data hutang utama
            $data_hutang = array(
                'nama_pelanggan' => $this->input->post('nama_pelanggan'),
                'tanggal_pinjam' => $this->input->post('tanggal_pinjam'),
                'keterangan' => $this->input->post('keterangan'),
                'jumlah' => $total_piutang,
                'status' => 'belum_lunas',
                'created_at' => date('Y-m-d H:i:s')
            );
            
            $hutang_id = $this->Hutang_model->insert_hutang_toko($data_hutang);
            
            if ($hutang_id) {
                // Simpan detail items
                foreach ($keranjang_data as $item) {
                    $data_detail = array(
                        'id_hutang' => $hutang_id,
                        'id_jasa' => $item['original_id'],
                        'nama_item' => $item['nama'],
                        'kategori' => $item['kategori'],
                        'ukuran' => $item['ukuran'],
                        'jenis' => $item['jenis'],
                        'harga_satuan' => $item['harga'],
                        'quantity' => $item['qty'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    $this->db->insert('hutang_toko_detail', $data_detail);
                }
                
                $this->session->set_flashdata('success', 
                    "Data piutang berhasil ditambahkan untuk {$data_hutang['nama_pelanggan']} - Total: Rp " . number_format($total_piutang, 0, ',', '.'));
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data piutang');
            }
            redirect('hutang_toko');
        }
        
        // Jika validasi gagal
        $this->tambah();
    }

    public function bayar($id) {
        $this->form_validation->set_rules('jumlah_bayar', 'Jumlah Bayar', 'required|numeric');
        
        if ($this->form_validation->run() == TRUE) {
            $hutang = $this->Hutang_model->get_hutang_toko_by_id($id);
            $jumlah_bayar_baru = $this->input->post('jumlah_bayar');
            
            $total_sudah_bayar = $this->Hutang_model->get_total_pembayaran($id);
            $sisa_hutang = $hutang->jumlah - $total_sudah_bayar;
            
            if ($jumlah_bayar_baru > $sisa_hutang) {
                $this->session->set_flashdata('error', 'Jumlah bayar melebihi sisa piutang! Sisa: Rp ' . number_format($sisa_hutang, 0, ',', '.'));
                redirect('hutang_toko/bayar/' . $id);
            }
            
            $total_bayar_baru = $total_sudah_bayar + $jumlah_bayar_baru;
            $status_baru = $total_bayar_baru >= $hutang->jumlah ? 'lunas' : 'belum_lunas';
            
            // Catat pembayaran di riwayat
            $this->Hutang_model->catat_pembayaran_piutang($id, $jumlah_bayar_baru);
            
            // Update status hutang
            $data_update = array(
                'jumlah_bayar' => $total_bayar_baru,
                'tanggal_bayar' => date('Y-m-d H:i:s'),
                'status' => $status_baru
            );
            
            if ($this->Hutang_model->update_hutang_toko($id, $data_update)) {
                $status = $status_baru == 'lunas' ? 'LUNAS' : 'sebagian';
                $this->session->set_flashdata('success', 
                    "Pembayaran piutang berhasil! Dibayar: Rp " . number_format($jumlah_bayar_baru, 0, ',', '.') . 
                    " | Total dibayar: Rp " . number_format($total_bayar_baru, 0, ',', '.') . 
                    " | Status: $status");
            } else {
                $this->session->set_flashdata('error', 'Gagal memproses pembayaran');
            }
            redirect('hutang_toko');
        }
        
        $data['title'] = 'Bayar Piutang';
        $data['hutang'] = $this->Hutang_model->get_hutang_toko_by_id($id);
        $data['riwayat_pembayaran'] = $this->Hutang_model->get_riwayat_pembayaran($id);
        $data['hutang_items'] = $this->Hutang_model->get_hutang_items($id);
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_toko/bayar', $data);
        $this->load->view('template/footer');
    }

    public function hapus($id) {
        $hutang = $this->Hutang_model->get_hutang_toko_by_id($id);
        $riwayat_pembayaran = $this->Hutang_model->get_riwayat_pembayaran($id);
        $total_pembayaran = count($riwayat_pembayaran);
        
        if ($this->Hutang_model->delete_hutang_toko($id)) {
            $message = "Data piutang <b>{$hutang->nama_pelanggan}</b> berhasil dihapus";
            if ($total_pembayaran > 0) {
                $message .= " beserta <b>{$total_pembayaran} data pembayaran</b>";
            }
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data piutang');
        }
        redirect('hutang_toko');
    }

    public function edit($id) {
        $data['title'] = 'Edit Piutang Pelanggan';
        $data['hutang'] = $this->Hutang_model->get_hutang_toko_by_id($id);
        $data['hutang_items'] = $this->Hutang_model->get_hutang_items($id);
        
        if (!$data['hutang']) {
            show_404();
        }
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_toko/edit', $data);
        $this->load->view('template/footer');
    }

    public function update($id) {
        $this->form_validation->set_rules('nama_pelanggan', 'Nama Pelanggan', 'required');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Piutang', 'required');
        
        if ($this->form_validation->run() == TRUE) {
            $keranjang_data = json_decode($this->input->post('keranjang_data'), true);
            
            if (empty($keranjang_data)) {
                $this->session->set_flashdata('error', 'Keranjang tidak boleh kosong');
                redirect('hutang_toko/edit/' . $id);
            }
            
            // Hitung total piutang dari semua items
            $total_piutang = 0;
            foreach ($keranjang_data as $item) {
                $total_piutang += $item['subtotal'];
            }
            
            // Update data hutang utama
            $data_hutang = array(
                'nama_pelanggan' => $this->input->post('nama_pelanggan'),
                'tanggal_pinjam' => $this->input->post('tanggal_pinjam'),
                'keterangan' => $this->input->post('keterangan'),
                'jumlah' => $total_piutang,
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            if ($this->Hutang_model->update_hutang_toko_data($id, $data_hutang)) {
                // Hapus detail items lama
                $this->db->where('id_hutang', $id);
                $this->db->delete('hutang_toko_detail');
                
                // Simpan detail items baru
                foreach ($keranjang_data as $item) {
                    $data_detail = array(
                        'id_hutang' => $id,
                        'id_jasa' => $item['original_id'],
                        'nama_item' => $item['nama'],
                        'kategori' => $item['kategori'],
                        'ukuran' => $item['ukuran'],
                        'jenis' => $item['jenis'],
                        'harga_satuan' => $item['harga'],
                        'quantity' => $item['qty'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    $this->db->insert('hutang_toko_detail', $data_detail);
                }
                
                $this->session->set_flashdata('success', 
                    "Data piutang berhasil diupdate untuk {$data_hutang['nama_pelanggan']} - Total: Rp " . number_format($total_piutang, 0, ',', '.'));
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data piutang');
            }
            redirect('hutang_toko');
        }
        
        // Jika validasi gagal
        $this->edit($id);
    }

    // AJAX function untuk autocomplete - UPDATE
    public function search_autocomplete() {
        // Allow AJAX access
        header('Content-Type: application/json');
        
        if (!$this->session->userdata('logged_in')) {
            echo json_encode([]);
            return;
        }
        
        $search_term = $this->input->get('term', true);
        
        if (empty($search_term)) {
            echo json_encode([]);
            return;
        }
        
        $this->db->select('dm.id_jasa, dm.uraian, dm.ukuran, dm.harga, k.kategori, k.jenis as jenis_kategori');
        $this->db->from('data_master dm');
        $this->db->join('kategori k', 'dm.id_kategori = k.id_kategori', 'left');
        $this->db->group_start();
        $this->db->like('dm.uraian', $search_term);
        $this->db->or_like('k.kategori', $search_term);
        $this->db->or_like('dm.ukuran', $search_term);
        $this->db->group_end();
        $this->db->where('dm.harga >', 0);
        $this->db->order_by('dm.uraian', 'ASC');
        $this->db->limit(15);
        
        $query = $this->db->get();
        
        $results = [];
        if ($query->num_rows() > 0) {
            $results = $query->result_array();
        }
        
        $formatted_results = [];
        foreach ($results as $row) {
            $formatted_results[] = [
                'id' => $row['id_jasa'],
                'uraian' => $row['uraian'],
                'label' => $row['uraian'] . ' - ' . $row['kategori'] . ' (' . $row['ukuran'] . ') - Rp ' . number_format($row['harga'], 0, ',', '.'),
                'harga' => (int)$row['harga'],
                'kategori' => $row['kategori'],
                'ukuran' => $row['ukuran'],
                'jenis' => $row['jenis_kategori']
            ];
        }
        
        echo json_encode($formatted_results);
        exit;
    }

 // Method untuk cetak struk piutang
 // METHOD BARU UNTUK CETAK STRUK SEDERHANA
    public function cetak_struk()
    {
        // Tidak perlu data dari database, langsung cetak struk kosong
        $this->load->view('hutang_toko/struk_piutang');
    }

   // Method untuk cetak struk piutang dengan data dari database
public function cetak_struk_piutang($id_hutang)
{
    // Cek akses
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Akses ditolak.', 403);
    }
    
    // Get data hutang utama
    $hutang = $this->Hutang_model->get_hutang_toko_by_id($id_hutang);
    
    if (!$hutang) {
        show_404();
    }
    
    // Get detail items hutang
    $detail_items = $this->Hutang_model->get_hutang_items($id_hutang);
    
    // Hitung total dari detail items
    $total_piutang = 0;
    foreach ($detail_items as $item) {
        $total_piutang += $item->subtotal;
    }
    
    // Data untuk view
    $data['hutang'] = $hutang;
    $data['detail_items'] = $detail_items;
    $data['total_piutang'] = $total_piutang;
    $data['invoice'] = 'INV-' . str_pad($id_hutang, 6, '0', STR_PAD_LEFT);
    $data['tanggal'] = $hutang->tanggal_pinjam;
    $data['nama_pelanggan'] = $hutang->nama_pelanggan;
    
    // Load view struk piutang
    $this->load->view('hutang_toko/struk_piutang', $data);
}
}
?>