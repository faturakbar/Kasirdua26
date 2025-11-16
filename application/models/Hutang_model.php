<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hutang_model extends CI_Model {

    // ==================== HUTANG PRIBADI ====================
    
    public function get_hutang_pribadi() {
        $this->db->order_by('tanggal_hutang', 'DESC');
        return $this->db->get('hutang_pribadi')->result();
    }

    public function get_hutang_pribadi_by_id($id) {
        return $this->db->get_where('hutang_pribadi', array('id' => $id))->row();
    }

    public function insert_hutang_pribadi($data) {
        return $this->db->insert('hutang_pribadi', $data);
    }

    public function update_hutang_pribadi($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('hutang_pribadi', $data);
    }

    public function delete_hutang_pribadi($id) {
        $this->db->where('id', $id);
        return $this->db->delete('hutang_pribadi');
    }

    // ==================== HUTANG TOKO (PIUTANG) ====================

    public function get_hutang_toko() {
        $this->db->select('ht.*, 
                          (SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id) as total_dibayar,
                          ht.jumlah - COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id), 0) as sisa_piutang');
        $this->db->from('hutang_toko ht');
        $this->db->order_by('ht.tanggal_pinjam', 'DESC');
        return $this->db->get()->result();
    }

    public function get_hutang_toko_by_id($id) {
        $this->db->select('ht.*, 
                          (SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id) as total_dibayar,
                          ht.jumlah - COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id), 0) as sisa_piutang');
        $this->db->from('hutang_toko ht');
        $this->db->where('ht.id', $id);
        return $this->db->get()->row();
    }

    public function get_hutang_items($id_hutang) {
        return $this->db->get_where('hutang_toko_detail', array('id_hutang' => $id_hutang))->result();
    }

    public function insert_hutang_toko($data) {
        $insert_data = array(
            'nama_pelanggan' => $data['nama_pelanggan'],
            'tanggal_pinjam' => $data['tanggal_pinjam'],
            'keterangan' => $data['keterangan'],
            'jumlah' => $data['jumlah'],
            'status' => $data['status'],
            'created_at' => $data['created_at']
        );
        
        $this->db->insert('hutang_toko', $insert_data);
        return $this->db->insert_id();
    }

    public function update_hutang_toko_data($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('hutang_toko', $data);
    }

    public function update_hutang_toko($id, $data) {
        $this->db->where('id', $id);
        $result = $this->db->update('hutang_toko', $data);
        
        // Catat sebagai pendapatan jika status berubah menjadi LUNAS
        if (isset($data['status']) && $data['status'] == 'lunas') {
            $hutang = $this->get_hutang_toko_by_id($id);
            
            $invoice_pattern = 'PIUTANG-LUNAS-' . str_pad($id, 6, '0', STR_PAD_LEFT);
            $this->db->where('invoice', $invoice_pattern);
            $existing = $this->db->get('transaksi')->row();
            
            if (!$existing) {
                $transaksi_data = [
                    'invoice' => $invoice_pattern,
                    'tanggal' => $data['tanggal_bayar'] ?? date('Y-m-d H:i:s'),
                    'total' => $hutang->jumlah,
                    'dibayar' => $hutang->jumlah,
                    'kembalian' => 0
                ];
                
                $this->db->insert('transaksi', $transaksi_data);
                $transaksi_id = $this->db->insert_id();
                
                // Catat semua items dari detail
                $items = $this->get_hutang_items($id);
                foreach ($items as $item) {
                    $detail_data = [
                        'id_transaksi' => $transaksi_id,
                        'id_jasa' => $item->id_jasa,
                        'banyaknya' => $item->quantity,
                        'total' => $item->subtotal
                    ];
                    $this->db->insert('detail_transaksi', $detail_data);
                }
            }
        }
        
        return $result;
    }

    public function delete_hutang_toko($id) {
        // Hapus pembayaran terkait
        $this->db->where('id_hutang_toko', $id);
        $this->db->delete('pembayaran_piutang');
        
        // Hapus detail items
        $this->db->where('id_hutang', $id);
        $this->db->delete('hutang_toko_detail');
        
        // Hapus transaksi pendapatan piutang
        $invoice_pattern = 'PIUTANG-LUNAS-' . str_pad($id, 6, '0', STR_PAD_LEFT);
        $this->db->where('invoice', $invoice_pattern);
        $transaksi = $this->db->get('transaksi')->row();
        
        if ($transaksi) {
            $this->db->where('id_transaksi', $transaksi->id_transaksi);
            $this->db->delete('detail_transaksi');
            
            $this->db->where('id_transaksi', $transaksi->id_transaksi);
            $this->db->delete('transaksi');
        }
        
        // Hapus data hutang
        $this->db->where('id', $id);
        return $this->db->delete('hutang_toko');
    }

    // Method untuk pembayaran piutang
    public function get_riwayat_pembayaran($id_hutang_toko) {
        $this->db->where('id_hutang_toko', $id_hutang_toko);
        $this->db->order_by('tanggal_bayar', 'ASC');
        return $this->db->get('pembayaran_piutang')->result();
    }

    public function get_total_pembayaran($id_hutang_toko) {
        $this->db->select_sum('jumlah_bayar');
        $this->db->where('id_hutang_toko', $id_hutang_toko);
        $result = $this->db->get('pembayaran_piutang')->row();
        return $result->jumlah_bayar ?? 0;
    }

    public function catat_pembayaran_piutang($id_hutang_toko, $jumlah_bayar) {
        $pembayaran_data = [
            'id_hutang_toko' => $id_hutang_toko,
            'tanggal_bayar' => date('Y-m-d H:i:s'),
            'jumlah_bayar' => $jumlah_bayar,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->insert('pembayaran_piutang', $pembayaran_data);
    }

    // Method untuk autocomplete
    public function get_data_master_for_autocomplete($search_term = '') {
        $this->db->select('dm.id_jasa, dm.uraian, dm.ukuran, dm.harga, k.kategori, k.jenis as jenis_kategori');
        $this->db->from('data_master dm');
        $this->db->join('kategori k', 'dm.id_kategori = k.id_kategori');
        $this->db->group_start();
        $this->db->like('dm.uraian', $search_term);
        $this->db->or_like('k.kategori', $search_term);
        $this->db->or_like('dm.ukuran', $search_term);
        $this->db->group_end();
        $this->db->limit(20);
        return $this->db->get()->result_array();
    }

    public function get_data_master_by_id($id_jasa) {
        $this->db->select('dm.*, k.kategori, k.jenis as jenis_kategori');
        $this->db->from('data_master dm');
        $this->db->join('kategori k', 'dm.id_kategori = k.id_kategori');
        $this->db->where('dm.id_jasa', $id_jasa);
        return $this->db->get()->row_array();
    }

    // Method untuk data struk piutang
    public function get_data_struk_piutang($id_hutang) {
        $this->db->select('ht.*, 
                          (SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id) as total_dibayar,
                          ht.jumlah - COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran_piutang WHERE id_hutang_toko = ht.id), 0) as sisa_piutang');
        $this->db->from('hutang_toko ht');
        $this->db->where('ht.id', $id_hutang);
        $hutang = $this->db->get()->row();

        if ($hutang) {
            $items = $this->get_hutang_items($id_hutang);
            return [
                'hutang' => $hutang,
                'items' => $items
            ];
        }

        return null;
    }
}
?>