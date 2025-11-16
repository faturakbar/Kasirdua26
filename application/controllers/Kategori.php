<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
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
        
        $this->load->model('Kategori_model');
    }

    public function index()
    {
        $data['title'] = 'Data Kategori';
        $data['kategori'] = $this->Kategori_model->getAllKategori();
        $data['user_role'] = $this->session->userdata('role');

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('Template/footer');
    }

    public function tambah()
    {
        // Cek apakah user memiliki akses untuk menambah data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk menambah data.', 403, 'Akses Ditolak');
        }
        
        // Atur validasi form
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required');

        // Validasi custom untuk cek duplikasi
        $this->form_validation->set_rules('kategori', 'Kategori', 'callback_check_duplicate_kategori');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, tampilkan pesan error
            $this->session->set_flashdata('error', validation_errors());
            redirect('kategori');
        } else {
            $this->Kategori_model->tambah_data_kategori();
            $this->session->set_flashdata('flash', 'Ditambah');
            redirect('kategori');
        }
    }

    public function edit($id_kategori)
    {
        // Cek apakah user memiliki akses untuk mengedit data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mengedit data.', 403, 'Akses Ditolak');
        }
        
        // Atur validasi form
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required');

        // Validasi custom untuk cek duplikasi (exclude data sendiri)
        $this->form_validation->set_rules('kategori', 'Kategori', 'callback_check_duplicate_kategori_edit[' . $id_kategori . ']');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, tampilkan form edit dengan data lama
            $data['title'] = 'Edit Kategori';
            $data['kategori'] = $this->Kategori_model->getKategoriById($id_kategori);
            $data['user_role'] = $this->session->userdata('role');
            
            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('kategori/edit', $data);
            $this->load->view('Template/footer');
        } else {
            $this->Kategori_model->edit_data_kategori($id_kategori);
            $this->session->set_flashdata('flash', 'Diubah');
            redirect('kategori');
        }
    }

    public function hapus($id_kategori)
    {
        // Cek apakah user memiliki akses untuk menghapus data
        // Hanya superadmin yang bisa hapus data
        if ($this->session->userdata('role') != 'superadmin') {
            show_error('Anda tidak memiliki akses untuk menghapus data.', 403, 'Akses Ditolak');
        }
        
        // Cek apakah kategori masih digunakan di data master
        $is_used = $this->Kategori_model->checkKategoriUsed($id_kategori);
        
        if ($is_used) {
            $this->session->set_flashdata('error', 'Kategori tidak dapat dihapus karena masih digunakan di data master.');
            redirect('kategori');
        }
        
        $this->Kategori_model->hapusDataKategori($id_kategori);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('kategori');
    }

    // Custom validation untuk cek duplikasi kategori dalam jenis yang sama (untuk tambah)
    public function check_duplicate_kategori($kategori)
    {
        $jenis = $this->input->post('jenis');
        
        // Cek apakah kategori sudah ada di jenis yang sama
        $is_duplicate = $this->Kategori_model->checkDuplicateKategori($kategori, $jenis);
        
        if ($is_duplicate) {
            $this->form_validation->set_message('check_duplicate_kategori', 
                'Kategori "' . $kategori . '" sudah ada dalam jenis "' . $jenis . '"');
            return FALSE;
        }
        
        return TRUE;
    }

    // Custom validation untuk cek duplikasi kategori dalam jenis yang sama (untuk edit)
    public function check_duplicate_kategori_edit($kategori, $id_kategori)
    {
        $jenis = $this->input->post('jenis');
        
        // Cek apakah kategori sudah ada di jenis yang sama (exclude data sendiri)
        $is_duplicate = $this->Kategori_model->checkDuplicateKategori($kategori, $jenis, $id_kategori);
        
        if ($is_duplicate) {
            $this->form_validation->set_message('check_duplicate_kategori_edit', 
                'Kategori "' . $kategori . '" sudah ada dalam jenis "' . $jenis . '"');
            return FALSE;
        }
        
        return TRUE;
    }

    // AJAX function untuk cek duplikasi real-time
    public function check_duplicate_ajax()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode([
                'is_duplicate' => false,
                'message' => 'Session expired. Silakan login kembali.'
            ]);
            return;
        }
        
        $kategori = $this->input->post('kategori');
        $jenis = $this->input->post('jenis');
        $id_kategori = $this->input->post('id_kategori'); // Untuk edit, biar tidak terdeteksi duplikat dengan data sendiri

        $is_duplicate = $this->Kategori_model->checkDuplicateKategori($kategori, $jenis, $id_kategori);
        
        echo json_encode([
            'is_duplicate' => $is_duplicate,
            'message' => $is_duplicate ? 'Kategori sudah ada dalam jenis ini!' : 'Kategori tersedia'
        ]);
    }

    // Method untuk mendapatkan kategori berdasarkan jenis (AJAX)
    public function get_kategori_by_jenis()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $jenis = $this->input->post('jenis');
        $kategori = $this->Kategori_model->getKategoriByJenis($jenis);
        
        echo json_encode($kategori);
    }
}