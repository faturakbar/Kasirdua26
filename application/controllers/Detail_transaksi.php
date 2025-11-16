<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Detail_transaksi extends CI_Controller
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
        $this->load->model('Detail_transaksi_model');
    }

    public function index($id_transaksi)
    {
        // Cek apakah user memiliki akses untuk melihat detail transaksi
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat detail transaksi.', 403, 'Akses Ditolak');
        }
        
        // Ambil detail transaksi berdasarkan id_transaksi
        $data['detail_transaksi'] = $this->Detail_transaksi_model->get_detail_transaksi($id_transaksi);

        // Memastikan data transaksi ada
        if (empty($data['detail_transaksi'])) {
            show_error('Data transaksi tidak ditemukan', 404);
            return;
        }

        // Simpan id_transaksi ke session
        $this->session->set_userdata('id_transaksi', $id_transaksi);

        // Render halaman
        $data['title'] = 'Detail Transaksi';
        $data['transaksi'] = $id_transaksi;
        $data['transaksi_id'] = $id_transaksi; // Tambahkan ini untuk konsistensi
        $data['user_role'] = $this->session->userdata('role');
        
        $this->load->view('Template/header', $data);
        $this->load->view('Template/sidebar', $data);
        $this->load->view('Template/topbar', $data);
        $this->load->view('Detail_transaksi/index', $data);
        $this->load->view('Template/footer');
    }

    public function tampil_bukti_pembayaran($id_transaksi)
    {
        // Cek apakah user memiliki akses untuk melihat bukti pembayaran
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk melihat bukti pembayaran.', 403, 'Akses Ditolak');
        }
        
        // Ambil detail transaksi berdasarkan id_transaksi
        $data['transaksi'] = $this->Detail_transaksi_model->get_detail_transaksi($id_transaksi);

        // Memastikan data transaksi ada
        if (empty($data['transaksi'])) {
            show_error('Data transaksi tidak ditemukan', 404);
            return;
        }

        // Ambil invoice dan tanggal dari transaksi pertama
        $data['invoice'] = $data['transaksi'][0]['invoice'];
        $data['tanggal'] = $data['transaksi'][0]['tanggal'];

        // Hitung total pembayaran
        $total = 0;
        foreach ($data['transaksi'] as $transaksi) {
            $total += $transaksi['total'];
        }
        $data['total'] = $total;

        // Menampilkan halaman bukti pembayaran tanpa mencetak
        $data['title'] = 'Bukti Pembayaran';
        $this->load->view('pembayaran/cetak_bukti_pembayaran', $data);
    }

    public function cetak_bukti($id_transaksi)
    {
        // Cek apakah user memiliki akses untuk mencetak bukti pembayaran
        if (!in_array($this->session->userdata('role'), ['admin', 'superadmin'])) {
            show_error('Anda tidak memiliki akses untuk mencetak bukti pembayaran.', 403, 'Akses Ditolak');
        }
        
        // Ambil detail transaksi berdasarkan id_transaksi
        $data['transaksi'] = $this->Detail_transaksi_model->get_detail_transaksi($id_transaksi);

        // Memastikan data transaksi ada
        if (empty($data['transaksi'])) {
            show_error('Data transaksi tidak ditemukan', 404);
            return;
        }

        // Ambil invoice dan tanggal dari transaksi pertama
        $data['invoice'] = $data['transaksi'][0]['invoice'];
        $data['tanggal'] = $data['transaksi'][0]['tanggal'];

        // Hitung total pembayaran
        $total = 0;
        foreach ($data['transaksi'] as $transaksi) {
            $total += $transaksi['total'];
        }
        $data['total'] = $total;

        // Menyiapkan HTML untuk PDF
        $html = $this->load->view('pembayaran/cetak_nota', $data, true);

        // Memuat mPDF (Jika menggunakan Composer, Anda tidak perlu menggunakan $this->load->library('mpdf'))
        require_once FCPATH . 'vendor/autoload.php'; // Memuat autoloader Composer

        // Membuat instance mPDF
        $mpdf = new \Mpdf\Mpdf();

        // Menulis HTML ke dalam PDF
        $mpdf->WriteHTML($html);

        // Menampilkan atau mendownload PDF
        $mpdf->Output('Bukti_Pembayaran.pdf', 'D');
    }
}