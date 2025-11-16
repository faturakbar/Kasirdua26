<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Saldo extends CI_Controller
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
        
        $this->load->model('Saldo_model');
    }

    public function index()
    {
        try {
            $data['title'] = 'Dashboard Saldo';
            $data['saldo_harian'] = $this->Saldo_model->getSaldoHarianBulanIni();
            $data['saldo_bulanan'] = $this->Saldo_model->getSaldoPerBulan();
            $data['analytics_data'] = $this->Saldo_model->getAnalyticsData();
            $data['user_role'] = $this->session->userdata('role');

            // Data untuk chart dashboard
            $data['current_month_income'] = $this->Saldo_model->getPendapatanBulanIni();
            $data['current_month_expense'] = $this->Saldo_model->getPengeluaranBulanIni();
            $data['current_balance'] = $data['current_month_income'] - $data['current_month_expense'];

            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('saldo/index', $data);
            $this->load->view('Template/footer');
        } catch (Exception $e) {
            show_error('Error loading saldo data: ' . $e->getMessage(), 500);
        }
    }

    public function harian()
    {
        // Cek apakah user memiliki akses untuk melihat saldo harian
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat saldo harian.', 403, 'Akses Ditolak');
        }
        
        $tanggal = $this->input->get('tanggal');

        if ($tanggal) {
            if (!$this->validateDate($tanggal)) {
                $this->session->set_flashdata('error', 'Format tanggal tidak valid');
                redirect('saldo/harian');
            }

            $data['detail_harian'] = $this->Saldo_model->getDetailSaldoHarian($tanggal);
            $data['tanggal'] = $tanggal;
            $data['title'] = 'Detail Saldo Harian';
            $data['user_role'] = $this->session->userdata('role');

            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('saldo/detail_harian', $data);
            $this->load->view('Template/footer');
        } else {
            $data['saldo_harian'] = $this->Saldo_model->getAllSaldoHarian();
            $data['title'] = 'Semua Saldo Harian';
            $data['user_role'] = $this->session->userdata('role');

            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('saldo/harian', $data);
            $this->load->view('Template/footer');
        }
    }

    public function bulanan()
    {
        // Cek apakah user memiliki akses untuk melihat saldo bulanan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat saldo bulanan.', 403, 'Akses Ditolak');
        }
        
        $tahun = $this->input->get('tahun');
        $bulan = $this->input->get('bulan');

        if ($tahun && $bulan) {
            $data['detail_bulanan'] = $this->Saldo_model->getDetailSaldoBulanan($tahun, $bulan);
            $data['tahun'] = $tahun;
            $data['bulan'] = $bulan;
            $data['title'] = 'Detail Saldo Bulanan';
            $data['user_role'] = $this->session->userdata('role');

            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('saldo/detail_bulanan', $data);
            $this->load->view('Template/footer');
        } else {
            $data['saldo_bulanan'] = $this->Saldo_model->getSaldoPerBulan();
            $data['title'] = 'Semua Saldo Bulanan';
            $data['user_role'] = $this->session->userdata('role');

            $this->load->view('Template/header', $data);
            $this->load->view('Template/sidebar', $data);
            $this->load->view('Template/topbar', $data);
            $this->load->view('saldo/bulanan', $data);
            $this->load->view('Template/footer');
        }
    }

    public function cetak_harian($tanggal)
    {
        // Cek apakah user memiliki akses untuk mencetak laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mencetak laporan.', 403, 'Akses Ditolak');
        }
        
        if (!$this->validateDate($tanggal)) {
            show_error('Tanggal tidak valid', 400);
        }

        $detail = $this->Saldo_model->getDetailSaldoHarian($tanggal);
        
        $data = [
            'title' => 'Laporan Saldo Harian',
            'tanggal' => $tanggal,
            'detail' => $detail,
            'user' => $this->session->userdata('username'),
            'cetak_tanggal' => date('d/m/Y H:i:s')
        ];

        $this->load->view('saldo/cetak_harian', $data);
    }

    public function cetak_bulanan($tahun, $bulan)
    {
        // Cek apakah user memiliki akses untuk mencetak laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mencetak laporan.', 403, 'Akses Ditolak');
        }
        
        if (!is_numeric($tahun) || !is_numeric($bulan) || $bulan < 1 || $bulan > 12) {
            show_error('Tahun atau bulan tidak valid', 400);
        }

        $detail = $this->Saldo_model->getDetailSaldoBulanan($tahun, $bulan);
        
        $data = [
            'title' => 'Laporan Saldo Bulanan',
            'tahun' => $tahun,
            'bulan' => $bulan,
            'detail' => $detail,
            'user' => $this->session->userdata('username'),
            'cetak_tanggal' => date('d/m/Y H:i:s')
        ];

        $this->load->view('saldo/cetak_bulanan', $data);
    }

    // AJAX Methods
    public function get_data_by_period($period)
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['success' => false, 'error' => 'Session expired']);
            return;
        }
        
        $data = $this->Saldo_model->getDataByPeriod($period);
        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function get_quick_stats($date)
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['success' => false, 'error' => 'Session expired']);
            return;
        }
        
        $data = $this->Saldo_model->getQuickStats($date);
        echo json_encode(['success' => true, 'html' => $data['html']]);
    }

    public function get_chart_data()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['success' => false, 'error' => 'Session expired']);
            return;
        }
        
        $tahun = $this->input->post('tahun') ?: date('Y');
        $data = $this->Saldo_model->getChartData($tahun);
        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function get_dashboard_stats()
    {
        // Cek session untuk AJAX request
        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['success' => false, 'error' => 'Session expired']);
            return;
        }
        
        $stats = [
            'pendapatan_hari_ini' => $this->Saldo_model->getPendapatanHariIni(),
            'pengeluaran_hari_ini' => $this->Saldo_model->getPengeluaranHariIni(),
            'pendapatan_bulan_ini' => $this->Saldo_model->getPendapatanBulanIni(),
            'pengeluaran_bulan_ini' => $this->Saldo_model->getPengeluaranBulanIni(),
            'saldo_akhir' => $this->Saldo_model->getSaldoAkhir()
        ];
        
        echo json_encode(['success' => true, 'stats' => $stats]);
    }

    public function export($type)
    {
        // Cek apakah user memiliki akses untuk export data
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk export data.', 403, 'Akses Ditolak');
        }
        
        if ($type == 'pdf') {
            $this->generatePDF();
        } else {
            $this->generateExcel();
        }
    }

    public function laporan()
    {
        // Cek apakah user memiliki akses untuk melihat laporan
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat laporan.', 403, 'Akses Ditolak');
        }
        
        $data['title'] = 'Laporan Keuangan';
        $data['user_role'] = $this->session->userdata('role');

        // Filter
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');
        $jenis_laporan = $this->input->get('jenis_laporan');

        if ($tanggal_awal && $tanggal_akhir) {
            $data['laporan'] = $this->Saldo_model->getLaporanKeuangan($tanggal_awal, $tanggal_akhir, $jenis_laporan);
            $data['total_pendapatan'] = $this->Saldo_model->getTotalPendapatanPeriode($tanggal_awal, $tanggal_akhir);
            $data['total_pengeluaran'] = $this->Saldo_model->getTotalPengeluaranPeriode($tanggal_awal, $tanggal_akhir);
            $data['saldo_bersih'] = $data['total_pendapatan'] - $data['total_pengeluaran'];
            $data['tanggal_awal'] = $tanggal_awal;
            $data['tanggal_akhir'] = $tanggal_akhir;
            $data['jenis_laporan'] = $jenis_laporan;
        } else {
            // Default bulan ini
            $data['tanggal_awal'] = date('Y-m-01');
            $data['tanggal_akhir'] = date('Y-m-d');
            $data['jenis_laporan'] = 'all';
        }

        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('saldo/laporan', $data);
        $this->load->view('Template/footer');
    }

    // Helper function untuk validasi tanggal
    private function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    // Method untuk generate PDF (placeholder)
    private function generatePDF()
    {
        // Implementasi PDF generation
        $data = $this->Saldo_model->getDataForExport();
        
        $html = $this->load->view('saldo/export_pdf', $data, true);
        
        // Load library PDF (contoh menggunakan dompdf)
        $this->load->library('pdf');
        $this->pdf->generate($html, 'laporan_saldo.pdf');
    }

    // Method untuk generate Excel (placeholder)
    private function generateExcel()
    {
        // Implementasi Excel generation
        $data = $this->Saldo_model->getDataForExport();
        
        $this->load->library('excel');
        $this->excel->generate($data, 'laporan_saldo.xlsx');
    }
}