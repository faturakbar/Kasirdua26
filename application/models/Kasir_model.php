<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kasir_model extends CI_Model
{
    public function getAllDataKasir()
    {
        return $this->db->select('kasir.*, data_master.uraian, data_master.ukuran, data_master.harga, kategori.kategori, kategori.jenis as jenis_kategori')
            ->from('kasir')
            ->join('data_master', 'kasir.id_jasa = data_master.id_jasa')
            ->join('kategori', 'data_master.id_kategori = kategori.id_kategori')
            ->order_by('kasir.id_kasir', 'DESC')
            ->get()
            ->result_array();
    }

 public function generateInvoiceNumber()
{
    // Method 1: Cari invoice terakhir berdasarkan ID (lebih reliable)
    $this->db->select('invoice');
    $this->db->order_by('id_transaksi', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get('transaksi');
    
    if ($query->num_rows() > 0) {
        $last_invoice = $query->row()->invoice;
        
        // Extract angka dari invoice terakhir
        if (preg_match('/INV(\d+)/', $last_invoice, $matches)) {
            $last_number = (int)$matches[1];
            $new_number = $last_number + 1;
        } else {
            // Jika format tidak sesuai, cari max number
            $this->db->select('MAX(CAST(SUBSTRING(invoice, 4) AS UNSIGNED)) as max_number');
            $this->db->like('invoice', 'INV', 'after');
            $max_query = $this->db->get('transaksi');
            $new_number = ($max_query->row()->max_number ?: 0) + 1;
        }
    } else {
        $new_number = 1;
    }
    
    return 'INV' . str_pad($new_number, 6, '0', STR_PAD_LEFT);
}

    public function getUraianByKategori($id_kategori)
    {
        $this->db->select('data_master.*, kategori.jenis as jenis_kategori, kategori.kategori as nama_kategori');
        $this->db->from('data_master');
        $this->db->join('kategori', 'data_master.id_kategori = kategori.id_kategori');
        $this->db->where('data_master.id_kategori', $id_kategori);
        return $this->db->get()->result_array();
    }

    public function getDataMasterById($id_jasa)
    {
        $this->db->select('data_master.*, kategori.jenis, kategori.kategori as nama_kategori');
        $this->db->from('data_master');
        $this->db->join('kategori', 'data_master.id_kategori = kategori.id_kategori');
        $this->db->where('data_master.id_jasa', $id_jasa);
        return $this->db->get()->row_array();
    }

    public function getIdJasaByKategori($id_kategori)
    {
        return $this->db->select('id_jasa')
            ->from('data_master')
            ->where('id_kategori', $id_kategori)
            ->order_by('id_jasa', 'ASC')
            ->limit(1)
            ->get()
            ->row_array();
    }

    public function tambah_data_kasir()
    {
        $id_jasa = $this->input->post('id_jasa', true);
        $data_master = $this->getDataMasterById($id_jasa);
        
        if (!$data_master) {
            return false;
        }

        $harga = (float) $data_master['harga'];
        $banyaknya = (float) $this->input->post('banyaknya', true);
        $jumlah = $harga * $banyaknya;

        $data = [
            "id_jasa" => $id_jasa,
            "tanggal" => $this->input->post('tanggal', true),
            "banyaknya" => $banyaknya,
            "jumlah" => $jumlah
        ];

        return $this->db->insert('kasir', $data);
    }

    public function hapus_kasir($id_kasir)
    {
        return $this->db->delete('kasir', ['id_kasir' => $id_kasir]);
    }

    public function getTotalKasir()
    {
        $this->db->select_sum('jumlah');
        $query = $this->db->get('kasir');
        return $query->row()->jumlah ?? 0;
    }
    public function getDataMasterByBarcode($barcode)
{
    $this->db->select('data_master.*, kategori.jenis, kategori.kategori as nama_kategori');
    $this->db->from('data_master');
    $this->db->join('kategori', 'data_master.id_kategori = kategori.id_kategori');
    $this->db->where('data_master.barcode', $barcode);
    return $this->db->get()->row_array();
}

public function updateQuantity($id_kasir, $banyaknya)
{
    // Ambil data kasir untuk mendapatkan harga
    $kasir_data = $this->db->get_where('kasir', ['id_kasir' => $id_kasir])->row_array();
    
    if (!$kasir_data) {
        return false;
    }

    // Ambil harga dari data_master
    $data_master = $this->getDataMasterById($kasir_data['id_jasa']);
    $harga = (float) $data_master['harga'];
    
    // Hitung jumlah baru
    $jumlah = $harga * $banyaknya;

    $data = [
        "banyaknya" => $banyaknya,
        "jumlah" => $jumlah
    ];

    return $this->db->where('id_kasir', $id_kasir)->update('kasir', $data);
}

public function checkItemExists($id_jasa)
{
    return $this->db->get_where('kasir', ['id_jasa' => $id_jasa])->row_array();
}

public function updateItemQuantity($id_kasir, $banyaknya)
{
    $current_data = $this->db->get_where('kasir', ['id_kasir' => $id_kasir])->row_array();
    $new_quantity = $current_data['banyaknya'] + $banyaknya;
    
    return $this->updateQuantity($id_kasir, $new_quantity);
}
}