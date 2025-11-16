<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hutang_pribadi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Hutang_model');
        $this->load->library('form_validation');
        
        // Check login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['title'] = 'Hutang Pribadi';
        $data['hutang_pribadi'] = $this->Hutang_model->get_hutang_pribadi();
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_pribadi/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah() {
        $this->form_validation->set_rules('nama_peminjam', 'Nama Peminjam', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah Hutang', 'required|numeric');
        $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');
        
        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nama_pemberi' => $this->input->post('nama_peminjam'), // Perhatikan: nama_pemberi di database
                'jumlah' => $this->input->post('jumlah'),
                'tanggal_hutang' => $this->input->post('tanggal_pinjam'), // Perhatikan: tanggal_hutang di database
                'keterangan' => $this->input->post('keterangan'),
                'status' => 'belum_lunas',
                'created_at' => date('Y-m-d H:i:s')
            );
            
            if ($this->Hutang_model->insert_hutang_pribadi($data)) {
                $this->session->set_flashdata('success', 'Data hutang pribadi berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data hutang pribadi');
            }
            redirect('hutang_pribadi');
        }
        
        $data['title'] = 'Tambah Hutang Pribadi';
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_pribadi/tambah');
        $this->load->view('template/footer');
    }

    public function bayar($id) {
        $this->form_validation->set_rules('jumlah_bayar', 'Jumlah Bayar', 'required|numeric');
        
        if ($this->form_validation->run() == TRUE) {
            $hutang = $this->Hutang_model->get_hutang_pribadi_by_id($id);
            $jumlah_bayar_baru = $this->input->post('jumlah_bayar');
            
            $total_bayar_baru = $hutang->jumlah_bayar + $jumlah_bayar_baru;
            $status_baru = $total_bayar_baru >= $hutang->jumlah ? 'lunas' : 'belum_lunas';
            
            $data = array(
                'jumlah_bayar' => $total_bayar_baru,
                'tanggal_bayar' => date('Y-m-d H:i:s'),
                'status' => $status_baru
            );
            
            if ($this->Hutang_model->update_hutang_pribadi($id, $data)) {
                $status = $status_baru == 'lunas' ? 'LUNAS' : 'sebagian';
                $this->session->set_flashdata('success', 
                    "Pembayaran hutang berhasil! Dibayar: Rp " . number_format($jumlah_bayar_baru, 0, ',', '.') . 
                    " | Total dibayar: Rp " . number_format($total_bayar_baru, 0, ',', '.') . 
                    " | Status: $status");
            } else {
                $this->session->set_flashdata('error', 'Gagal memproses pembayaran');
            }
            redirect('hutang_pribadi');
        }
        
        $data['title'] = 'Bayar Hutang Pribadi';
        $data['hutang'] = $this->Hutang_model->get_hutang_pribadi_by_id($id);
        
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('template/topbar');
        $this->load->view('hutang_pribadi/bayar', $data);
        $this->load->view('template/footer');
    }

  public function edit($id) {
    $this->form_validation->set_rules('nama_peminjam', 'Nama Peminjam', 'required');
    $this->form_validation->set_rules('jumlah', 'Jumlah Hutang', 'required|numeric');
    $this->form_validation->set_rules('tanggal_pinjam', 'Tanggal Pinjam', 'required');
    
    if ($this->form_validation->run() == TRUE) {
        $data = array(
            'nama_pemberi' => $this->input->post('nama_peminjam'),
            'jumlah' => $this->input->post('jumlah'),
            'tanggal_hutang' => $this->input->post('tanggal_pinjam'),
            'keterangan' => $this->input->post('keterangan'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        // Validasi tambahan: pastikan jumlah hutang baru tidak kurang dari jumlah yang sudah dibayar
        $hutang = $this->Hutang_model->get_hutang_pribadi_by_id($id);
        $jumlah_baru = $this->input->post('jumlah');
        $jumlah_bayar_sekarang = $hutang->jumlah_bayar;
        
        if ($jumlah_baru < $jumlah_bayar_sekarang) {
            $this->session->set_flashdata('error', 
                'Jumlah hutang baru tidak boleh kurang dari jumlah yang sudah dibayar (Rp ' . 
                number_format($jumlah_bayar_sekarang, 0, ',', '.') . ')');
        } else {
            if ($this->Hutang_model->update_hutang_pribadi($id, $data)) {
                $this->session->set_flashdata('success', 'Data hutang pribadi berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data hutang pribadi');
            }
        }
        redirect('hutang_pribadi');
    }
    
    $data['title'] = 'Edit Hutang Pribadi';
    $data['hutang'] = $this->Hutang_model->get_hutang_pribadi_by_id($id);
    
    // Validasi ID
    if (!$data['hutang']) {
        show_404();
    }
    
    $this->load->view('template/header', $data);
    $this->load->view('template/sidebar');
    $this->load->view('template/topbar');
    $this->load->view('hutang_pribadi/edit', $data);
    $this->load->view('template/footer');
}

    public function hapus($id) {
        $hutang = $this->Hutang_model->get_hutang_pribadi_by_id($id);
        
        if ($this->Hutang_model->delete_hutang_pribadi($id)) {
            $this->session->set_flashdata('success', "Data hutang <b>{$hutang->nama_pemberi}</b> berhasil dihapus");
        } else {
            $this->session->setflashdata('error', 'Gagal menghapus data hutang');
        }
        redirect('hutang_pribadi');
    }
    
}
?>