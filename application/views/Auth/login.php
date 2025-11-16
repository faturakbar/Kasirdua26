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
        .login-container {
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 20px 15px 20px;
            text-align: center;
        }
        .login-body {
            padding: 30px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .logo-container {
            margin-bottom: 8px;
        }
        .logo-img {
            max-width: 200px;
            max-height: 80px;
            object-fit: contain;
        }
        .login-header h3 {
            margin-bottom: 5px;
            font-size: 1.5rem;
        }
        .login-header p {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        .user-option {
            display: flex;
            align-items: center;
            padding: 5px 0;
        }
        .user-badge {
            font-size: 0.7rem;
            margin-left: 8px;
            padding: 2px 6px;
            border-radius: 10px;
        }
        .badge-superadmin {
            background-color: #dc3545;
            color: white;
        }
        .badge-admin {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="logo-container">
                        <?php if (file_exists(FCPATH . 'assets/img/logo.png')): ?>
                            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Toko" class="logo-img">
                        <?php else: ?>
                            <div class="logo-fallback">
                                <i class="fas fa-store" style="font-size: 2.5rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h3>Toko Fotokopi & ATK</h3>
                    <p class="mb-0">Sistem Management Toko</p>
                </div>
                
                <div class="login-body">
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= site_url('auth/login') ?>">
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="fas fa-user me-2"></i>Pilih User
                            </label>
                            <select class="form-select" id="username" name="username" required autofocus>
                                <option value="" selected disabled>-- Pilih User --</option>
                                <option value="superadmin">
                                    <div class="user-option">
                                        Super Administrator
                                        <span class="user-badge badge-superadmin">Superadmin</span>
                                    </div>
                                </option>
                                <option value="admin">
                                    <div class="user-option">
                                        Administrator Toko  
                                        <span class="user-badge badge-admin">Admin</span>
                                    </div>
                                </option>
                            </select>
                            <div class="form-text">
                                <small>Pilih user sesuai role yang diinginkan</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Masukkan password" value="password" required>
                            <div class="form-text">
                               
                            </div>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="showPassword">
                            <label class="form-check-label" for="showPassword">Tampilkan Password</label>
                        </div>
                        
                        <button type="submit" class="btn btn-login w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                        
                        <!-- Tombol Lupa Password -->
                        <div class="text-center mt-3">
                            <a href="<?= site_url('auth/lupa_password') ?>" class="text-decoration-none text-primary">
                                <i class="fas fa-question-circle me-1"></i>Lupa Password?
                            </a>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                &copy; <?= date('Y') ?> Excellent Corporation
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle show/hide password
        document.getElementById('showPassword').addEventListener('change', function() {
            const passwordField = document.getElementById('password');
            if (this.checked) {
                passwordField.type = 'text';
            } else {
                passwordField.type = 'password';
            }
        });

        // Auto select password field when username is selected
        document.getElementById('username').addEventListener('change', function() {
            document.getElementById('password').focus();
        });

        // Enter key submit form
        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('form').submit();
            }
        });

        // Show role info when hovering over options
        document.addEventListener('DOMContentLoaded', function() {
            const usernameSelect = document.getElementById('username');
            
            // Add custom styling to options (meski tidak bisa styling option langsung di HTML)
            // Kita akan buat custom dropdown nanti jika diperlukan
        });
    </script>
</body>
</html>