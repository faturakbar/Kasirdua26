<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
    protected $table = 'kategori';

    public function getAllKategori()
    {
        $this->db->order_by('id_kategori', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    public function getKategoriById($id_kategori)
    {
        return $this->db->get_where($this->table, ['id_kategori' => $id_kategori])->row_array();
    }

    public function tambah_data_kategori()
    {
        $data = array(
            'kategori' => $this->input->post('kategori'),
            'jenis' => $this->input->post('jenis')
        );

        $this->db->insert($this->table, $data);
    }

    public function edit_data_kategori($id_kategori)
    {
        $data = array(
            'kategori' => $this->input->post('kategori'),
            'jenis' => $this->input->post('jenis')
        );

        $this->db->where('id_kategori', $id_kategori);
        $this->db->update($this->table, $data);
    }

    public function hapusDataKategori($id_kategori)
    {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->delete($this->table);
    }

    // Get kategori barang saja - DESCENDING
    public function getKategoriBarang()
    {
        $this->db->where('jenis', 'barang');
        $this->db->order_by('id_kategori', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    // Get kategori jasa saja - DESCENDING
    public function getKategoriJasa()
    {
        $this->db->where('jenis', 'jasa');
        $this->db->order_by('id_kategori', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    // Check duplicate kategori
    public function checkDuplicateKategori($kategori, $jenis, $exclude_id = null)
    {
        $this->db->where('kategori', $kategori);
        $this->db->where('jenis', $jenis);
        
        if ($exclude_id) {
            $this->db->where('id_kategori !=', $exclude_id);
        }
        
        $query = $this->db->get('kategori');
        return $query->num_rows() > 0;
    }

    // Check if kategori is used in data_master
    public function checkKategoriUsed($id_kategori)
    {
        $this->db->where('id_kategori', $id_kategori);
        $query = $this->db->get('data_master');
        return $query->num_rows() > 0;
    }

    // Get kategori by jenis - DESCENDING
    public function getKategoriByJenis($jenis)
    {
        $this->db->where('jenis', $jenis);
        $this->db->order_by('id_kategori', 'DESC');
        return $this->db->get('kategori')->result_array();
    }

    // Method tambahan untuk sorting yang lebih fleksibel
    public function getAllKategoriSorted($order_by = 'id_kategori', $order_direction = 'DESC')
    {
        $this->db->order_by($order_by, $order_direction);
        return $this->db->get($this->table)->result_array();
    }

    // Get kategori dengan created_at jika ada kolom tersebut
    public function getAllKategoriByDate()
    {
        // Cek apakah kolom created_at ada
        $table_fields = $this->db->list_fields($this->table);
        if (in_array('created_at', $table_fields)) {
            $this->db->order_by('created_at', 'DESC');
        } else {
            $this->db->order_by('id_kategori', 'DESC');
        }
        return $this->db->get($this->table)->result_array();
    }

    // Get latest kategori (data terbaru)
    public function getLatestKategori($limit = 5)
    {
        $this->db->order_by('id_kategori', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result_array();
    }
}