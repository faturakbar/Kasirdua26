<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_model extends CI_Model
{
    protected $table = 'data_master';
    protected $table_kategori = 'kategori';

    public function getAllDataMaster()
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->order_by('dm.id_jasa', 'DESC'); // Data terbaru di atas
        return $this->db->get()->result_array();
    }

    // Get data master by ID
    public function getDataMasterById($id_jasa)
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->where('dm.id_jasa', $id_jasa);
        return $this->db->get()->row_array();
    }

    // Get hanya data BARANG - DESCENDING
    public function getDataMasterBarang()
    {
        $this->db->select('dm.*, k.kategori as nama_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->where('k.jenis', 'barang');
        $this->db->order_by('dm.id_jasa', 'DESC'); // Data terbaru di atas
        return $this->db->get()->result_array();
    }

    // Get hanya data JASA - DESCENDING
    public function getDataMasterJasa()
    {
        $this->db->select('dm.*, k.kategori as nama_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->where('k.jenis', 'jasa');
        $this->db->order_by('dm.id_jasa', 'DESC'); // Data terbaru di atas
        return $this->db->get()->result_array();
    }

    // Cek duplikasi uraian dalam kategori yang sama
    public function checkDuplicateUraian($uraian, $id_kategori, $id_jasa = null)
    {
        $this->db->where('uraian', $uraian);
        $this->db->where('id_kategori', $id_kategori);
        
        // Jika edit, exclude data sendiri
        if ($id_jasa) {
            $this->db->where('id_jasa !=', $id_jasa);
        }
        
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }

    public function tambah_data_master()
    {
        $data = array(
            'id_kategori' => $this->input->post('id_kategori'),
            'uraian' => $this->input->post('uraian'),
            'ukuran' => $this->input->post('ukuran'),
            'harga' => $this->input->post('harga'),
            'keterangan' => $this->input->post('keterangan')
        );

        $this->db->insert($this->table, $data);
    }

    // Edit data master
    public function edit_data_master($id_jasa)
    {
        $data = array(
            'id_kategori' => $this->input->post('id_kategori'),
            'uraian' => $this->input->post('uraian'),
            'ukuran' => $this->input->post('ukuran'),
            'harga' => $this->input->post('harga'),
            'keterangan' => $this->input->post('keterangan')
        );

        $this->db->where('id_jasa', $id_jasa);
        $this->db->update($this->table, $data);
    }

    public function hapusDataMaster($id_jasa)
    {
        $this->db->where('id_jasa', $id_jasa);
        $this->db->delete($this->table);
    }

    // Method tambahan untuk sorting yang lebih fleksibel
    public function getAllDataMasterSorted($order_by = 'id_jasa', $order_direction = 'DESC')
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->order_by('dm.' . $order_by, $order_direction);
        return $this->db->get()->result_array();
    }

    // Get data master dengan created_at jika ada kolom tersebut
    public function getAllDataMasterByDate()
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        
        // Cek apakah kolom created_at ada
        $table_fields = $this->db->list_fields($this->table);
        if (in_array('created_at', $table_fields)) {
            $this->db->order_by('dm.created_at', 'DESC');
        } else {
            $this->db->order_by('dm.id_jasa', 'DESC');
        }
        return $this->db->get()->result_array();
    }

    // Get latest data master (data terbaru)
    public function getLatestDataMaster($limit = 10)
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->order_by('dm.id_jasa', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    // Get data master by kategori dengan sorting
    public function getDataMasterByKategori($id_kategori, $order_direction = 'DESC')
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->where('dm.id_kategori', $id_kategori);
        $this->db->order_by('dm.id_jasa', $order_direction);
        return $this->db->get()->result_array();
    }

    // Search data master dengan sorting
    public function searchDataMaster($keyword, $order_direction = 'DESC')
    {
        $this->db->select('dm.*, k.kategori as nama_kategori, k.jenis as jenis_kategori');
        $this->db->from($this->table . ' dm');
        $this->db->join($this->table_kategori . ' k', 'dm.id_kategori = k.id_kategori');
        $this->db->group_start();
        $this->db->like('dm.uraian', $keyword);
        $this->db->or_like('dm.ukuran', $keyword);
        $this->db->or_like('dm.keterangan', $keyword);
        $this->db->or_like('k.kategori', $keyword);
        $this->db->group_end();
        $this->db->order_by('dm.id_jasa', $order_direction);
        return $this->db->get()->result_array();
    }
}