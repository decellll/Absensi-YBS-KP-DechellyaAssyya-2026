<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin Sekolah - Absensi YBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/login.css') ?>" rel="stylesheet">
    <style>
        .login-left { background: linear-gradient(135deg, #198754 0%, #157347 100%) !important; }
        .btn-login { background-color: #198754 !important; border-color: #198754 !important; }
        .btn-login:hover { background-color: #157347 !important; border-color: #146c43 !important; }
        .text-primary { color: #198754 !important; }
    </style>
</head>
<body>

<div class="row m-0 login-container">
    <!-- Left Side -->
    <div class="col-md-6 p-0 login-left d-none d-md-flex">
        <div class="circle-decoration c-1"></div>
        <div class="circle-decoration c-2"></div>
        <div class="circle-decoration c-3"></div>
        
        <i class="bi bi-building-gear text-white" style="font-size: 5rem; margin-bottom: 20px; z-index: 1;"></i>
        <h1 class="login-brand-text">ADMIN SEKOLAH</h1>
        <p class="text-white-50 fs-5 text-center px-5 mt-3 position-relative z-1">
            Portal Manajemen Sekolah<br>Yayasan Bina Sampurna
        </p>
    </div>
    
    <!-- Right Side -->
    <div class="col-md-6 p-0 login-right">
        <div class="login-form-container">
            <div class="d-md-none text-center mb-4">
                 <div class="login-logo-mobile">
                    <i class="bi bi-building-gear"></i>
                 </div>
                 <h3 class="fw-bold text-success">ADMIN SEKOLAH</h3>
            </div>
        
            <div class="login-header d-none d-md-block">
                <h2 class="fw-bold text-dark">Portal Admin</h2>
                <p class="text-muted">Masuk sebagai Administrator Sekolah.</p>
            </div>
            
            <div class="login-header d-md-none">
                 <p class="text-muted">Silakan masuk ke akun Admin</p>
            </div>

            <!-- Flashdata Messages -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('auth/admin_login') ?>" method="post">
                <div class="form-floating form-floating-custom mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autofocus>
                    <label for="username">Username Admin</label>
                </div>
                
                <div class="form-floating form-floating-custom mb-4">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label text-muted small" for="remember">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login fw-bold">
                    MASUK SEBAGAI ADMIN <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="login-footer">
                <p class="mb-2">&copy; <?= date('Y') ?> Yayasan Bina Sampurna. Hak Cipta Dilindungi.</p>
                <a href="<?= site_url('auth/login') ?>" class="text-decoration-none small text-muted"><i class="bi bi-person-badge me-1"></i> Masuk Pegawai</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>