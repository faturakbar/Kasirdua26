<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
        }
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
        }
        .auth-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 35px 30px;
            text-align: center;
            position: relative;
        }
        .auth-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,192C1248,192,1344,128,1392,96L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.1;
        }
        .auth-body {
            padding: 40px 35px;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 35px;
            position: relative;
        }
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 25%;
            right: 25%;
            height: 3px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            z-index: 1;
            border-radius: 10px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            color: #6c757d;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .step.completed {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }
        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .form-control {
            border-radius: 12px;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8f9fa;
            text-align: center;
            font-weight: bold;
            letter-spacing: 5px;
            font-size: 20px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.1);
            background: white;
            transform: translateY(-2px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: translateY(-2px);
        }
        .btn-success:disabled {
            opacity: 0.6;
            transform: none;
        }
        .countdown {
            text-align: center;
            font-size: 14px;
            color: #6c757d;
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #ffc107;
        }
        .countdown-warning {
            color: #dc3545;
            font-weight: bold;
        }
        .back-to-login {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        .back-link:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }
        .icon-wrapper {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
        }
        .floating-icon {
            position: absolute;
            opacity: 0.1;
            font-size: 80px;
        }
        .floating-icon-1 {
            top: 20px;
            left: 20px;
        }
        .floating-icon-2 {
            bottom: 20px;
            right: 20px;
        }
        .otp-instruction {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <i class="fas fa-shield-alt floating-icon floating-icon-1"></i>
                    <i class="fas fa-mobile-alt floating-icon floating-icon-2"></i>
                    <div class="icon-wrapper">
                        <i class="fas fa-key"></i>
                    </div>
                    <h4 class="mb-2">Verifikasi OTP</h4>
                    <p class="mb-0 opacity-75">Masukkan kode OTP yang diberikan</p>
                </div>
                
                <div class="auth-body">
                    <!-- Step Indicator -->
                    <div class="step-indicator">
                        <div class="step completed">1</div>
                        <div class="step active">2</div>
                        <div class="step">3</div>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div><?= $this->session->flashdata('error') ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2"></i>
                                <div><?= $this->session->flashdata('success') ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="otp-instruction">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle text-primary mt-1 me-3"></i>
                            <div>
                                <h6 class="fw-semibold mb-2">Cara Mendapatkan OTP</h6>
                                <p class="mb-2 small">
                                    Hubungi Administrator untuk mendapatkan kode OTP. 
                                    Berikan username Anda kepada admin.
                                </p>
                                <p class="mb-0 small text-muted">
                                    <i class="fas fa-clock me-1"></i>Kode OTP berlaku 10 menit
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="<?= site_url('auth/process_verifikasi_otp') ?>">
                        <div class="mb-4">
                            <label for="otp_code" class="form-label fw-semibold">
                                <i class="fas fa-shield-alt me-2 text-primary"></i>Kode OTP
                            </label>
                            <input type="text" class="form-control" id="otp_code" name="otp_code" 
                                   placeholder="XXXXXX" maxlength="6" required autofocus
                                   pattern="[0-9]{6}" title="Masukkan 6 digit angka">
                            <div class="form-text text-muted text-center">
                                <small>Masukkan 6 digit kode OTP yang diberikan admin</small>
                            </div>
                        </div>

                        <div class="countdown">
                            <i class="fas fa-clock me-2"></i>
                            <span id="countdown-text">Kirim ulang OTP dalam: </span>
                            <span id="timer" class="fw-bold">10:00</span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-3 py-3">
                            <i class="fas fa-check-circle me-2"></i>Verifikasi OTP
                            <i class="fas fa-arrow-right ms-2"></i>
                        </button>

                        <button type="button" class="btn btn-success w-100 mb-4" id="btnResend" disabled>
                            <i class="fas fa-redo me-2"></i>
                            <span id="resendText">Kirim Ulang OTP</span>
                        </button>
                        
                        <div class="back-to-login">
                            <a href="<?= site_url('auth/lupa_password') ?>" class="back-link">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Step Sebelumnya
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Footer Information -->
            <div class="text-center mt-4">
                <small class="text-white opacity-75">
                    <i class="fas fa-headset me-1"></i>Butuh bantuan? Hubungi Administrator
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Timer countdown
        let timeLeft = 600; // 10 menit dalam detik
        const timerElement = document.getElementById('timer');
        const countdownText = document.getElementById('countdown-text');
        const btnResend = document.getElementById('btnResend');
        const resendText = document.getElementById('resendText');

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            // Format waktu
            const formattedTime = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            timerElement.textContent = formattedTime;
            
            // Ubah warna menjadi merah ketika kurang dari 2 menit
            if (minutes < 2) {
                timerElement.classList.add('countdown-warning');
            }
            
            if (timeLeft > 0) {
                timeLeft--;
                setTimeout(updateTimer, 1000);
            } else {
                // Timer habis
                btnResend.disabled = false;
                resendText.textContent = 'Kirim Ulang OTP';
                countdownText.textContent = 'OTP telah kadaluarsa. ';
                timerElement.textContent = '00:00';
                timerElement.classList.add('countdown-warning');
            }
        }

        // Start timer ketika halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updateTimer();
            
            // Auto focus pada input OTP
            document.getElementById('otp_code').focus();

            // Format input OTP (hanya angka, max 6 digit)
            document.getElementById('otp_code').addEventListener('input', function(e) {
                this.value = this.value.replace(/\D/g, '').substring(0, 6);
            });

            // Enter key to submit form
            document.getElementById('otp_code').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    document.querySelector('form').submit();
                }
            });
        });

        // Kirim ulang OTP
        btnResend.addEventListener('click', function() {
            if (!this.disabled) {
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
                
                fetch('<?= site_url('auth/kirim_ulang_otp') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reset timer
                        timeLeft = 600;
                        timerElement.classList.remove('countdown-warning');
                        updateTimer();
                        
                        // Tampilkan alert sukses
                        alert('OTP baru telah dibuat! Silakan hubungi administrator untuk mendapatkan kode OTP baru.');
                        
                        btnResend.disabled = true;
                        resendText.textContent = 'Kirim Ulang OTP';
                        this.innerHTML = '<i class="fas fa-redo me-2"></i><span id="resendText">Kirim Ulang OTP</span>';
                    } else {
                        alert('Gagal membuat OTP baru: ' + data.message);
                        btnResend.disabled = false;
                        this.innerHTML = '<i class="fas fa-redo me-2"></i><span id="resendText">Kirim Ulang OTP</span>';
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan! Silakan coba lagi.');
                    btnResend.disabled = false;
                    this.innerHTML = '<i class="fas fa-redo me-2"></i><span id="resendText">Kirim Ulang OTP</span>';
                });
            }
        });

        // Loading state untuk form submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memverifikasi...';
            button.disabled = true;
        });
    </script>
</body>
</html>