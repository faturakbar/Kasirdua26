<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->model('User_model');
        $this->load->model('Otp_model');
        $this->load->helper('url');
        
        // Bersihkan OTP yang expired
        $this->Otp_model->clean_expired_otps();
    }

    public function login()
    {
        // Jika sudah login, redirect berdasarkan role
        if ($this->session->userdata('logged_in')) {
            if ($this->session->userdata('role') == 'admin') {
                redirect('kasir');
            } else {
                redirect('dashboard');
            }
        }

        $data['title'] = 'Login - Kasir Cetak Dua6';

        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->authenticate($username, $password);
            
            if ($user) {
                // Set session data
                $session_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'nama' => $user->nama,
                    'role' => $user->role,
                    'logged_in' => true
                );
                
                $this->session->set_userdata($session_data);

                // Redirect berdasarkan role
                if ($user->role == 'admin') {
                    redirect('kasir');
                } else {
                    redirect('dashboard');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('auth/login');
            }
        }

        $this->load->view('auth/login', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    /**
     * Lock Screen
     */
   public function lock_screen()
{
    // Cek apakah user sudah login
    if (!$this->session->userdata('logged_in')) {
        redirect('auth/login');
    }

    // Simpan current URL untuk redirect setelah unlock
    $current_url = $this->input->get('redirect') ?: current_url();
    $this->session->set_userdata('lock_redirect', $current_url);
    
    // Set waktu terkunci (5 menit dari sekarang)
    $this->session->set_userdata('locked', true);
    $this->session->set_userdata('lock_time', time());
    $this->session->set_userdata('lock_duration', 300); // 300 detik = 5 menit

    $data['title'] = 'Lock Screen';
    $data['user'] = array(
        'nama' => $this->session->userdata('nama'),
        'username' => $this->session->userdata('username')
    );

    $this->load->view('auth/lock_screen', $data);
}

    /**
     * Unlock Screen
     */
  public function unlock()
{
    $password = $this->input->post('password');
    $redirect_url = $this->session->userdata('lock_redirect') ?: base_url('dashboard');
    
    // Cek apakah masih dalam waktu lock
    $lock_time = $this->session->userdata('lock_time');
    $lock_duration = $this->session->userdata('lock_duration') ?: 300; // Default 5 menit
    $current_time = time();
    
    // Hitung waktu yang sudah berlalu
    $elapsed_time = $current_time - $lock_time;
    
    // Jika sudah melebihi durasi lock, auto redirect
    if ($elapsed_time > $lock_duration) {
        $this->session->unset_userdata('locked');
        $this->session->unset_userdata('lock_time');
        $this->session->unset_userdata('lock_duration');
        $this->session->unset_userdata('lock_redirect');
        
        echo json_encode(['success' => true, 'redirect' => $redirect_url]);
        return;
    }
    
    // Password default
    $default_password = '123';
    
    if ($password === $default_password) {
        // Unlock berhasil
        $this->session->unset_userdata('locked');
        $this->session->unset_userdata('lock_time');
        $this->session->unset_userdata('lock_duration');
        $this->session->unset_userdata('lock_redirect');
        
        echo json_encode(['success' => true, 'redirect' => $redirect_url]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Password salah!']);
    }
}

    /**
     * Check Lock Status
     */
    public function check_lock_status()
    {
        $locked = $this->session->userdata('locked');
        $lock_time = $this->session->userdata('lock_time');
        $current_time = time();
        
        // Jika terkunci lebih dari 30 detik
        if ($locked && ($current_time - $lock_time) > 120) {
            echo json_encode(['locked' => true]);
        } else {
            echo json_encode(['locked' => false]);
        }
    }

    /**
     * Send OTP via Email
     */
    private function send_otp_email($to_email, $otp_code, $user_name)
    {
        // Reset email configuration
        $this->email->clear();
        
        $subject = "Kode OTP Reset Password - Kasir Toko Cetak Dua6";
        
        $message = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .otp-code { font-size: 32px; font-weight: bold; text-align: center; color: #667eea; margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px; letter-spacing: 5px; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Kasir Toko Cetak Dua6</h2>
                    <p>Reset Password Verification</p>
                </div>
                
                <h3>Halo, {$user_name}!</h3>
                <p>Anda telah meminta reset password untuk akun Anda. Gunakan kode OTP berikut:</p>
                
                <div class='otp-code'>{$otp_code}</div>
                
                <p><strong>Kode ini berlaku selama 10 menit.</strong></p>
                <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Excellent Corporation. All rights reserved.</p>
                    <p>Email ini dikirim secara otomatis, jangan dibalas.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $this->email->from('noreply@tokofotokopi.com', 'Kasir Toko Cetak Dua6');
        $this->email->to($to_email);
        $this->email->subject($subject);
        $this->email->message($message);

        // Try to send email
        if ($this->email->send()) {
            log_message('debug', 'Email sent successfully to: ' . $to_email);
            return true;
        } else {
            $error = $this->email->print_debugger();
            log_message('error', 'Email failed: ' . $error);
            return false;
        }
    }

    /**
     * Halaman Lupa Password
     */
    public function lupa_password()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $data['title'] = 'Lupa Password - Kasir Toko Cetak Dua6';
        $data['step'] = 1;

        $this->load->view('auth/lupa_password', $data);
    }

    /**
     * Process Lupa Password
     */
    public function process_lupa_password()
    {
        $username_email = $this->input->post('username_email');

        // Cek jika superadmin
        if (strtolower($username_email) == 'superadmin') {
            $this->session->set_flashdata('error', 
                'Untuk reset password Superadmin, silakan hubungi Developer.');
            redirect('auth/lupa_password');
        }

        // Cari user berdasarkan username atau email
        $user = $this->Otp_model->get_user_by_username_or_email($username_email);

        if ($user) {
            // Generate OTP
            $otp_code = $this->Otp_model->generate_otp($user->id);

            // Kirim OTP via Email
            $send_success = $this->send_otp_email($user->email, $otp_code, $user->nama);

            if ($send_success) {
                // Simpan user_id di session untuk verifikasi selanjutnya
                $this->session->set_userdata('reset_user_id', $user->id);
                $this->session->set_userdata('reset_email', $user->email);
                $this->session->set_userdata('reset_step', 2);
                
                $this->session->set_flashdata('success', 
                    'Kode OTP telah dikirim ke email: ' . mask_email($user->email));
                redirect('auth/verifikasi_otp');
            } else {
                $this->session->set_flashdata('error', 
                    'Gagal mengirim OTP. Silakan coba lagi beberapa saat.');
                redirect('auth/lupa_password');
            }
        } else {
            $this->session->set_flashdata('error', 
                'Username/Email tidak ditemukan atau tidak aktif.');
            redirect('auth/lupa_password');
        }
    }

    /**
     * Halaman Verifikasi OTP
     */
    public function verifikasi_otp()
    {
        // Cek apakah user sudah melalui step 1
        if (!$this->session->userdata('reset_user_id')) {
            redirect('auth/lupa_password');
        }

        $data['title'] = 'Verifikasi OTP - Kasir Toko Cetak Dua6';
        $data['step'] = 2;
        $data['user_id'] = $this->session->userdata('reset_user_id');
        $data['email'] = $this->session->userdata('reset_email');

        $this->load->view('auth/verifikasi_otp', $data);
    }

    /**
     * Process Verifikasi OTP
     */
    public function process_verifikasi_otp()
    {
        $user_id = $this->session->userdata('reset_user_id');
        $otp_code = $this->input->post('otp_code');

        if (!$user_id) {
            redirect('auth/lupa_password');
        }

        // Verifikasi OTP
        if ($this->Otp_model->verify_otp($user_id, $otp_code)) {
            // OTP valid, lanjut ke step reset password
            $this->session->set_userdata('reset_step', 3);
            $this->session->set_flashdata('success', 'OTP berhasil diverifikasi. Silakan buat password baru.');
            redirect('auth/reset_password');
        } else {
            $this->session->set_flashdata('error', 'Kode OTP tidak valid atau sudah kadaluarsa.');
            redirect('auth/verifikasi_otp');
        }
    }

    /**
     * Kirim Ulang OTP
     */
    public function kirim_ulang_otp()
    {
        $user_id = $this->session->userdata('reset_user_id');

        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'Session expired.']);
            return;
        }

        $user = $this->User_model->get_user_by_id($user_id);
        if ($user) {
            // Generate OTP baru
            $otp_code = $this->Otp_model->generate_otp($user->id);

            // Kirim OTP via Email
            $send_success = $this->send_otp_email($user->email, $otp_code, $user->nama);

            if ($send_success) {
                echo json_encode(['success' => true, 'message' => 'OTP baru telah dikirim ke email Anda.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal mengirim OTP. Silakan coba lagi.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'User tidak ditemukan.']);
        }
    }

    /**
     * Halaman Reset Password
     */
    public function reset_password()
    {
        // Cek apakah user sudah melalui step 2
        if (!$this->session->userdata('reset_user_id')) {
            redirect('auth/lupa_password');
        }

        $data['title'] = 'Reset Password - Kasir Toko Cetak Dua6';
        $data['step'] = 3;
        $data['user_id'] = $this->session->userdata('reset_user_id');

        $this->load->view('auth/reset_password', $data);
    }

    public function process_reset_password()
    {
        $user_id = $this->session->userdata('reset_user_id');
        $new_password = $this->input->post('new_password');
        $confirm_password = $this->input->post('confirm_password');

        if (!$user_id) {
            redirect('auth/lupa_password');
        }

        // Validasi password
        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('error', 'Password dan konfirmasi password tidak cocok.');
            redirect('auth/reset_password');
        }

        if (strlen($new_password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
            redirect('auth/reset_password');
        }

        // Update password dengan hash yang benar
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $data = array('password' => $hashed_password);
        
        $this->db->where('id', $user_id);
        $update_success = $this->db->update('users', $data);

        if ($update_success) {
            // Clear session reset
            $this->session->unset_userdata('reset_user_id');
            $this->session->unset_userdata('reset_email');
            $this->session->unset_userdata('reset_step');

            $this->session->set_flashdata('success', 'Password berhasil direset. Silakan login dengan password baru: <strong>' . $new_password . '</strong>');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Gagal reset password. Silakan coba lagi.');
            redirect('auth/reset_password');
        }
    }

    /**
     * Test Email Configuration
     */
    public function test_email_config()
    {
        echo "<h2>Testing Email Configuration</h2>";
        
        // Test configuration
        echo "<h3>Current Configuration:</h3>";
        echo "SMTP Host: " . $this->email->smtp_host . "<br>";
        echo "SMTP Port: " . $this->email->smtp_port . "<br>";
        echo "SMTP User: " . $this->email->smtp_user . "<br>";
        echo "Protocol: " . $this->email->protocol . "<br>";
        
        echo "<h3>Testing Email Send:</h3>";
        
        $test_email = 'youremail@gmail.com'; // Ganti dengan email Anda
        $this->email->from('noreply@tokofotokopi.com', 'Toko Fotokopi');
        $this->email->to($test_email);
        $this->email->subject('Test Email dari Sistem');
        $this->email->message('Ini adalah test email dari sistem Kasir Toko Cetak Dua6.');
        
        if ($this->email->send()) {
            echo "<p style='color: green; font-weight: bold;'>SUKSES! Email test berhasil dikirim ke: " . $test_email . "</p>";
        } else {
            echo "<p style='color: red; font-weight: bold;'>GAGAL! Email test tidak terkirim.</p>";
            echo "<h4>Debug Info:</h4>";
            echo "<pre>" . $this->email->print_debugger() . "</pre>";
        }
    }
}

// Helper function untuk mask email
if (!function_exists('mask_email')) {
    function mask_email($email) {
        $parts = explode('@', $email);
        if (count($parts) != 2) {
            return $email;
        }
        
        $username = $parts[0];
        $domain = $parts[1];
        
        if (strlen($username) <= 2) {
            $masked_username = $username . '***';
        } else {
            $masked_username = substr($username, 0, 2) . '***' . substr($username, -1);
        }
        
        return $masked_username . '@' . $domain;
    }
}