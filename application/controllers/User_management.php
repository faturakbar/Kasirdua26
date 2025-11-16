<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_management extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->check_permission('superadmin'); // Hanya superadmin yang bisa akses
        $this->load->model('User_model');
    }

    public function index()
    {
        $data['title'] = 'Management User';
        $data['users'] = $this->User_model->get_all_users();

        $this->load->view('templates/header', $data);
        $this->load->view('user_management/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        if ($this->input->post()) {
            $data = array(
                'username' => $this->input->post('username'),
                'password' => $this->input->post('password'),
                'nama' => $this->input->post('nama'),
                'role' => $this->input->post('role'),
                'status' => 'active'
            );

            if ($this->User_model->create_user($data)) {
                $this->session->set_flashdata('success', 'User berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan user!');
            }
            redirect('user_management');
        }

        $data['title'] = 'Tambah User';
        $this->load->view('templates/header', $data);
        $this->load->view('user_management/create', $data);
        $this->load->view('templates/footer');
    }

    public function edit($id)
    {
        if ($this->input->post()) {
            $data = array(
                'username' => $this->input->post('username'),
                'nama' => $this->input->post('nama'),
                'role' => $this->input->post('role')
            );

            // Jika password diisi, update password
            if ($this->input->post('password')) {
                $data['password'] = $this->input->post('password');
            }

            if ($this->User_model->update_user($id, $data)) {
                $this->session->set_flashdata('success', 'User berhasil diupdate!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate user!');
            }
            redirect('user_management');
        }

        $data['title'] = 'Edit User';
        $data['user'] = $this->User_model->get_user_by_id($id);

        $this->load->view('templates/header', $data);
        $this->load->view('user_management/edit', $data);
        $this->load->view('templates/footer');
    }

    public function delete($id)
    {
        // Prevent self-deletion
        if ($id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri!');
            redirect('user_management');
        }

        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user!');
        }
        redirect('user_management');
    }
}