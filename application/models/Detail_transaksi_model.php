<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Detail_transaksi_model extends CI_Model
{


    public function get_detail_transaksi($id_transaksi)
    {
        $this->db->select('detail_transaksi.*, data_master.uraian, transaksi.invoice, detail_transaksi.total, transaksi.tanggal, data_master.harga, kategori.kategori, data_master.ukuran');  // Pilih kolom yang ingin ditampilkan
        $this->db->from('detail_transaksi');  // Mulai dari tabel detail_transaksi
        $this->db->join('data_master', 'data_master.id_jasa = detail_transaksi.id_jasa', 'left');
        $this->db->join('transaksi', 'transaksi.id_transaksi = detail_transaksi.id_transaksi', 'left');
        $this->db->join('kategori', 'data_master.id_kategori = kategori.id_kategori', 'left');
        $this->db->where('detail_transaksi.id_transaksi', $id_transaksi);
        $this->db->order_by('detail_transaksi.id_transaksi', 'DESC');

        // Jalankan query dan ambil hasilnya
        return $this->db->get()->result_array();
    }
}
