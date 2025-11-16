<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Whatsapp_lib
{
    private $ci;

    public function __construct()
    {
        $this->ci = &get_instance();
    }

    /**
     * Send OTP via WhatsApp menggunakan API Fonnte
     */
    public function send_otp($phone, $otp_code, $user_name)
    {
        $message = "Halo {$user_name}!\n\n"
                 . "Kode OTP untuk reset password Anda adalah: *{$otp_code}*\n\n"
                 . "Kode ini berlaku selama 10 menit.\n"
                 . "Jika Anda tidak meminta reset password, abaikan pesan ini.\n\n"
                 . "Salam,\nToko Fotokopi & ATK";

        return $this->send_message($phone, $message);
    }

    /**
     * Send message menggunakan Fonnte API
     */
    private function send_message($phone, $message)
    {
        // Konfigurasi Fonnte API
        $api_token = 'YOUR_FONNTE_API_TOKEN'; // Ganti dengan token Fonnte Anda
        $url = 'https://api.fonnte.com/send';

        $data = array(
            'target' => $phone,
            'message' => $message,
            'countryCode' => '62' // Indonesia
        );

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_HTTPHEADER => array(
                "Authorization: " . $api_token
            ),
        ));

        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Log pengiriman
        $this->ci->load->model('Otp_model');
        $log_data = array(
            'phone' => $phone,
            'message' => $message,
            'response' => $response,
            'http_code' => $http_code,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->ci->db->insert('whatsapp_logs', $log_data);

        return $http_code == 200;
    }

    /**
     * Alternative: menggunakan WhatsApp API lain (contoh dengan CallMeBot)
     */
    public function send_otp_callmebot($phone, $otp_code, $user_name)
    {
        $message = "Halo {$user_name}! Kode OTP untuk reset password: {$otp_code}. Berlaku 10 menit.";
        
        // Format nomor untuk CallMeBot (hilangkan +)
        $phone_clean = str_replace('+', '', $phone);
        
        $url = "https://api.callmebot.com/whatsapp.php?"
              . "phone={$phone_clean}&"
              . "text=" . urlencode($message) . "&"
              . "apikey=YOUR_CALLMEBOT_APIKEY";

        $response = file_get_contents($url);
        return strpos($response, 'Message sent successfully') !== false;
    }
}