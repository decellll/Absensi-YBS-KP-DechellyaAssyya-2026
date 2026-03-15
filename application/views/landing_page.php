<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayasan Bina Sampurna - PPDB & Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="<?= base_url('assets/css/style.css') ?>?v=<?= time() ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/org-chart.css') ?>" rel="stylesheet">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">

    <!-- Navbar -->
    <nav id="navbar-example" class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-bank me-2"></i>PPDB BINA SAMPURNA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jenjang">Jenjang</a></li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary text-white" href="<?= site_url('login') ?>">Login Absensi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section text-center">
        <div class="container">
            <div class="hero-badge">SISTEM ABSENSI TERINTEGRASI</div>
            <h1 class="hero-title display-3 mb-4">YAYASAN BINA SAMPURNA</h1>
            <p class="hero-subtitle mb-5">Mewujudkan Generasi Cerdas, Berkarakter Islami, dan Siap Menghadapi Masa Depan Gemilang</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= site_url('login') ?>" class="btn btn-primary btn-lg">LOGIN ABSENSI</a>
                <a href="#jenjang" class="btn btn-outline-light btn-lg">PROGRAM PENDIDIKAN</a>
            </div>
        </div>
    </section>

    <!-- Stats Section (Floating) -->
    <div class="container stats-container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-number">4</div>
                    <div class="stats-label">Jenjang Pendidikan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-number">50+</div>
                    <div class="stats-label">Guru & Staf</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-number">500+</div>
                    <div class="stats-label">Siswa Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-number">1000+</div>
                    <div class="stats-label">Alumni</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tentang Kami -->
    <section id="tentang" class="py-5 mt-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded-4 shadow-lg w-100" alt="Gedung Sekolah">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <span class="section-subtitle">TENTANG KAMI</span>
                    <h2 class="section-title display-6">Membangun Peradaban Melalui Pendidikan Berkualitas</h2>
                    <p class="text-muted mb-4 lead" style="font-size: 1.1rem;">Yayasan Bina Sampurna berkomitmen untuk menyelenggarakan pendidikan yang holistik, memadukan kurikulum nasional dengan nilai-nilai keislaman yang kuat.</p>
                    <p class="text-muted mb-4">Kami percaya bahwa setiap anak adalah unik dan memiliki potensi luar biasa. Dengan fasilitas yang memadai dan tenaga pengajar yang profesional, kami siap mengantarkan putra-putri Anda menuju gerbang kesuksesan.</p>
                    
                    <ul class="list-unstyled mb-4">
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Kurikulum Terpadu (Nasional & Diniyah)</li>
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Lingkungan Belajar Kondusif & Islami</li>
                        <li class="mb-2 d-flex align-items-center"><i class="bi bi-check-circle-fill text-warning me-2"></i> Ekstrakurikuler Beragam & Berprestasi</li>
                    </ul>

                    <a href="#" class="btn btn-primary">Bergabung Bersama Kami</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi -->
    <section id="struktur" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="section-subtitle">STRUKTUR ORGANISASI</span>
                <h2 class="section-title display-5">Yayasan Bina Sampurna</h2>
                <div class="mx-auto bg-warning" style="height: 4px; width: 80px; margin-top: -10px;"></div>
                <p class="text-muted mt-3">Struktur kepengurusan yayasan yang solid dan profesional</p>
            </div>

            <div class="org-chart-container">
                <!-- Level 0: Pembina -->
                <div class="org-level">
                    <div class="org-card">
                        <div class="org-avatar">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <h5 class="org-name">H Otjo Sutisna</h5>
                        <div class="org-role">Pembina Yayasan</div>
                    </div>
                </div>

                <!-- Spacer -->
                <div class="line-spacer"></div>

                <!-- Level 1: Ketua -->
                <div class="org-level">
                    <div class="org-card">
                        <div class="org-avatar">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <h5 class="org-name">Teddy Julia Taufik, S.kep.</h5>
                        <div class="org-role">Ketua Yayasan</div>
                    </div>
                </div>

                <!-- Spacer -->
                <div class="line-spacer"></div>

                <!-- Level 2: Sekretaris & Bendahara -->
                <div class="branch-container branch-container-down">
                    <div class="branch-item">
                        <div class="org-card">
                            <div class="org-avatar">
                                <i class="bi bi-person-lines-fill"></i>
                            </div>
                            <h5 class="org-name">Cendra Nur Samsa</h5>
                            <div class="org-role">Sekretaris</div>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <div class="org-avatar">
                                <i class="bi bi-calculator-fill"></i>
                            </div>
                            <h5 class="org-name">Rina Sofiana, S.pd.</h5>
                            <div class="org-role">Bendahara</div>
                        </div>
                    </div>
                </div>

                <!-- Level 3: Bidang -->
                <div class="branch-container branch-container-down">
                    <div class="branch-item">
                        <div class="org-card">
                            <div class="org-avatar">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>
                            <h5 class="org-name">M Afif Abidin</h5>
                            <div class="org-role">Bidang Usaha</div>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <div class="org-avatar">
                                <i class="bi bi-megaphone-fill"></i>
                            </div>
                            <h5 class="org-name">M Fakhri Nashirudin</h5>
                            <div class="org-role">Bidang Humas</div>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <div class="org-avatar">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <h5 class="org-name">Rina Sofiana, S.pd.</h5>
                            <div class="org-role">Bidang Pendidikan</div>
                        </div>
                    </div>
                </div>

                <!-- Level 4: Unit Sekolah -->
                <div class="branch-container">
                    <div class="branch-item">
                        <div class="org-card">
                            <i class="bi bi-book-fill mb-1 text-primary fs-5"></i>
                            <h6 class="org-name">SDIT At-Taufik</h6>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <i class="bi bi-puzzle-fill mb-1 text-primary fs-5"></i>
                            <h6 class="org-name">Kober At-Taufik</h6>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <i class="bi bi-balloon-fill mb-1 text-primary fs-5"></i>
                            <h6 class="org-name">TK At-Taufik</h6>
                        </div>
                    </div>
                    <div class="branch-item">
                        <div class="org-card">
                            <i class="bi bi-bank2 mb-1 text-primary fs-5"></i>
                            <h6 class="org-name">SMPIT At-Taufik</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jenjang Pendidikan -->
    <section id="jenjang" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="section-subtitle">PROGRAM KAMI</span>
                <h2 class="section-title display-5">Jenjang Pendidikan</h2>
                <div class="mx-auto bg-warning" style="height: 4px; width: 80px; margin-top: -10px;"></div>
            </div>

            <div class="row g-4">
                <!-- KB -->
                <div class="col-lg-3 col-md-6">
                    <div class="edu-card">
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="bi bi-puzzle-fill"></i></div>
                        </div>
                        <div class="p-4 text-center">
                            <h4 class="edu-title">Kelompok Bermain</h4>
                            <p class="text-muted small mb-4">Pendidikan usia dini (3-4 tahun) dengan metode bermain sambil belajar yang menyenangkan.</p>
                            <ul class="edu-list">
                                <li>Motorik Halus &amp; Kasar</li>
                                <li>Sosialisasi Dini</li>
                                <li>Pengenalan Agama</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- TK -->
                <div class="col-lg-3 col-md-6">
                    <div class="edu-card">
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="bi bi-balloon"></i></div>
                        </div>
                        <div class="p-4 text-center">
                            <h4 class="edu-title">Taman Kanak-Kanak</h4>
                            <p class="text-muted small mb-4">Membentuk karakter dasar dan persiapan menuju sekolah dasar (4-6 tahun).</p>
                            <ul class="edu-list">
                                <li>Calistung Dasar</li>
                                <li>Hafalan Surat Pendek</li>
                                <li>Kemandirian</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- SD -->
                <div class="col-lg-3 col-md-6">
                    <div class="edu-card">
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="bi bi-book"></i></div>
                        </div>
                        <div class="p-4 text-center">
                            <h4 class="edu-title">Sekolah Dasar IT</h4>
                            <p class="text-muted small mb-4">Pondasi akademik dan akhlak yang kuat dengan kurikulum terpadu.</p>
                            <ul class="edu-list">
                                <li>Tahfidz Qur'an</li>
                                <li>Sains & Teknologi</li>
                                <li>Bahasa Arab & Inggris</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- SMP -->
                <div class="col-lg-3 col-md-6">
                    <div class="edu-card">
                        <div class="edu-card-header">
                            <div class="edu-icon"><i class="bi bi-mortarboard"></i></div>
                        </div>
                        <div class="p-4 text-center">
                            <h4 class="edu-title">SMP IT</h4>
                            <p class="text-muted small mb-4">Mencetak remaja berprestasi, visioner, dan berkepribadian Islami.</p>
                            <ul class="edu-list">
                                <li>Leadership Camp</li>
                                <li>Bina Pribadi Islami</li>
                                <li>Prestasi Akademik</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas & Keunggulan -->
    <section id="fasilitas" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="section-subtitle">KENAPA MEMILIH KAMI?</span>
                <h2 class="section-title display-5">Fasilitas & Keunggulan</h2>
                <div class="mx-auto bg-warning" style="height: 4px; width: 80px; margin-top: -10px;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-moon-stars-fill"></i>
                        </div>
                        <h4 class="edu-title">Lingkungan Islami</h4>
                        <p class="text-muted">Pembiasaan ibadah harian, sholat berjamaah, dhuha, dan budaya 5S (Senyum, Salam, Sapa, Sopan, Santun).</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                        <h4 class="edu-title">Guru Berkualitas</h4>
                        <p class="text-muted">Dididik oleh tenaga pengajar yang kompeten, berpengalaman, dan berdedikasi tinggi dalam mendidik siswa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h4 class="edu-title">Fasilitas Modern</h4>
                        <p class="text-muted">Laboratorium komputer, perpustakaan lengkap, ruang kelas ber-AC, dan sarana olahraga yang memadai.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h4 class="edu-title">Program Tahfidz</h4>
                        <p class="text-muted">Program unggulan hafalan Al-Qur'an dengan target hafalan tertentu untuk setiap jenjang pendidikan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h4 class="edu-title">Berprestasi</h4>
                        <p class="text-muted">Siswa didorong untuk mengembangkan bakat dan minat melalui berbagai kompetisi akademik maupun non-akademik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon-circle">
                            <i class="bi bi-bus-front-fill"></i>
                        </div>
                        <h4 class="edu-title">Antar Jemput</h4>
                        <p class="text-muted">Tersedia layanan antar jemput siswa yang aman dan nyaman menjangkau berbagai wilayah sekitar sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/6285175478007" target="_blank" class="floating-wa" title="Hubungi Kami via WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">YAYASAN BINA SAMPURNA</h5>
                    <p>Mewujudkan generasi Rabbani yang cerdas, mandiri, dan berakhlak mulia. Bergabunglah bersama kami untuk masa depan yang lebih baik.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#beranda" class="footer-link">Beranda</a></li>
                        <li><a href="#tentang" class="footer-link">Tentang Kami</a></li>
                        <li><a href="#jenjang" class="footer-link">Jenjang Pendidikan</a></li>
                        <li><a href="#" class="footer-link">Pendaftaran</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Unit Pendidikan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">Kelompok Bermain (KB)</a></li>
                        <li><a href="#" class="footer-link">Taman Kanak-Kanak (TK)</a></li>
                        <li><a href="#" class="footer-link">Sekolah Dasar IT (SDIT)</a></li>
                        <li><a href="#" class="footer-link">SMP IT</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Kontak Kami</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Jl. Pendidikan No. 123, Kota Harapan, Indonesia</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@binasampurna.sch.id</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> 0851-7547-8007</li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <div class="footer-bottom text-center">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Yayasan Bina Sampurna. All rights reserved.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg', 'navbar-scrolled');
            } else {
                navbar.classList.remove('shadow-lg', 'navbar-scrolled');
            }
        });
    </script>
</body>
</html>