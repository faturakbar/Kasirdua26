<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Saldo_model extends CI_Model
{
    protected $table_transaksi = 'transaksi';
    protected $table_pengeluaran = 'pengeluaran';

    public function getSaldoHarianBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');

        // Query untuk mendapatkan total pembayaran (total) per hari bulan ini
        $query_pembayaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(total) as total_pembayaran
            FROM {$this->table_transaksi}
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            GROUP BY tanggal
            ORDER BY tanggal DESC
        ", array($tahun, $bulan))->result_array();

        // Query untuk mendapatkan total pengeluaran per hari bulan ini
        $query_pengeluaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(jumlah) as total_pengeluaran
            FROM {$this->table_pengeluaran}
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            GROUP BY tanggal
            ORDER BY tanggal DESC
        ", array($tahun, $bulan))->result_array();

        // Gabungkan data
        $saldo_harian = [];

        // Proses data pembayaran
        foreach ($query_pembayaran as $pembayaran) {
            $tanggal = $pembayaran['tanggal'];
            $saldo_harian[$tanggal] = [
                'tanggal' => $tanggal,
                'total_pembayaran' => $pembayaran['total_pembayaran'],
                'total_pengeluaran' => 0,
                'saldo' => $pembayaran['total_pembayaran']
            ];
        }

        // Proses data pengeluaran
        foreach ($query_pengeluaran as $pengeluaran) {
            $tanggal = $pengeluaran['tanggal'];
            if (isset($saldo_harian[$tanggal])) {
                $saldo_harian[$tanggal]['total_pengeluaran'] = $pengeluaran['total_pengeluaran'];
                $saldo_harian[$tanggal]['saldo'] = $saldo_harian[$tanggal]['total_pembayaran'] - $pengeluaran['total_pengeluaran'];
            } else {
                $saldo_harian[$tanggal] = [
                    'tanggal' => $tanggal,
                    'total_pembayaran' => 0,
                    'total_pengeluaran' => $pengeluaran['total_pengeluaran'],
                    'saldo' => -$pengeluaran['total_pengeluaran']
                ];
            }
        }

        // Urutkan berdasarkan tanggal (terbaru dulu)
        krsort($saldo_harian);

        return array_values($saldo_harian);
    }

   public function getSaldoPerBulan()
{
    // Query untuk mendapatkan total pembayaran (total) per bulan dari tabel transaksi
    $query_pembayaran = $this->db->query("
        SELECT 
            YEAR(tanggal) as tahun,
            MONTH(tanggal) as bulan,
            SUM(total) as total_pembayaran
        FROM {$this->table_transaksi}
        GROUP BY YEAR(tanggal), MONTH(tanggal)
        ORDER BY tahun DESC, bulan DESC
    ")->result_array();

    // Query untuk mendapatkan total pengeluaran per bulan
    $query_pengeluaran = $this->db->query("
        SELECT 
            YEAR(tanggal) as tahun,
            MONTH(tanggal) as bulan,
            SUM(jumlah) as total_pengeluaran
        FROM {$this->table_pengeluaran}
        GROUP BY YEAR(tanggal), MONTH(tanggal)
        ORDER BY tahun DESC, bulan DESC
    ")->result_array();

    // Gabungkan data
    $saldo = [];

    // Proses data pembayaran
    foreach ($query_pembayaran as $pembayaran) {
        $key = $pembayaran['tahun'] . '-' . sprintf('%02d', $pembayaran['bulan']);
        $saldo[$key] = [
            'tahun' => $pembayaran['tahun'],
            'bulan' => $pembayaran['bulan'],
            'total_pembayaran' => $pembayaran['total_pembayaran'] ?: 0,
            'total_pengeluaran' => 0,
            'saldo' => $pembayaran['total_pembayaran'] ?: 0
        ];
    }

    // Proses data pengeluaran
    foreach ($query_pengeluaran as $pengeluaran) {
        $key = $pengeluaran['tahun'] . '-' . sprintf('%02d', $pengeluaran['bulan']);
        if (isset($saldo[$key])) {
            $saldo[$key]['total_pengeluaran'] = $pengeluaran['total_pengeluaran'] ?: 0;
            $saldo[$key]['saldo'] = $saldo[$key]['total_pembayaran'] - $pengeluaran['total_pengeluaran'];
        } else {
            $saldo[$key] = [
                'tahun' => $pengeluaran['tahun'],
                'bulan' => $pengeluaran['bulan'],
                'total_pembayaran' => 0,
                'total_pengeluaran' => $pengeluaran['total_pengeluaran'] ?: 0,
                'saldo' => - ($pengeluaran['total_pengeluaran'] ?: 0)
            ];
        }
    }

    // Urutkan berdasarkan tahun dan bulan secara DESCENDING (terbaru dulu)
    krsort($saldo);

    return array_values($saldo);
}

    public function getSaldoHarian($tanggal = null)
    {
        if (!$tanggal) {
            $tanggal = date('Y-m-d');
        }

        // Query untuk mendapatkan total pembayaran (total) per hari dari tabel transaksi
        $query_pembayaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(total) as total_pembayaran
            FROM {$this->table_transaksi}
            WHERE tanggal = ?
            GROUP BY tanggal
        ", array($tanggal))->row_array();

        // Query untuk mendapatkan total pengeluaran per hari
        $query_pengeluaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(jumlah) as total_pengeluaran
            FROM {$this->table_pengeluaran}
            WHERE tanggal = ?
            GROUP BY tanggal
        ", array($tanggal))->row_array();

        $total_pembayaran = $query_pembayaran ? $query_pembayaran['total_pembayaran'] : 0;
        $total_pengeluaran = $query_pengeluaran ? $query_pengeluaran['total_pengeluaran'] : 0;
        $saldo = $total_pembayaran - $total_pengeluaran;

        return [
            'tanggal' => $tanggal,
            'total_pembayaran' => $total_pembayaran,
            'total_pengeluaran' => $total_pengeluaran,
            'saldo' => $saldo
        ];
    }

    public function getAllSaldoHarian()
    {
        // Query untuk mendapatkan total pembayaran (total) per hari
        $query_pembayaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(total) as total_pembayaran
            FROM {$this->table_transaksi}
            GROUP BY tanggal
            ORDER BY tanggal DESC
        ")->result_array();

        // Query untuk mendapatkan total pengeluaran per hari
        $query_pengeluaran = $this->db->query("
            SELECT 
                tanggal,
                SUM(jumlah) as total_pengeluaran
            FROM {$this->table_pengeluaran}
            GROUP BY tanggal
            ORDER BY tanggal DESC
        ")->result_array();

        // Gabungkan data
        $saldo_harian = [];

        // Proses data pembayaran
        foreach ($query_pembayaran as $pembayaran) {
            $tanggal = $pembayaran['tanggal'];
            $saldo_harian[$tanggal] = [
                'tanggal' => $tanggal,
                'total_pembayaran' => $pembayaran['total_pembayaran'],
                'total_pengeluaran' => 0,
                'saldo' => $pembayaran['total_pembayaran']
            ];
        }

        // Proses data pengeluaran
        foreach ($query_pengeluaran as $pengeluaran) {
            $tanggal = $pengeluaran['tanggal'];
            if (isset($saldo_harian[$tanggal])) {
                $saldo_harian[$tanggal]['total_pengeluaran'] = $pengeluaran['total_pengeluaran'];
                $saldo_harian[$tanggal]['saldo'] = $saldo_harian[$tanggal]['total_pembayaran'] - $pengeluaran['total_pengeluaran'];
            } else {
                $saldo_harian[$tanggal] = [
                    'tanggal' => $tanggal,
                    'total_pembayaran' => 0,
                    'total_pengeluaran' => $pengeluaran['total_pengeluaran'],
                    'saldo' => -$pengeluaran['total_pengeluaran']
                ];
            }
        }

        // Urutkan berdasarkan tanggal (terbaru dulu)
        krsort($saldo_harian);

        return array_values($saldo_harian);
    }

    public function getDetailSaldoHarian($tanggal)
    {
        try {
            $data = [];

            // Get pembayaran hari ini dari tabel transaksi
            $data['pembayaran'] = $this->db->query("
                SELECT * FROM {$this->table_transaksi}
                WHERE tanggal = ?
                ORDER BY id_transaksi DESC
            ", array($tanggal))->result_array();

            // Get pengeluaran hari ini
            $data['pengeluaran'] = $this->db->query("
                SELECT * FROM {$this->table_pengeluaran}
                WHERE tanggal = ?
                ORDER BY id_pengeluaran DESC
            ", array($tanggal))->result_array();

            // Hitung total pembayaran (total)
            $data['total_pembayaran'] = $this->db->query("
                SELECT COALESCE(SUM(total), 0) as total
                FROM {$this->table_transaksi}
                WHERE tanggal = ?
            ", array($tanggal))->row()->total;

            $data['total_pengeluaran'] = $this->db->query("
                SELECT COALESCE(SUM(jumlah), 0) as total
                FROM {$this->table_pengeluaran}
                WHERE tanggal = ?
            ", array($tanggal))->row()->total;

            $data['saldo'] = $data['total_pembayaran'] - $data['total_pengeluaran'];

            return $data;
            
        } catch (Exception $e) {
            log_message('error', 'Error getDetailSaldoHarian: ' . $e->getMessage());
            return [
                'pembayaran' => [],
                'pengeluaran' => [],
                'total_pembayaran' => 0,
                'total_pengeluaran' => 0,
                'saldo' => 0
            ];
        }
    }

    public function getDetailSaldoBulanan($tahun, $bulan)
    {
        try {
            $data = [];

            // Get pembayaran bulan ini dari tabel transaksi
            $data['pembayaran'] = $this->db->query("
                SELECT * FROM {$this->table_transaksi}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                ORDER BY tanggal DESC, id_transaksi DESC
            ", array($tahun, $bulan))->result_array();

            // Get pengeluaran bulan ini
            $data['pengeluaran'] = $this->db->query("
                SELECT * FROM {$this->table_pengeluaran}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                ORDER BY tanggal DESC, id_pengeluaran DESC
            ", array($tahun, $bulan))->result_array();

            // Hitung total pembayaran (total)
            $data['total_pembayaran'] = $this->db->query("
                SELECT COALESCE(SUM(total), 0) as total
                FROM {$this->table_transaksi}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ", array($tahun, $bulan))->row()->total;

            $data['total_pengeluaran'] = $this->db->query("
                SELECT COALESCE(SUM(jumlah), 0) as total
                FROM {$this->table_pengeluaran}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ", array($tahun, $bulan))->row()->total;

            $data['saldo'] = $data['total_pembayaran'] - $data['total_pengeluaran'];

            return $data;
            
        } catch (Exception $e) {
            log_message('error', 'Error getDetailSaldoBulanan: ' . $e->getMessage());
            return [
                'pembayaran' => [],
                'pengeluaran' => [],
                'total_pembayaran' => 0,
                'total_pengeluaran' => 0,
                'saldo' => 0
            ];
        }
    }

    public function getSaldoBulanan($tahun, $bulan)
    {
        $total_pembayaran = $this->db->query("
            SELECT COALESCE(SUM(total), 0) as total
            FROM {$this->table_transaksi}
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", array($tahun, $bulan))->row()->total;

        $total_pengeluaran = $this->db->query("
            SELECT COALESCE(SUM(jumlah), 0) as total
            FROM {$this->table_pengeluaran}
            WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
        ", array($tahun, $bulan))->row()->total;

        return [
            'total_pembayaran' => $total_pembayaran,
            'total_pengeluaran' => $total_pengeluaran,
            'saldo' => $total_pembayaran - $total_pengeluaran
        ];
    }

    public function getHariAktifBulanIni()
    {
        $tahun = date('Y');
        $bulan = date('m');

        $result = $this->db->query("
            SELECT COUNT(DISTINCT tanggal) as hari_aktif
            FROM (
                SELECT tanggal FROM {$this->table_transaksi} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                UNION 
                SELECT tanggal FROM {$this->table_pengeluaran} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ) as combined_dates
        ", array($tahun, $bulan, $tahun, $bulan))->row();

        return $result ? $result->hari_aktif : 0;
    }

    public function getRataRataHarian()
{
    $tahun = date('Y');
    $bulan = date('m');

    $result = $this->db->query("
        SELECT COALESCE(AVG(daily_total), 0) as rata_rata
        FROM (
            SELECT 
                dates.tanggal,
                (COALESCE(t_pembayaran.total_pembayaran, 0) - COALESCE(t_pengeluaran.total_pengeluaran, 0)) as daily_total
            FROM (
                SELECT DISTINCT tanggal 
                FROM {$this->table_transaksi} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                UNION 
                SELECT DISTINCT tanggal 
                FROM {$this->table_pengeluaran} 
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
            ) as dates
            LEFT JOIN (
                SELECT tanggal, SUM(total) as total_pembayaran
                FROM {$this->table_transaksi}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                GROUP BY tanggal
            ) as t_pembayaran ON dates.tanggal = t_pembayaran.tanggal
            LEFT JOIN (
                SELECT tanggal, SUM(jumlah) as total_pengeluaran
                FROM {$this->table_pengeluaran}
                WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
                GROUP BY tanggal
            ) as t_pengeluaran ON dates.tanggal = t_pengeluaran.tanggal
        ) as daily_totals
    ", array($tahun, $bulan, $tahun, $bulan, $tahun, $bulan, $tahun, $bulan))->row();

    return $result ? $result->rata_rata : 0;
}

    public function getChartData7Hari()
    {
        $labels = [];
        $pendapatan = [];
        $pengeluaran = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d M', strtotime($date));
            
            $pendapatan_day = $this->db->query("
                SELECT COALESCE(SUM(total), 0) as total
                FROM {$this->table_transaksi}
                WHERE tanggal = ?
            ", array($date))->row()->total;
            
            $pengeluaran_day = $this->db->query("
                SELECT COALESCE(SUM(jumlah), 0) as total
                FROM {$this->table_pengeluaran}
                WHERE tanggal = ?
            ", array($date))->row()->total;

            $pendapatan[] = (float)$pendapatan_day;
            $pengeluaran[] = (float)$pengeluaran_day;
        }

        return [
            'labels' => $labels,
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran
        ];
    }

    public function getTrendData6Bulan()
    {
        $labels = [];
        $pendapatan = [];
        $pengeluaran = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $tahun = date('Y', strtotime($date));
            $bulan = date('m', strtotime($date));
            
            $labels[] = date('M Y', strtotime($date));
            
            $data_bulan = $this->getSaldoBulanan($tahun, $bulan);
            $pendapatan[] = (float)$data_bulan['total_pembayaran'];
            $pengeluaran[] = (float)$data_bulan['total_pengeluaran'];
        }

        return [
            'labels' => $labels,
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran
        ];
    }

    public function getProgressPendapatan()
    {
        $current_month = $this->getSaldoBulanan(date('Y'), date('m'));
        $target = 10000000; // Target 10 juta
        $progress = $target > 0 ? ($current_month['total_pembayaran'] / $target) * 100 : 0;
        return min($progress, 100);
    }

    public function getProgressPengeluaran()
    {
        $current_month = $this->getSaldoBulanan(date('Y'), date('m'));
        $budget = 5000000; // Budget 5 juta
        $progress = $budget > 0 ? ($current_month['total_pengeluaran'] / $budget) * 100 : 0;
        return min($progress, 100);
    }

    public function getProgressPendapatanBulanLalu()
    {
        $last_month = date('m', strtotime('-1 month'));
        $last_year = date('Y', strtotime('-1 month'));
        $last_month_data = $this->getSaldoBulanan($last_year, $last_month);
        $target = 10000000;
        $progress = $target > 0 ? ($last_month_data['total_pembayaran'] / $target) * 100 : 0;
        return min($progress, 100);
    }

    public function getProgressPengeluaranBulanLalu()
    {
        $last_month = date('m', strtotime('-1 month'));
        $last_year = date('Y', strtotime('-1 month'));
        $last_month_data = $this->getSaldoBulanan($last_year, $last_month);
        $budget = 5000000;
        $progress = $budget > 0 ? ($last_month_data['total_pengeluaran'] / $budget) * 100 : 0;
        return min($progress, 100);
    }

    public function getAnalyticsData()
    {
        $current_month = date('m');
        $current_year = date('Y');
        $last_month = date('m', strtotime('-1 month'));
        $last_year = date('Y', strtotime('-1 month'));

        // Data bulan ini
        $bulan_ini = $this->getSaldoBulanan($current_year, $current_month);
        $bulan_lalu = $this->getSaldoBulanan($last_year, $last_month);

        // Growth calculation
        $growth_pendapatan = $bulan_lalu['total_pembayaran'] > 0 ? 
            (($bulan_ini['total_pembayaran'] - $bulan_lalu['total_pembayaran']) / $bulan_lalu['total_pembayaran'] * 100) : 0;
        
        $growth_pengeluaran = $bulan_lalu['total_pengeluaran'] > 0 ? 
            (($bulan_ini['total_pengeluaran'] - $bulan_lalu['total_pengeluaran']) / $bulan_lalu['total_pengeluaran'] * 100) : 0;

        // Chart data - 7 hari terakhir
        $chart_data = $this->getChartData7Hari();

        // Trend data - 6 bulan terakhir
        $trend_data = $this->getTrendData6Bulan();

        return [
            'total_pendapatan_bulan_ini' => $bulan_ini['total_pembayaran'],
            'total_pengeluaran_bulan_ini' => $bulan_ini['total_pengeluaran'],
            'saldo_bulan_ini' => $bulan_ini['saldo'],
            'hari_aktif_bulan_ini' => $this->getHariAktifBulanIni(),
            
            'total_pendapatan_bulan_lalu' => $bulan_lalu['total_pembayaran'],
            'total_pengeluaran_bulan_lalu' => $bulan_lalu['total_pengeluaran'],
            'saldo_bulan_lalu' => $bulan_lalu['saldo'],
            
            'growth_pendapatan' => $growth_pendapatan,
            'growth_pengeluaran' => $growth_pengeluaran,
            
            'profit_margin' => $bulan_ini['total_pembayaran'] > 0 ? 
                ($bulan_ini['saldo'] / $bulan_ini['total_pembayaran'] * 100) : 0,
            'expense_ratio' => $bulan_ini['total_pembayaran'] > 0 ? 
                ($bulan_ini['total_pengeluaran'] / $bulan_ini['total_pembayaran'] * 100) : 0,
            'rata_rata_harian' => $this->getRataRataHarian(),
            
            'chart_labels' => $chart_data['labels'],
            'chart_pendapatan' => $chart_data['pendapatan'],
            'chart_pengeluaran' => $chart_data['pengeluaran'],
            
            'trend_labels' => $trend_data['labels'],
            'trend_pendapatan' => $trend_data['pendapatan'],
            'trend_pengeluaran' => $trend_data['pengeluaran'],
            
            'progress_pendapatan' => $this->getProgressPendapatan(),
            'progress_pengeluaran' => $this->getProgressPengeluaran(),
            'progress_pendapatan_bulan_lalu' => $this->getProgressPendapatanBulanLalu(),
            'progress_pengeluaran_bulan_lalu' => $this->getProgressPengeluaranBulanLalu()
        ];
    }

    public function getQuickStats($date)
    {
        $detail = $this->getDetailSaldoHarian($date);
        
        $html = '
        <div class="quick-stats-grid">
            <div class="quick-stat-item">
                <div class="quick-stat-value text-success">Rp ' . number_format($detail['total_pembayaran'], 0, ',', '.') . '</div>
                <div class="quick-stat-label">Total Pendapatan</div>
            </div>
            <div class="quick-stat-item">
                <div class="quick-stat-value text-danger">Rp ' . number_format($detail['total_pengeluaran'], 0, ',', '.') . '</div>
                <div class="quick-stat-label">Total Pengeluaran</div>
            </div>
            <div class="quick-stat-item">
                <div class="quick-stat-value ' . ($detail['saldo'] >= 0 ? 'text-success' : 'text-danger') . '">
                    Rp ' . number_format($detail['saldo'], 0, ',', '.') . '
                </div>
                <div class="quick-stat-label">Saldo Bersih</div>
            </div>
            <div class="quick-stat-item">
                <div class="quick-stat-value text-info">' . count($detail['pembayaran']) . '</div>
                <div class="quick-stat-label">Jumlah Transaksi</div>
            </div>
        </div>';

        if (!empty($detail['pembayaran']) || !empty($detail['pengeluaran'])) {
            $html .= '
            <div class="transaction-list mt-4">
                <h6>Detail Transaksi:</h6>
                <div class="list-group">';
            
            foreach ($detail['pembayaran'] as $transaksi) {
                $html .= '
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <span>Pendapatan: ' . ($transaksi['nama_pelanggan'] ?? 'Pelanggan') . '</span>
                        <span class="transaction-amount income">+ Rp ' . number_format($transaksi['total'], 0, ',', '.') . '</span>
                    </div>
                </div>';
            }
            
            foreach ($detail['pengeluaran'] as $pengeluaran) {
                $html .= '
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <span>Pengeluaran: ' . ($pengeluaran['keterangan'] ?? 'Pengeluaran') . '</span>
                        <span class="transaction-amount expense">- Rp ' . number_format($pengeluaran['jumlah'], 0, ',', '.') . '</span>
                    </div>
                </div>';
            }
            
            $html .= '
                </div>
            </div>';
        } else {
            $html .= '
            <div class="alert alert-info mt-4">
                <i class="fas fa-info-circle"></i> Tidak ada transaksi pada tanggal ini.
            </div>';
        }

        return ['html' => $html];
    }

    public function getDataByPeriod($period)
    {
        $current_date = date('Y-m-d');
        $current_month = date('m');
        $current_year = date('Y');

        switch ($period) {
            case 'today':
                return $this->getDetailSaldoHarian($current_date);
                
            case 'week':
                $start_date = date('Y-m-d', strtotime('-7 days'));
                $end_date = $current_date;
                
                $total_pembayaran = $this->db->query("
                    SELECT COALESCE(SUM(total), 0) as total
                    FROM {$this->table_transaksi}
                    WHERE tanggal BETWEEN ? AND ?
                ", array($start_date, $end_date))->row()->total;

                $total_pengeluaran = $this->db->query("
                    SELECT COALESCE(SUM(jumlah), 0) as total
                    FROM {$this->table_pengeluaran}
                    WHERE tanggal BETWEEN ? AND ?
                ", array($start_date, $end_date))->row()->total;

                return [
                    'total_pendapatan' => $total_pembayaran,
                    'total_pengeluaran' => $total_pengeluaran,
                    'saldo' => $total_pembayaran - $total_pengeluaran,
                    'hari_aktif' => $this->getHariAktifPeriode($start_date, $end_date),
                    'growth_pendapatan' => 0, // Simplified for example
                    'growth_pengeluaran' => 0  // Simplified for example
                ];

            case 'month':
                return $this->getSaldoBulanan($current_year, $current_month);

            case 'quarter':
                $quarter = ceil($current_month / 3);
                $start_month = (($quarter - 1) * 3) + 1;
                $end_month = $quarter * 3;
                
                $total_pembayaran = $this->db->query("
                    SELECT COALESCE(SUM(total), 0) as total
                    FROM {$this->table_transaksi}
                    WHERE YEAR(tanggal) = ? AND MONTH(tanggal) BETWEEN ? AND ?
                ", array($current_year, $start_month, $end_month))->row()->total;

                $total_pengeluaran = $this->db->query("
                    SELECT COALESCE(SUM(jumlah), 0) as total
                    FROM {$this->table_pengeluaran}
                    WHERE YEAR(tanggal) = ? AND MONTH(tanggal) BETWEEN ? AND ?
                ", array($current_year, $start_month, $end_month))->row()->total;

                return [
                    'total_pendapatan' => $total_pembayaran,
                    'total_pengeluaran' => $total_pengeluaran,
                    'saldo' => $total_pembayaran - $total_pengeluaran,
                    'hari_aktif' => $this->getHariAktifBulanIni(), // Simplified
                    'growth_pendapatan' => 0,
                    'growth_pengeluaran' => 0
                ];

            case 'year':
                $total_pembayaran = $this->db->query("
                    SELECT COALESCE(SUM(total), 0) as total
                    FROM {$this->table_transaksi}
                    WHERE YEAR(tanggal) = ?
                ", array($current_year))->row()->total;

                $total_pengeluaran = $this->db->query("
                    SELECT COALESCE(SUM(jumlah), 0) as total
                    FROM {$this->table_pengeluaran}
                    WHERE YEAR(tanggal) = ?
                ", array($current_year))->row()->total;

                return [
                    'total_pendapatan' => $total_pembayaran,
                    'total_pengeluaran' => $total_pengeluaran,
                    'saldo' => $total_pembayaran - $total_pengeluaran,
                    'hari_aktif' => $this->getHariAktifTahunIni(),
                    'growth_pendapatan' => 0,
                    'growth_pengeluaran' => 0
                ];

            default:
                return $this->getAnalyticsData();
        }
    }

    private function getHariAktifPeriode($start_date, $end_date)
    {
        $result = $this->db->query("
            SELECT COUNT(DISTINCT tanggal) as hari_aktif
            FROM (
                SELECT tanggal FROM {$this->table_transaksi} 
                WHERE tanggal BETWEEN ? AND ?
                UNION 
                SELECT tanggal FROM {$this->table_pengeluaran} 
                WHERE tanggal BETWEEN ? AND ?
            ) as combined_dates
        ", array($start_date, $end_date, $start_date, $end_date))->row();

        return $result ? $result->hari_aktif : 0;
    }

    private function getHariAktifTahunIni()
    {
        $tahun = date('Y');

        $result = $this->db->query("
            SELECT COUNT(DISTINCT tanggal) as hari_aktif
            FROM (
                SELECT tanggal FROM {$this->table_transaksi} 
                WHERE YEAR(tanggal) = ?
                UNION 
                SELECT tanggal FROM {$this->table_pengeluaran} 
                WHERE YEAR(tanggal) = ?
            ) as combined_dates
        ", array($tahun, $tahun))->row();

        return $result ? $result->hari_aktif : 0;
    }

    public function exportData($type, $start_date = null, $end_date = null)
    {
        if (!$start_date) $start_date = date('Y-m-01');
        if (!$end_date) $end_date = date('Y-m-d');

        $data = [];

        // Get transactions
        $data['transaksi'] = $this->db->query("
            SELECT * FROM {$this->table_transaksi}
            WHERE tanggal BETWEEN ? AND ?
            ORDER BY tanggal DESC
        ", array($start_date, $end_date))->result_array();

        // Get expenses
        $data['pengeluaran'] = $this->db->query("
            SELECT * FROM {$this->table_pengeluaran}
            WHERE tanggal BETWEEN ? AND ?
            ORDER BY tanggal DESC
        ", array($start_date, $end_date))->result_array();

        // Calculate totals
        $data['total_pendapatan'] = $this->db->query("
            SELECT COALESCE(SUM(total), 0) as total
            FROM {$this->table_transaksi}
            WHERE tanggal BETWEEN ? AND ?
        ", array($start_date, $end_date))->row()->total;

        $data['total_pengeluaran'] = $this->db->query("
            SELECT COALESCE(SUM(jumlah), 0) as total
            FROM {$this->table_pengeluaran}
            WHERE tanggal BETWEEN ? AND ?
        ", array($start_date, $end_date))->row()->total;

        $data['saldo'] = $data['total_pendapatan'] - $data['total_pengeluaran'];
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        return $data;
    }
    // Tambahkan method ini di Saldo_model jika belum ada
public function getTotalPendapatanBulanIni()
{
    $tahun = date('Y');
    $bulan = date('m');

    $result = $this->db->query("
        SELECT COALESCE(SUM(total), 0) as total_pendapatan
        FROM {$this->table_transaksi}
        WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
    ", array($tahun, $bulan))->row();

    return $result ? (float)$result->total_pendapatan : 0;
}

public function getTotalPengeluaranBulanIni()
{
    $tahun = date('Y');
    $bulan = date('m');

    $result = $this->db->query("
        SELECT COALESCE(SUM(jumlah), 0) as total_pengeluaran
        FROM {$this->table_pengeluaran}
        WHERE YEAR(tanggal) = ? AND MONTH(tanggal) = ?
    ", array($tahun, $bulan))->row();

    return $result ? (float)$result->total_pengeluaran : 0;
}

public function getSaldoBulanIni()
{
    $pendapatan = $this->getTotalPendapatanBulanIni();
    $pengeluaran = $this->getTotalPengeluaranBulanIni();
    return $pendapatan - $pengeluaran;
}
// Tambahkan method berikut di Saldo_model

public function getPendapatanBulanIni()
{
    $this->db->select_sum('total');
    $this->db->where('MONTH(tanggal)', date('m'));
    $this->db->where('YEAR(tanggal)', date('Y'));
    $result = $this->db->get('transaksi')->row_array();
    return $result['total'] ? $result['total'] : 0;
}

public function getPengeluaranBulanIni()
{
    $this->db->select_sum('jumlah');
    $this->db->where('MONTH(tanggal)', date('m'));
    $this->db->where('YEAR(tanggal)', date('Y'));
    $result = $this->db->get('pengeluaran')->row_array();
    return $result['jumlah'] ? $result['jumlah'] : 0;
}

public function getPendapatanHariIni()
{
    $this->db->select_sum('total');
    $this->db->where('DATE(tanggal)', date('Y-m-d'));
    $result = $this->db->get('transaksi')->row_array();
    return $result['total'] ? $result['total'] : 0;
}

public function getPengeluaranHariIni()
{
    $this->db->select_sum('jumlah');
    $this->db->where('DATE(tanggal)', date('Y-m-d'));
    $result = $this->db->get('pengeluaran')->row_array();
    return $result['jumlah'] ? $result['jumlah'] : 0;
}

public function getSaldoAkhir()
{
    $pendapatan = $this->getPendapatanBulanIni();
    $pengeluaran = $this->getPengeluaranBulanIni();
    return $pendapatan - $pengeluaran;
}

public function getChartData($tahun)
{
    $data = [];
    for ($i = 1; $i <= 12; $i++) {
        // Pendapatan per bulan
        $this->db->select_sum('total');
        $this->db->where('MONTH(tanggal)', $i);
        $this->db->where('YEAR(tanggal)', $tahun);
        $pendapatan = $this->db->get('transaksi')->row_array();
        
        // Pengeluaran per bulan
        $this->db->select_sum('jumlah');
        $this->db->where('MONTH(tanggal)', $i);
        $this->db->where('YEAR(tanggal)', $tahun);
        $pengeluaran = $this->db->get('pengeluaran')->row_array();
        
        $data[] = [
            'bulan' => date('M', mktime(0, 0, 0, $i, 1)),
            'pendapatan' => $pendapatan['total'] ?: 0,
            'pengeluaran' => $pengeluaran['jumlah'] ?: 0
        ];
    }
    return $data;
}

public function getLaporanKeuangan($tanggal_awal, $tanggal_akhir, $jenis_laporan = 'all')
{
    $laporan = [];
    
    if ($jenis_laporan == 'all' || $jenis_laporan == 'pendapatan') {
        // Data pendapatan
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        $laporan['pendapatan'] = $this->db->get('transaksi')->result_array();
    }
    
    if ($jenis_laporan == 'all' || $jenis_laporan == 'pengeluaran') {
        // Data pengeluaran
        $this->db->where('DATE(tanggal) >=', $tanggal_awal);
        $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
        $laporan['pengeluaran'] = $this->db->get('pengeluaran')->result_array();
    }
    
    return $laporan;
}

public function getTotalPendapatanPeriode($tanggal_awal, $tanggal_akhir)
{
    $this->db->select_sum('total');
    $this->db->where('DATE(tanggal) >=', $tanggal_awal);
    $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
    $result = $this->db->get('transaksi')->row_array();
    return $result['total'] ? $result['total'] : 0;
}

public function getTotalPengeluaranPeriode($tanggal_awal, $tanggal_akhir)
{
    $this->db->select_sum('jumlah');
    $this->db->where('DATE(tanggal) >=', $tanggal_awal);
    $this->db->where('DATE(tanggal) <=', $tanggal_akhir);
    $result = $this->db->get('pengeluaran')->row_array();
    return $result['jumlah'] ? $result['jumlah'] : 0;
}
// Method untuk handle piutang dalam perhitungan saldo
public function getTotalPiutangAktif() {
    $result = $this->db->query("
        SELECT COALESCE(SUM(ht.jumlah - ht.jumlah_bayar), 0) as total_piutang
        FROM hutang_toko ht
        WHERE ht.status = 'belum_lunas'
    ")->row();
    
    return $result ? $result->total_piutang : 0;
}

public function getPiutangBulanIni() {
    $tahun = date('Y');
    $bulan = date('m');
    
    $result = $this->db->query("
        SELECT COALESCE(SUM(ht.jumlah), 0) as total_piutang
        FROM hutang_toko ht
        WHERE YEAR(ht.tanggal_pinjam) = ? AND MONTH(ht.tanggal_pinjam) = ?
    ", array($tahun, $bulan))->row();
    
    return $result ? $result->total_piutang : 0;
}

public function getPelunasanPiutangBulanIni() {
    $tahun = date('Y');
    $bulan = date('m');
    
    $result = $this->db->query("
        SELECT COALESCE(SUM(t.total), 0) as total_pelunasan
        FROM transaksi t
        WHERE t.jenis = 'pelunasan_piutang' 
        AND YEAR(t.tanggal) = ? AND MONTH(t.tanggal) = ?
    ", array($tahun, $bulan))->row();
    
    return $result ? $result->total_pelunasan : 0;
}
}