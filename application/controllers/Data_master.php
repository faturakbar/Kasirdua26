<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_master extends CI_Controller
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
        $this->load->model('Master_model');
    }

    public function index()
    {
        $data['title'] = 'Data Master - Semua Data';
        $data['data_master'] = $this->Master_model->getAllDataMaster();
        $data['kategori'] = $this->Kategori_model->getAllKategori();
        $data['user_role'] = $this->session->userdata('role');
        
        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('data_master/index', $data);
        $this->load->view('Template/footer');
    }

    // Halaman untuk data BARANG saja
    public function barang()
    {
        $data['title'] = 'Data Master - Barang';
        $data['data_master'] = $this->Master_model->getDataMasterBarang();
        $data['kategori'] = $this->Kategori_model->getKategoriBarang();
        $data['jenis'] = 'barang';
        $data['user_role'] = $this->session->userdata('role');
        
        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('data_master/index', $data);
        $this->load->view('Template/footer');
    }

    // Halaman untuk data JASA saja
    public function jasa()
    {
        $data['title'] = 'Data Master - Jasa';
        $data['data_master'] = $this->Master_model->getDataMasterJasa();
        $data['kategori'] = $this->Kategori_model->getKategoriJasa();
        $data['jenis'] = 'jasa';
        $data['user_role'] = $this->session->userdata('role');
        
        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('data_master/index', $data);
        $this->load->view('Template/footer');
    }

    public function tambah()
    {
        // Cek apakah user memiliki akses untuk menambah data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk menambah data.', 403, 'Akses Ditolak');
        }
        
        $this->form_validation->set_rules('uraian', 'Uraian', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');

        // Validasi custom untuk cek duplikasi
        $this->form_validation->set_rules('uraian', 'Uraian', 'callback_check_duplicate_uraian');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('data_master');
        } else {
            $this->Master_model->tambah_data_master();
            $this->session->set_flashdata('flash', 'Ditambah');
            redirect('data_master');
        }
    }

    public function edit($id_jasa)
    {
        // Cek apakah user memiliki akses untuk mengedit data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mengedit data.', 403, 'Akses Ditolak');
        }
        
        // Atur validasi form
        $this->form_validation->set_rules('uraian', 'Uraian', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required');

        // Validasi custom untuk cek duplikasi (exclude data sendiri)
        $this->form_validation->set_rules('uraian', 'Uraian', 'callback_check_duplicate_uraian_edit[' . $id_jasa . ']');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, tampilkan form edit dengan data lama
            $data['title'] = 'Edit Data Master';
            $data['data_master'] = $this->Master_model->getDataMasterById($id_jasa);
            $data['kategori'] = $this->Kategori_model->getAllKategori();
            $data['user_role'] = $this->session->userdata('role');
            
            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('data_master/edit', $data);
            $this->load->view('Template/footer');
        } else {
            // Jika validasi sukses
            $this->Master_model->edit_data_master($id_jasa);
            $this->session->set_flashdata('flash', 'Diubah');
            redirect('data_master');
        }
    }

    // Custom validation untuk cek duplikasi uraian dalam kategori yang sama (untuk tambah)
    public function check_duplicate_uraian($uraian)
    {
        $id_kategori = $this->input->post('id_kategori');
        
        // Cek apakah uraian sudah ada di kategori yang sama
        $is_duplicate = $this->Master_model->checkDuplicateUraian($uraian, $id_kategori);
        
        if ($is_duplicate) {
            $kategori_name = $this->Kategori_model->getKategoriById($id_kategori)['kategori'];
            $this->form_validation->set_message('check_duplicate_uraian', 
                'Uraian "' . $uraian . '" sudah ada dalam kategori "' . $kategori_name . '"');
            return FALSE;
        }
        
        return TRUE;
    }

    // Custom validation untuk cek duplikasi uraian dalam kategori yang sama (untuk edit)
    public function check_duplicate_uraian_edit($uraian, $id_jasa)
    {
        $id_kategori = $this->input->post('id_kategori');
        
        // Cek apakah uraian sudah ada di kategori yang sama (exclude data sendiri)
        $is_duplicate = $this->Master_model->checkDuplicateUraian($uraian, $id_kategori, $id_jasa);
        
        if ($is_duplicate) {
            $kategori_name = $this->Kategori_model->getKategoriById($id_kategori)['kategori'];
            $this->form_validation->set_message('check_duplicate_uraian_edit', 
                'Uraian "' . $uraian . '" sudah ada dalam kategori "' . $kategori_name . '"');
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
        
        $uraian = $this->input->post('uraian');
        $id_kategori = $this->input->post('id_kategori');
        $id_jasa = $this->input->post('id_jasa'); // Untuk edit, biar tidak terdeteksi duplikat dengan data sendiri

        $is_duplicate = $this->Master_model->checkDuplicateUraian($uraian, $id_kategori, $id_jasa);
        
        echo json_encode([
            'is_duplicate' => $is_duplicate,
            'message' => $is_duplicate ? 'Uraian sudah ada dalam kategori ini!' : 'Uraian tersedia'
        ]);
    }

    public function hapus($id_jasa)
    {
        // Cek apakah user memiliki akses untuk menghapus data
        // Hanya superadmin yang bisa hapus data
        if ($this->session->userdata('role') != 'superadmin') {
            show_error('Anda tidak memiliki akses untuk menghapus data.', 403, 'Akses Ditolak');
        }
        
        $this->Master_model->hapusDataMaster($id_jasa);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('data_master');
    }
}