<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Kelola Sesi Absensi</h2>
        <p class="text-muted mb-0">Pilih sekolah untuk mengatur jadwal sesi</p>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($sekolah as $s): ?>
    <div class="col-md-6 col-xl-4">
        <div class="card-dashboard h-100 hover-shadow transition-all">
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-building text-primary fs-3"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2"><?= $s->nama_sekolah ?></h5>
                <p class="text-muted small mb-4" style="min-height: 40px;"><?= $s->alamat ?></p>
                
                <a href="<?= site_url('admin/sesi_kelola/' . $s->id_sekolah) ?>" class="btn btn-outline-primary w-100 fw-bold">
                    <i class="bi bi-clock-history me-2"></i> Kelola Jadwal
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if(empty($sekolah)): ?>
    <div class="col-12">
        <div class="alert alert-info text-center border-0 shadow-sm py-5">
            <i class="bi bi-info-circle fs-1 mb-3 d-block"></i>
            <h5 class="fw-bold">Belum Ada Data Sekolah</h5>
            <p class="mb-0">Silakan tambahkan data sekolah terlebih dahulu.</p>
        </div>
    </div>
    <?php endif; ?>
</div>