<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model
{
    protected $table = 'pengeluaran';

    public function getAllPengeluaran()
    {
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id_pengeluaran', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    public function tambah_data_pengeluaran()
    {
        $data = array(
            'tanggal' => $this->input->post('tanggal'),
            'keterangan' => $this->input->post('keterangan'),
            'jumlah' => $this->input->post('jumlah'),
            'jenis_pengeluaran' => $this->input->post('jenis_pengeluaran'),
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->db->insert($this->table, $data);
        return $this->db->affected_rows() > 0; // PERBAIKAN: Return boolean
    }

    public function hapusDataPengeluaran($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $this->db->delete($this->table);
        return $this->db->affected_rows() > 0; // PERBAIKAN: Return boolean
    }

    public function getPengeluaranById($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        return $this->db->get('pengeluaran')->row_array();
    }

    public function getTotalPengeluaran()
    {
        $this->db->select_sum('jumlah');
        $result = $this->db->get('pengeluaran')->row_array();
        return $result['jumlah'] ? $result['jumlah'] : 0;
    }

    public function getPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran = '')
    {
        $this->db->where('tanggal >=', $tanggal_awal);
        $this->db->where('tanggal <=', $tanggal_akhir);
        
        if (!empty($jenis_pengeluaran)) {
            $this->db->where('jenis_pengeluaran', $jenis_pengeluaran);
        }
        
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id_pengeluaran', 'DESC');
        return $this->db->get('pengeluaran')->result_array();
    }

    public function getTotalPengeluaranByFilter($tanggal_awal, $tanggal_akhir, $jenis_pengeluaran = '')
    {
        $this->db->select_sum('jumlah');
        $this->db->where('tanggal >=', $tanggal_awal);
        $this->db->where('tanggal <=', $tanggal_akhir);
        
        if (!empty($jenis_pengeluaran)) {
            $this->db->where('jenis_pengeluaran', $jenis_pengeluaran);
        }
        
        $result = $this->db->get('pengeluaran')->row_array();
        return $result['jumlah'] ? $result['jumlah'] : 0;
    }

    public function getTotalPengeluaranByDate($tanggal)
    {
        $this->db->select_sum('jumlah');
        $this->db->where('tanggal', $tanggal);
        $result = $this->db->get('pengeluaran')->row_array();
        return $result['jumlah'] ? $result['jumlah'] : 0;
    }

    public function getAllJenisPengeluaran()
    {
        $this->db->select('jenis_pengeluaran');
        $this->db->distinct();
        $this->db->order_by('jenis_pengeluaran', 'ASC');
        return $this->db->get('pengeluaran')->result_array();
    }

    public function getPengeluaranStatistics($bulan = null, $tahun = null)
    {
        if (!$bulan) $bulan = date('m');
        if (!$tahun) $tahun = date('Y');
        
        $this->db->select('jenis_pengeluaran, SUM(jumlah) as total');
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->group_by('jenis_pengeluaran');
        $this->db->order_by('total', 'DESC');
        
        return $this->db->get('pengeluaran')->result_array();
    }

    public function edit_data_pengeluaran($id_pengeluaran)
    {
        $data = array(
            'tanggal' => $this->input->post('tanggal'),
            'keterangan' => $this->input->post('keterangan'),
            'jumlah' => $this->input->post('jumlah'),
            'jenis_pengeluaran' => $this->input->post('jenis_pengeluaran'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $this->db->update('pengeluaran', $data);
        return $this->db->affected_rows() > 0; // PERBAIKAN: Return boolean
    }
}