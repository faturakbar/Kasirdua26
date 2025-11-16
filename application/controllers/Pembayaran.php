<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembayaran extends CI_Controller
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
        
        $this->load->model('Pembayaran_model');
    }

    public function index()
    {
        $data['title'] = 'Data Pembayaran';
        $data['user_role'] = $this->session->userdata('role');
  // Untuk stats, kita perlu data total dari model
    $data['total_transaksi'] = $this->Pembayaran_model->count_all_pembayaran();
    $data['total_pendapatan'] = $this->Pembayaran_model->get_total_pendapatan();
    $data['total_kembalian'] = $this->Pembayaran_model->get_total_kembalian();
    $data['rata_rata'] = $this->Pembayaran_model->get_rata_rata_transaksi();
        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('pembayaran/index', $data);
        $this->load->view('Template/footer');
    }
    // AJAX method untuk server-side processing
public function get_pembayaran_ajax()
{
    $draw = intval($this->input->get("draw"));
    $start = intval($this->input->get("start"));
    $length = intval($this->input->get("length"));
    $search = $this->input->get("search")['value'];

    // Get data dengan limit
    $pembayaran = $this->Pembayaran_model->get_pembayaran_serverside($start, $length, $search);
    $total_records = $this->Pembayaran_model->count_all_pembayaran();
    $total_filtered = $this->Pembayaran_model->count_filtered_pembayaran($search);

    $data = array();
    $no = $start + 1;

    foreach($pembayaran as $bayar) {
        $row = array();
        $row[] = '<span class="badge badge-primary badge-pill py-2 px-3">'.$no++.'</span>';
        $row[] = '<div class="font-weight-bold text-dark"><i class="fas fa-receipt mr-2 text-primary"></i>'.$bayar['invoice'].'</div>';
        $row[] = '<div class="text-dark font-weight-bold">'.date('d', strtotime($bayar['tanggal'])).'</div>
                 <div class="text-muted small">'.date('M Y', strtotime($bayar['tanggal'])).'</div>
                 <div class="text-muted smaller">'.date('H:i', strtotime($bayar['tanggal'])).'</div>';
        $row[] = '<div class="font-weight-bold text-primary">Rp '.number_format($bayar['total'], 0, ',', '.').'</div>';
        $row[] = '<div class="font-weight-bold text-success">Rp '.number_format($bayar['dibayar'], 0, ',', '.').'</div>';
        $row[] = '<div class="font-weight-bold text-'.($bayar['kembalian'] > 0 ? 'warning' : 'secondary').'">Rp '.number_format($bayar['kembalian'], 0, ',', '.').'</div>';
        
        $aksi = '<div class="btn-group" role="group">
                    <a href="'.base_url('detail_transaksi/index/').$bayar['id_transaksi'].'" class="btn btn-info btn-sm rounded-left" data-toggle="tooltip" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="'.base_url('detail_transaksi/tampil_bukti_pembayaran/').$bayar['id_transaksi'].'" class="btn btn-secondary btn-sm" data-toggle="tooltip" title="Cetak Struk" target="_blank">
                        <i class="fas fa-print"></i>
                    </a>
                    <a href="'.base_url('pembayaran/hapus/').$bayar['id_transaksi'].'" class="btn btn-danger btn-sm rounded-right tombol-hapus" data-toggle="tooltip" title="Hapus Transaksi">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>';
        $row[] = $aksi;

        $data[] = $row;
    }

    $output = array(
        "draw" => $draw,
        "recordsTotal" => $total_records,
        "recordsFiltered" => $total_filtered,
        "data" => $data
    );

    echo json_encode($output);
}

    public function detail($id_transaksi)
    {
        // Cek apakah user memiliki akses untuk melihat detail
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat detail pembayaran.', 403, 'Akses Ditolak');
        }
        
        $data['title'] = 'Detail Pembayaran';
        $data['transaksi'] = $this->Pembayaran_model->getTransaksiById($id_transaksi);
        $data['detail_transaksi'] = $this->Pembayaran_model->getDetailTransaksi($id_transaksi);
        $data['user_role'] = $this->session->userdata('role');

        if (!$data['transaksi']) {
            show_404();
        }

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('pembayaran/detail', $data);
        $this->load->view('Template/footer');
    }

    public function hapus($id_pembayaran)
    {
        // Cek apakah user memiliki akses untuk menghapus data
        // Hanya superadmin yang bisa hapus data pembayaran
        if ($this->session->userdata('role') != 'superadmin') {
            show_error('Anda tidak memiliki akses untuk menghapus data pembayaran.', 403, 'Akses Ditolak');
        }
        
        $result = $this->Pembayaran_model->hapuspembayaran($id_pembayaran);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Data pembayaran berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data pembayaran');
        }
        
        redirect('pembayaran');
    }

    public function cetak_invoice($id_transaksi)
    {
        // Cek apakah user memiliki akses untuk mencetak invoice
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mencetak invoice.', 403, 'Akses Ditolak');
        }
        
        $data['transaksi'] = $this->Pembayaran_model->getTransaksiById($id_transaksi);
        $data['detail_transaksi'] = $this->Pembayaran_model->getDetailTransaksi($id_transaksi);

        if (!$data['transaksi']) {
            show_404();
        }

        $this->load->view('pembayaran/invoice', $data);
    }

    public function laporan()
    {
        // Cek apakah user memiliki akses untuk melihat laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat laporan.', 403, 'Akses Ditolak');
        }
        
        $data['title'] = 'Laporan Pembayaran';
        $data['user_role'] = $this->session->userdata('role');

        // Filter tanggal
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        if ($tanggal_awal && $tanggal_akhir) {
            $data['pembayaran'] = $this->Pembayaran_model->getPembayaranByDateRange($tanggal_awal, $tanggal_akhir);
            $data['total_pendapatan'] = $this->Pembayaran_model->getTotalPendapatanByDateRange($tanggal_awal, $tanggal_akhir);
            $data['tanggal_awal'] = $tanggal_awal;
            $data['tanggal_akhir'] = $tanggal_akhir;
        } else {
            $data['pembayaran'] = $this->Pembayaran_model->getAllpembayaran();
            $data['total_pendapatan'] = $this->Pembayaran_model->getTotalPendapatan();
            $data['tanggal_awal'] = '';
            $data['tanggal_akhir'] = '';
        }

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('pembayaran/laporan', $data);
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

        if ($tanggal_awal && $tanggal_akhir) {
            $data['pembayaran'] = $this->Pembayaran_model->getPembayaranByDateRange($tanggal_awal, $tanggal_akhir);
            $data['total_pendapatan'] = $this->Pembayaran_model->getTotalPendapatanByDateRange($tanggal_awal, $tanggal_akhir);
            $data['tanggal_awal'] = $tanggal_awal;
            $data['tanggal_akhir'] = $tanggal_akhir;
        } else {
            $data['pembayaran'] = $this->Pembayaran_model->getAllpembayaran();
            $data['total_pendapatan'] = $this->Pembayaran_model->getTotalPendapatan();
            $data['tanggal_awal'] = date('Y-m-01'); // awal bulan
            $data['tanggal_akhir'] = date('Y-m-d'); // hari ini
        }

        $this->load->view('pembayaran/export_laporan', $data);
    }

    // AJAX function untuk mendapatkan total pendapatan harian
    public function get_daily_income()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['error' => 'Session expired']);
            return;
        }
        
        $tanggal = $this->input->post('tanggal');
        $total = $this->Pembayaran_model->getTotalPendapatanByDate($tanggal);
        
        echo json_encode(['total' => $total]);
    }
   public function cetak_bukti_pembayaran($id_transaksi)
{
    // Cek apakah user memiliki akses untuk mencetak bukti pembayaran
    if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
        show_error('Anda tidak memiliki akses untuk mencetak bukti pembayaran.', 403, 'Akses Ditolak');
    }
    
    // Ambil data transaksi
    $data['transaksi'] = $this->Pembayaran_model->getTransaksiById($id_transaksi);
    
    if (!$data['transaksi']) {
        show_404();
    }
    
    // Ambil detail transaksi
    $data['detail_transaksi'] = $this->Pembayaran_model->getDetailTransaksi($id_transaksi);
    
    // Debug: Cek struktur data
    // echo "<pre>"; print_r($data['detail_transaksi']); echo "</pre>"; die();
    
    // Data untuk view
    $data['invoice'] = $data['transaksi']['invoice'];
    $data['tanggal'] = $data['transaksi']['tanggal'];
    $data['total'] = $data['transaksi']['total'];
    $data['dibayar'] = $data['transaksi']['dibayar'];
    $data['kembalian'] = $data['transaksi']['kembalian'];
    
    // Load view cetak bukti pembayaran
    $this->load->view('pembayaran/cetak_bukti_pembayaran', $data);
}
// Di controller - tambahkan method untuk stats
public function get_stats()
{
    $total_transaksi = $this->Pembayaran_model->count_all_pembayaran();
    $total_pendapatan = $this->Pembayaran_model->get_total_pendapatan();
    
    echo json_encode([
        'total_transaksi' => $total_transaksi,
        'total_pendapatan' => $total_pendapatan
    ]);
}
}