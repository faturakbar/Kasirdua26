<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screen Locked - Kasir Cetak</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .lock-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        .lock-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-unlock {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-unlock:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 10px;
            display: none;
        }
        .lock-time {
            color: #6c757d;
            font-size: 0.8rem;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="lock-container">
        <div class="lock-icon">
            <i class="fas fa-lock"></i>
        </div>
        <h3 class="mb-3">Screen Locked</h3>
        <p class="text-muted mb-4">Aplikasi terkunci karena tidak ada aktivitas. Masukkan password untuk melanjutkan.</p>
        
        <form id="unlockForm">
            <div class="mb-3">
                <div class="input-group">
                    <input type="password" class="form-control" id="password" placeholder="Masukkan password..." required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="error-message" id="errorMessage"></div>
            </div>
            <button type="submit" class="btn btn-unlock btn-block w-100">
                <i class="fas fa-unlock mr-2"></i>Unlock
            </button>
        </form>
        
        <div class="lock-time mt-3">
            <i class="fas fa-clock mr-2"></i>Terkunci sejak: <span id="lockTime"><?= date('H:i:s') ?></span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        // Toggle password visibility
        $('#togglePassword').click(function() {
            const passwordInput = $('#password');
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });

        // Handle form submission
        $('#unlockForm').on('submit', function(e) {
            e.preventDefault();
            
            const password = $('#password').val();
            const errorMessage = $('#errorMessage');
            const submitBtn = $(this).find('button[type="submit"]');
            
            // Show loading state
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Unlocking...');
            errorMessage.hide();
            
            $.ajax({
                url: '<?= base_url("auth/unlock") ?>',
                type: 'POST',
                data: { password: password },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Redirect to original page
                        window.location.href = response.redirect;
                    } else {
                        errorMessage.text(response.message).show();
                        submitBtn.prop('disabled', false).html('<i class="fas fa-unlock mr-2"></i>Unlock');
                        $('#password').val('').focus();
                        
                        // Shake animation for error
                        $('.lock-container').css('animation', 'shake 0.5s');
                        setTimeout(() => {
                            $('.lock-container').css('animation', '');
                        }, 500);
                    }
                },
                error: function() {
                    errorMessage.text('Terjadi kesalahan!').show();
                    submitBtn.prop('disabled', false).html('<i class="fas fa-unlock mr-2"></i>Unlock');
                }
            });
        });

        // Focus on password input
        $('#password').focus();

        // Update lock time every second
        setInterval(() => {
            const now = new Date();
            $('#lockTime').text(now.toLocaleTimeString());
        }, 1000);

        // Enter key to submit
        $('#password').on('keypress', function(e) {
            if (e.which === 13) {
                $('#unlockForm').submit();
            }
        });
    });

    // Shake animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    `;
    document.head.appendChild(style);
    </script>
    <script>
// Auto check waktu lock setiap 30 detik
function checkLockTime() {
    $.ajax({
        url: '<?= base_url('auth/check_lock_status') ?>',
        method: 'GET',
        success: function(response) {
            if (response.expired) {
                window.location.href = response.redirect;
            }
        }
    });
}

// Jalankan setiap 30 detik
setInterval(checkLockTime, 30000);

// Juga jalankan saat halaman load
$(document).ready(function() {
    checkLockTime();
});
</script>
</body>
</html>