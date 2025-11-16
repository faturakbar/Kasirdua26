<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran extends CI_Controller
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
        
        $this->load->model('Pengeluaran_model');
    }

    public function index()
    {
        $data['title'] = 'Data Pengeluaran';
        $data['pengeluaran'] = $this->Pengeluaran_model->getAllPengeluaran();
        $data['total_pengeluaran'] = $this->Pengeluaran_model->getTotalPengeluaran();
        $data['user_role'] = $this->session->userdata('role');

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('pengeluaran/index', $data);
        $this->load->view('Template/footer');
    }

    public function tambah()
{
    // Cek apakah user memiliki akses untuk menambah data
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Anda tidak memiliki akses untuk menambah data pengeluaran.', 403, 'Akses Ditolak');
    }
    
    // Atur validasi form
    $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
    $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
    $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric|greater_than[0]');
    $this->form_validation->set_rules('jenis_pengeluaran', 'Jenis Pengeluaran', 'required');

    if ($this->form_validation->run() == FALSE) {
        // Jika validasi gagal, tampilkan pesan error
        $this->session->set_flashdata('error', validation_errors());
    } else {
        $result = $this->Pengeluaran_model->tambah_data_pengeluaran();
        if ($result) {
            $this->session->set_flashdata('success', 'Data pengeluaran berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data pengeluaran');
        }
    }
    redirect('pengeluaran');
}

    public function edit($id_pengeluaran)
    {
        // Cek apakah user memiliki akses untuk mengedit data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mengedit data pengeluaran.', 403, 'Akses Ditolak');
        }
        
        // Atur validasi form
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('jenis_pengeluaran', 'Jenis Pengeluaran', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, tampilkan form edit dengan data lama
            $data['title'] = 'Edit Pengeluaran';
            $data['pengeluaran'] = $this->Pengeluaran_model->getPengeluaranById($id_pengeluaran);
            $data['user_role'] = $this->session->userdata('role');
            
            if (!$data['pengeluaran']) {
                show_404();
            }
            
            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('pengeluaran/edit', $data);
            $this->load->view('Template/footer');
        } else {
            $result = $this->Pengeluaran_model->edit_data_pengeluaran($id_pengeluaran);
            if ($result) {
                $this->session->set_flashdata('success', 'Data pengeluaran berhasil diubah');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengubah data pengeluaran');
            }
            redirect('pengeluaran');
        }
    }

    public function hapus($id_pengeluaran)
    {
        // Cek apakah user memiliki akses untuk menghapus data
        // Hanya superadmin yang bisa hapus data pengeluaran
        if ($this->session->userdata('role') != 'superadmin') {
            show_error('Anda tidak memiliki akses untuk menghapus data pengeluaran.', 403, 'Akses Ditolak');
        }
        
        $result = $this->Pengeluaran_model->hapusDataPengeluaran($id_pengeluaran);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Data pengeluaran berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data pengeluaran');
        }
        
        redirect('pengeluaran');
    }

    public function laporan()
    {
        // Cek apakah user memiliki akses untuk melihat laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat laporan pengeluaran.', 403, 'Akses Ditolak');
        }
        
        $data['title'] = 'Laporan Pengeluaran';
        $data['user_role'] = $this->session->userdata('role');

        // Filter tanggal
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');
        $jenis_pengeluaran = $this->input->get('jenis_pengeluaran');

        if ($tanggal_awal && $tanggal_akhir) {
            $data['pengeluaran'] = $this->Pengeluaran_model->getPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran);
            $data['total_pengeluaran'] = $this->Pengeluaran_model->getTotalPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran);
            $data['tanggal_awal'] = $tanggal_awal;
            $data['tanggal_akhir'] = $tanggal_akhir;
            $data['jenis_pengeluaran'] = $jenis_pengeluaran;
        } else {
            $data['pengeluaran'] = $this->Pengeluaran_model->getAllPengeluaran();
            $data['total_pengeluaran'] = $this->Pengeluaran_model->getTotalPengeluaran();
            $data['tanggal_awal'] = '';
            $data['tanggal_akhir'] = '';
            $data['jenis_pengeluaran'] = '';
        }

        $data['jenis_pengeluaran_list'] = $this->Pengeluaran_model->getAllJenisPengeluaran();

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('pengeluaran/laporan', $data);
        $this->load->view('Template/footer');
    }

    public function export_laporan()
    {
        // Cek apakah user memiliki akses untuk export laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk export laporan.', 403, 'Akses Ditolak');
        }
        
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');
        $jenis_pengeluaran = $this->input->get('jenis_pengeluaran');

        if ($tanggal_awal && $tanggal_akhir) {
            $data['pengeluaran'] = $this->Pengeluaran_model->getPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran);
            $data['total_pengeluaran'] = $this->Pengeluaran_model->getTotalPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran);
            $data['tanggal_awal'] = $tanggal_awal;
            $data['tanggal_akhir'] = $tanggal_akhir;
            $data['jenis_pengeluaran'] = $jenis_pengeluaran;
        } else {
            $data['pengeluaran'] = $this->Pengeluaran_model->getAllPengeluaran();
            $data['total_pengeluaran'] = $this->Pengeluaran_model->getTotalPengeluaran();
            $data['tanggal_awal'] = date('Y-m-01'); // awal bulan
            $data['tanggal_akhir'] = date('Y-m-d'); // hari ini
            $data['jenis_pengeluaran'] = '';
        }

        $this->load->view('pengeluaran/export_laporan', $data);
    }

    // AJAX function untuk mendapatkan total pengeluaran harian
    public function get_daily_expense()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $tanggal = $this->input->post('tanggal');
        $total = $this->Pengeluaran_model->getTotalPengeluaranByDate($tanggal);
        
        echo json_encode(['total' => $total]);
    }

    // AJAX function untuk mendapatkan statistik pengeluaran
    public function get_expense_statistics()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');
        
        $statistics = $this->Pengeluaran_model->getPengeluaranStatistics($bulan, $tahun);
        
        echo json_encode($statistics);
    }
}