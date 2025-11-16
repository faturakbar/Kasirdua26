<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        // Hanya superadmin yang bisa akses dashboard
        if ($this->session->userdata('role') != 'superadmin') {
            show_error('Anda tidak memiliki akses ke halaman Dashboard.', 403, 'Akses Ditolak');
        }
    }

    public function index()
    {
        try {
            // Data dasar dari database
            $data['saldo_bulan_ini'] = $this->Dashboard_model->getSaldoBulanIni();
            $data['total_pembayaran_bulan_ini'] = $this->Dashboard_model->getTotalPembayaranBulanIni();
            $data['total_pengeluaran_bulan_ini'] = $this->Dashboard_model->getTotalPengeluaranBulanIni();
            $data['total_transaksi_bulan_ini'] = $this->Dashboard_model->getTotalTransaksiBulanIni();
            $data['user'] = array(
            'nama' => $this->session->userdata('nama'),
            'role' => $this->session->userdata('role')
        );
            
            // Data untuk chart dari database
            $chart_data = $this->Dashboard_model->getChartData();
            $data['chart_data'] = $chart_data;
            
            // Data top products
            try {
                $data['top_products'] = $this->Dashboard_model->getTopProducts(5);
            } catch (Exception $e) {
                log_message('error', 'Error getting top products: ' . $e->getMessage());
                $data['top_products'] = [];
            }
            
            $this->load->view('Template/header');
            $this->load->view('Template/sidebar');
            $this->load->view('Template/topbar');
            $this->load->view('dashboard/index', $data);
            $this->load->view('Template/footer');
            
        } catch (Exception $e) {
            log_message('error', 'Error in Dashboard: ' . $e->getMessage());
            
            // Fallback data
            $data = [
                'saldo_bulan_ini' => 0,
                'total_pembayaran_bulan_ini' => 0,
                'total_pengeluaran_bulan_ini' => 0,
                'total_transaksi_bulan_ini' => 0,
                'chart_data' => [
                    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    'pembayaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    'pengeluaran' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    'saldo' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                ],
                'top_products' => []
            ];
            
            $this->load->view('Template/header');
            $this->load->view('Template/sidebar');
            $this->load->view('Template/topbar');
            $this->load->view('dashboard/index', $data);
            $this->load->view('Template/footer');
        }
    }
}