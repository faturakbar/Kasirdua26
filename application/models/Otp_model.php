<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Otp_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Generate OTP
    public function generate_otp($user_id)
    {
        $otp_code = rand(100000, 999999); // 6 digit OTP
        $expired_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Simpan di tabel users
        $this->db->where('id', $user_id);
        $this->db->update('users', array(
            'otp_code' => $otp_code,
            'otp_expired' => $expired_at
        ));

        return $otp_code;
    }

    // Verifikasi OTP
    public function verify_otp($user_id, $otp_code)
    {
        $this->db->where('id', $user_id);
        $this->db->where('otp_code', $otp_code);
        $this->db->where('otp_expired >', date('Y-m-d H:i:s'));
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            // Clear OTP setelah berhasil verifikasi
            $this->clear_otp($user_id);
            return true;
        }
        return false;
    }

    // Clear OTP
    public function clear_otp($user_id)
    {
        $this->db->where('id', $user_id);
        $this->db->update('users', array(
            'otp_code' => NULL,
            'otp_expired' => NULL
        ));
    }

    // Get user by email
    public function get_user_by_email($email)
    {
        $this->db->where('email', $email);
        $this->db->where('status', 'active');
        return $this->db->get('users')->row();
    }

    // Get user by username or email
    public function get_user_by_username_or_email($username_email)
    {
        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->where('username', $username_email);
        $this->db->or_where('email', $username_email);
        $this->db->group_end();
        return $this->db->get('users')->row();
    }

    // Clean expired OTPs
    public function clean_expired_otps()
    {
        $this->db->where('otp_expired <', date('Y-m-d H:i:s'));
        $this->db->update('users', array(
            'otp_code' => NULL,
            'otp_expired' => NULL
        ));
    }
}