<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
    public function getAllpembayaran()
    {
        // Descending berdasarkan id_transaksi (terbaru dulu)
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get('transaksi')->result_array();
    }

    // Hapus pembayaran
    public function hapuspembayaran($id_transaksi)
    {
        $this->db->delete('transaksi', ['id_transaksi' => $id_transaksi]);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('pembayaran');
    }

    public function getTransaksiById($id_transaksi)
    {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->get('transaksi')->row_array();
    }

    public function getDetailTransaksi($id_transaksi)
    {
        $this->db->select('dt.*, dm.uraian, dm.ukuran, k.kategori');
        $this->db->from('detail_transaksi dt');
        $this->db->join('data_master dm', 'dt.id_jasa = dm.id_jasa', 'left');
        $this->db->join('kategori k', 'dm.id_kategori = k.id_kategori', 'left');
        $this->db->where('dt.id_transaksi', $id_transaksi);
        $this->db->order_by('dt.id_detail', 'ASC'); // Urutkan detail secara ascending
        return $this->db->get()->result_array();
    }

    public function getPembayaranByDateRange($tanggal_awal, $tanggal_akhir)
    {
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        $this->db->order_by('tanggal', 'DESC'); // Descending berdasarkan tanggal
        $this->db->order_by('id_transaksi', 'DESC'); // Secondary order by id
        return $this->db->get('transaksi')->result_array();
    }

    public function getTotalPendapatan()
    {
        $this->db->select_sum('total');
        $result = $this->db->get('transaksi')->row_array();
        return $result['total'] ? $result['total'] : 0;
    }

    public function getTotalPendapatanByDateRange($tanggal_awal, $tanggal_akhir)
    {
        $this->db->select_sum('total');
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        $result = $this->db->get('transaksi')->row_array();
        return $result['total'] ? $result['total'] : 0;
    }

    public function getTotalPendapatanByDate($tanggal)
    {
        $this->db->select_sum('total');
        $this->db->where('DATE(tanggal)', $tanggal);
        $result = $this->db->get('transaksi')->row_array();
        return $result['total'] ? $result['total'] : 0;
    }

    // Method baru untuk mendapatkan pembayaran dengan pagination
    public function getPembayaranPaginated($limit, $start)
    {
        $this->db->order_by('id_transaksi', 'DESC');
        $this->db->limit($limit, $start);
        return $this->db->get('transaksi')->result_array();
    }

    // Method untuk menghitung total rows (untuk pagination)
    public function countAllPembayaran()
    {
        return $this->db->count_all('transaksi');
    }

    // Method untuk mencari pembayaran
    public function searchPembayaran($keyword)
    {
        $this->db->group_start();
        $this->db->like('invoice', $keyword);
        $this->db->or_like('total', $keyword);
        $this->db->or_like('dibayar', $keyword);
        $this->db->or_like('kembalian', $keyword);
        $this->db->group_end();
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get('transaksi')->result_array();
    }

    // Method untuk mendapatkan pembayaran terbaru (limit)
    public function getPembayaranTerbaru($limit = 10)
    {
        $this->db->order_by('id_transaksi', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('transaksi')->result_array();
    }

    // Method untuk statistik pembayaran
    public function getStatistikPembayaran()
    {
        $statistik = [];

        // Total transaksi hari ini
        $this->db->where('DATE(tanggal)', date('Y-m-d'));
        $statistik['hari_ini'] = $this->db->count_all_results('transaksi');

        // Total pendapatan hari ini
        $this->db->select_sum('total');
        $this->db->where('DATE(tanggal)', date('Y-m-d'));
        $result = $this->db->get('transaksi')->row_array();
        $statistik['pendapatan_hari_ini'] = $result['total'] ? $result['total'] : 0;

        // Total transaksi bulan ini
        $this->db->where('YEAR(tanggal)', date('Y'));
        $this->db->where('MONTH(tanggal)', date('m'));
        $statistik['bulan_ini'] = $this->db->count_all_results('transaksi');

        // Total pendapatan bulan ini
        $this->db->select_sum('total');
        $this->db->where('YEAR(tanggal)', date('Y'));
        $this->db->where('MONTH(tanggal)', date('m'));
        $result = $this->db->get('transaksi')->row_array();
        $statistik['pendapatan_bulan_ini'] = $result['total'] ? $result['total'] : 0;

        return $statistik;
    }

    // METHOD BARU: Get pembayaran dengan sorting yang lebih konsisten
    public function getAllPembayaranSorted()
    {
        // Urutkan berdasarkan tanggal DESC dulu, kemudian id_transaksi DESC
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get('transaksi')->result_array();
    }

    // METHOD BARU: Get pembayaran dengan filter dan sorting
    public function getPembayaranWithSorting($sort_by = 'id_transaksi', $sort_order = 'DESC')
    {
        $this->db->order_by($sort_by, $sort_order);
        return $this->db->get('transaksi')->result_array();
    }

    // METHOD BARU: Get pembayaran terbaru berdasarkan tanggal
    public function getPembayaranTerbaruByDate($limit = 10)
    {
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id_transaksi', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('transaksi')->result_array();
    }

    // METHOD BARU: Get pembayaran hari ini (untuk dashboard)
    public function getPembayaranHariIni()
    {
        $this->db->where('DATE(tanggal)', date('Y-m-d'));
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get('transaksi')->result_array();
    }

    // METHOD BARU: Get pembayaran bulan ini
    public function getPembayaranBulanIni()
    {
        $this->db->where('YEAR(tanggal)', date('Y'));
        $this->db->where('MONTH(tanggal)', date('m'));
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id_transaksi', 'DESC');
        return $this->db->get('transaksi')->result_array();
    }
    // Di Pembayaran_model.php
public function get_pembayaran_serverside($start, $length, $search)
{
    $this->db->select('*');
    $this->db->from('transaksi');
    
    if(!empty($search)) {
        $this->db->group_start();
        $this->db->like('invoice', $search);
        $this->db->or_like('total', $search);
        $this->db->or_like('dibayar', $search);
        $this->db->group_end();
    }
    
    $this->db->order_by('id_transaksi', 'DESC');
    $this->db->limit($length, $start);
    
    return $this->db->get()->result_array();
}

public function count_all_pembayaran()
{
    return $this->db->count_all('transaksi');
}

public function count_filtered_pembayaran($search)
{
    $this->db->from('transaksi');
    
    if(!empty($search)) {
        $this->db->group_start();
        $this->db->like('invoice', $search);
        $this->db->or_like('total', $search);
        $this->db->or_like('dibayar', $search);
        $this->db->group_end();
    }
    
    return $this->db->count_all_results();
}
public function get_total_pendapatan()
{
    $this->db->select_sum('total');
    $result = $this->db->get('transaksi')->row_array();
    return $result['total'] ? $result['total'] : 0;
}

public function get_total_kembalian()
{
    $this->db->select_sum('kembalian');
    $result = $this->db->get('transaksi')->row_array();
    return $result['kembalian'] ? $result['kembalian'] : 0;
}

public function get_rata_rata_transaksi()
{
    $this->db->select_avg('total');
    $result = $this->db->get('transaksi')->row_array();
    return $result['total'] ? $result['total'] : 0;
}
}