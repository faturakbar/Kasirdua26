<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Management OTP</h1>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar OTP Aktif</h6>
        </div>
        <div class="card-body">
            <?php if (empty($active_otps)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5>Tidak ada OTP aktif</h5>
                    <p class="text-muted">Semua permintaan OTP sudah diproses atau expired</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Kode OTP</th>
                                <th>Expired</th>
                                <th>Sisa Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($active_otps as $otp): ?>
                                <?php
                                $time_left = strtotime($otp->otp_expired) - time();
                                $minutes_left = floor($time_left / 60);
                                $seconds_left = $time_left % 60;
                                $is_critical = $minutes_left < 2;
                                ?>
                                <tr>
                                    <td><?= $otp->username ?></td>
                                    <td><?= $otp->nama ?></td>
                                    <td>
                                        <span class="badge badge-primary" style="font-size: 1.2em;">
                                            <?= $otp->otp_code ?>
                                        </span>
                                    </td>
                                    <td><?= date('H:i:s', strtotime($otp->otp_expired)) ?></td>
                                    <td>
                                        <span class="badge <?= $is_critical ? 'badge-danger' : 'badge-warning' ?>">
                                            <?= $minutes_left ?>m <?= $seconds_left ?>s
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info btn-copy" data-otp="<?= $otp->otp_code ?>">
                                            <i class="fas fa-copy"></i> Copy
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Instruksi untuk Admin</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Langkah-langkah:</h6>
                    <ol>
                        <li>User meminta reset password di halaman lupa password</li>
                        <li>Sistem akan generate OTP dan tampil di halaman ini</li>
                        <li>Admin berikan kode OTP ke user via WhatsApp/telepon/langsung</li>
                        <li>User input OTP di form verifikasi</li>
                        <li>User bisa reset password setelah OTP valid</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <h6>Template Pesan WhatsApp:</h6>
                    <div class="bg-light p-3 rounded">
                        <small>
                            "Halo [Nama User],<br><br>
                            Kode OTP untuk reset password Anda adalah: *[KODE OTP]*<br>
                            Berlaku hingga: [Waktu Expired]<br><br>
                            Salam,<br>
                            Admin Toko Fotokopi & ATK"
                        </small>
                    </div>
                    <button class="btn btn-sm btn-success mt-2" id="btnTemplate">
                        <i class="fas fa-copy"></i> Copy Template
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Copy OTP ke clipboard
document.querySelectorAll('.btn-copy').forEach(button => {
    button.addEventListener('click', function() {
        const otpCode = this.getAttribute('data-otp');
        navigator.clipboard.writeText(otpCode).then(() => {
            // Ganti icon sementara
            const originalHTML = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Copied!';
            this.classList.remove('btn-info');
            this.classList.add('btn-success');
            
            setTimeout(() => {
                this.innerHTML = originalHTML;
                this.classList.remove('btn-success');
                this.classList.add('btn-info');
            }, 2000);
        });
    });
});

// Copy template pesan
document.getElementById('btnTemplate').addEventListener('click', function() {
    const template = `Halo [Nama User],\n\nKode OTP untuk reset password Anda adalah: *[KODE OTP]*\nBerlaku hingga: [Waktu Expired]\n\nSalam,\nAdmin Toko Fotokopi & ATK`;
    
    navigator.clipboard.writeText(template).then(() => {
        const originalHTML = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> Template Copied!';
        this.classList.remove('btn-success');
        this.classList.add('btn-primary');
        
        setTimeout(() => {
            this.innerHTML = originalHTML;
            this.classList.remove('btn-primary');
            this.classList.add('btn-success');
        }, 2000);
    });
});

// Auto refresh setiap 30 detik
setTimeout(() => {
    window.location.reload();
}, 30000);
</script>