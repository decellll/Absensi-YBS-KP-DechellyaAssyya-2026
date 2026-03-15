<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Absensi YBS' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/responsive.css') ?>" rel="stylesheet">
</head>
<body>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="sidebar d-none d-md-block" id="sidebar-wrapper">
        <div class="sidebar-header">
            <div class="d-flex align-items-center justify-content-center">
                <i class="bi bi-grid-1x2-fill me-2 fs-4 text-warning"></i>
                <span class="fw-bold fs-5 letter-spacing-1">ABSENSI YBS</span>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="list-unstyled mb-0">
                <li class="px-4 py-2 text-white-50 small text-uppercase fw-bold">Menu Utama</li>
                <?php $peran = $this->session->userdata('peran'); ?>
                
                <?php if ($peran == 'super_admin'): ?>
                    <li><a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link <?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-3"></i> <span>Dashboard</span></a></li>
                    <li><a href="<?= site_url('admin/sekolah') ?>" class="sidebar-link <?= uri_string() == 'admin/sekolah' ? 'active' : '' ?>"><i class="bi bi-building me-3"></i> <span>Kelola Sekolah</span></a></li>
                    <li><a href="<?= site_url('admin/pengguna') ?>" class="sidebar-link <?= uri_string() == 'admin/pengguna' ? 'active' : '' ?>"><i class="bi bi-people me-3"></i> <span>Kelola Pengguna</span></a></li>
                    <li><a href="<?= site_url('admin/sesi') ?>" class="sidebar-link <?= uri_string() == 'admin/sesi' ? 'active' : '' ?>"><i class="bi bi-clock me-3"></i> <span>Kelola Sesi</span></a></li>
                    <li><a href="<?= site_url('admin/laporan') ?>" class="sidebar-link <?= uri_string() == 'admin/laporan' ? 'active' : '' ?>"><i class="bi bi-file-earmark-text me-3"></i> <span>Laporan</span></a></li>
                
                <?php elseif ($peran == 'admin_sekolah'): ?>
                    <li><a href="<?= site_url('sekolah/dashboard') ?>" class="sidebar-link <?= uri_string() == 'sekolah/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-3"></i> <span>Dashboard</span></a></li>
                    <li><a href="<?= site_url('sekolah/pengguna') ?>" class="sidebar-link <?= uri_string() == 'sekolah/pengguna' ? 'active' : '' ?>"><i class="bi bi-people me-3"></i> <span>Kelola Pengguna</span></a></li>
                    <li><a href="<?= site_url('sekolah/sesi') ?>" class="sidebar-link <?= uri_string() == 'sekolah/sesi' ? 'active' : '' ?>"><i class="bi bi-clock me-3"></i> <span>Sesi Absensi</span></a></li>
                    <li><a href="<?= site_url('sekolah/izin') ?>" class="sidebar-link <?= uri_string() == 'sekolah/izin' ? 'active' : '' ?>"><i class="bi bi-envelope-paper me-3"></i> <span>Persetujuan Izin</span></a></li>
                    <li><a href="<?= site_url('sekolah/validasi_lokasi') ?>" class="sidebar-link <?= uri_string() == 'sekolah/validasi_lokasi' ? 'active' : '' ?>"><i class="bi bi-geo-alt me-3"></i> <span>Validasi Luar Lokasi</span></a></li>
                    <li><a href="<?= site_url('sekolah/laporan') ?>" class="sidebar-link <?= uri_string() == 'sekolah/laporan' ? 'active' : '' ?>"><i class="bi bi-file-earmark-text me-3"></i> <span>Laporan</span></a></li>

                <?php elseif ($peran == 'pegawai'): ?>
                    <li><a href="<?= site_url('pegawai/dashboard') ?>" class="sidebar-link <?= uri_string() == 'pegawai/dashboard' ? 'active' : '' ?>"><i class="bi bi-house me-3"></i> <span>Dashboard</span></a></li>
                    <li><a href="<?= site_url('pegawai/riwayat') ?>" class="sidebar-link <?= uri_string() == 'pegawai/riwayat' ? 'active' : '' ?>"><i class="bi bi-clock-history me-3"></i> <span>Riwayat Absensi</span></a></li>
                    <li><a href="<?= site_url('pegawai/izin') ?>" class="sidebar-link <?= uri_string() == 'pegawai/izin' ? 'active' : '' ?>"><i class="bi bi-file-medical me-3"></i> <span>Pengajuan Izin/Sakit</span></a></li>
                <?php endif; ?>
                
                <li class="mt-4 px-4 py-2 text-white-50 small text-uppercase fw-bold">Akun</li>
                <li><a href="<?= site_url('logout') ?>" class="sidebar-link text-danger"><i class="bi bi-box-arrow-right me-3"></i> <span>Keluar</span></a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div id="page-content-wrapper" class="main-content w-100 flex-grow-1">
        <nav class="navbar navbar-expand-lg dashboard-navbar px-4 py-3 mb-4">
            <button class="btn btn-link text-dark d-md-none me-2 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-wrapper">
                <i class="bi bi-list fs-2"></i>
            </button>
            <h5 class="mb-0 fw-bold text-secondary d-none d-md-block"><?= $title ?? 'Dashboard' ?></h5>
            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
                        </div>
                        <div class="d-none d-md-block">
                            <div class="fw-bold small"><?= $this->session->userdata('nama') ?></div>
                            <div class="text-muted small" style="font-size: 0.75rem;"><?= ucfirst(str_replace('_', ' ', $peran)) ?></div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="dropdownUser1">
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <div class="content container-fluid px-4">
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4"><i class="bi bi-exclamation-circle me-2"></i> <?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success shadow-sm border-0 rounded-3 mb-4"><i class="bi bi-check-circle me-2"></i> <?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>
