<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    protected $table_transaksi = 'transaksi';
    protected $table_pengeluaran = 'pengeluaran';

    public function getChartData()
    {
        // Data untuk 12 bulan terakhir
        $labels = [];
        $pembayaran_data = [];
        $pengeluaran_data = [];
        $saldo_data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $tahun = date('Y', strtotime($date));
            $bulan = date('m', strtotime($date));
            
            $labels[] = date('M Y', strtotime($date));
            
            // DEBUG: Tampilkan periode yang dicek
            echo "<!-- Checking period: $tahun-$bulan -->";
            
            // Pembayaran (transaksi) - PERBAIKAN QUERY
            $pembayaran_result = $this->db->query("
                SELECT COALESCE(SUM(total), 0) as total 
                FROM {$this->table_transaksi} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ", [$tahun, $bulan])->row();
            
            $pembayaran = $pembayaran_result ? $pembayaran_result->total : 0;
            
            // DEBUG: Tampilkan hasil query pembayaran
            echo "<!-- Pembayaran $tahun-$bulan: $pembayaran -->";
            
            // Pengeluaran
            $pengeluaran_result = $this->db->query("
                SELECT COALESCE(SUM(jumlah), 0) as total 
                FROM {$this->table_pengeluaran} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ", [$tahun, $bulan])->row();
            
            $pengeluaran = $pengeluaran_result ? $pengeluaran_result->total : 0;
            
            // DEBUG: Tampilkan hasil query pengeluaran
            echo "<!-- Pengeluaran $tahun-$bulan: $pengeluaran -->";
            
            $pembayaran_data[] = (float)$pembayaran;
            $pengeluaran_data[] = (float)$pengeluaran;
            $saldo_data[] = (float)($pembayaran - $pengeluaran);
        }

        return [
            'labels' => $labels,
            'pembayaran' => $pembayaran_data,
            'pengeluaran' => $pengeluaran_data,
            'saldo' => $saldo_data
        ];
    }

    // Method lainnya tetap sama...
    public function getSaldoBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');
        
        $pembayaran = $this->db->query("
            SELECT COALESCE(SUM(total), 0) as total 
            FROM {$this->table_transaksi} 
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", [$tahun, $bulan])->row()->total;
        
        $pengeluaran = $this->db->query("
            SELECT COALESCE(SUM(jumlah), 0) as total 
            FROM {$this->table_pengeluaran} 
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", [$tahun, $bulan])->row()->total;
        
        return $pembayaran - $pengeluaran;
    }

    public function getTotalPembayaranBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');
        
        $result = $this->db->query("
            SELECT COALESCE(SUM(total), 0) as total 
            FROM {$this->table_transaksi} 
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", [$tahun, $bulan])->row();
        
        return $result ? $result->total : 0;
    }

    public function getTotalPengeluaranBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');
        
        $result = $this->db->query("
            SELECT COALESCE(SUM(jumlah), 0) as total 
            FROM {$this->table_pengeluaran} 
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", [$tahun, $bulan])->row();
        
        return $result ? $result->total : 0;
    }

    public function getTotalTransaksiBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');
        
        $result = $this->db->query("
            SELECT COUNT(*) as total 
            FROM {$this->table_transaksi} 
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", [$tahun, $bulan])->row();
        
        return $result ? $result->total : 0;
    }

    public function getTopProducts($limit = 5)
    {
        $tahun = date('Y');
        $bulan = date('m');
        
        $query = $this->db->query("
            SELECT 
                dm.uraian,
                k.kategori as nama_kategori,
                SUM(dt.banyaknya) as total_terjual,
                SUM(dt.total) as total_pendapatan
            FROM detail_transaksi dt
            JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
            JOIN data_master dm ON dt.id_jasa = dm.id_jasa
            JOIN kategori k ON dm.id_kategori = k.id_kategori
            WHERE YEAR(t.tanggal) = ? AND MONTH(t.tanggal) = ?
            GROUP BY dt.id_jasa, dm.uraian, k.kategori
            HAVING total_terjual > 0
            ORDER BY total_terjual DESC, total_pendapatan DESC
            LIMIT ?
        ", [$tahun, $bulan, $limit]);

        return $query->result_array();
    }
}