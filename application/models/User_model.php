<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function authenticate($username, $password)
    {
        $this->db->where('username', $username);
        $this->db->where('status', 'active');
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            $user = $query->row();
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    public function get_user_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('users')->row();
    }

    public function get_all_users()
    {
        return $this->db->get('users')->result();
    }

    public function create_user($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('users', $data);
    }

    public function update_user($id, $data)
{
    if (isset($data['password']) && !empty($data['password'])) {
        // Pastikan password di-hash dengan benar
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    $this->db->where('id', $id);
    return $this->db->update('users', $data);
}

    public function delete_user($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }
}