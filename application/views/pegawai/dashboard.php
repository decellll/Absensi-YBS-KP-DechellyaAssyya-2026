<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Dashboard Pegawai</h2>
        <p class="text-muted mb-0">Selamat datang kembali, <?= $this->session->userdata('nama') ?></p>
    </div>
    <div class="text-end">
        <div class="h5 mb-0 font-weight-bold text-dark"><?= date('d F Y') ?></div>
        <div class="small text-muted"><i class="bi bi-clock me-1"></i> <?= date('H:i') ?> WIB</div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Info Sekolah -->
    <div class="col-xl-6 col-md-6">
        <div class="card-dashboard h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-building me-2 text-primary"></i> Informasi Sekolah</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-white border p-3 rounded-circle me-3 shadow-sm">
                        <i class="bi bi-building text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><?= $sekolah->nama_sekolah ?></h5>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-pin-map me-1"></i> <?= $sekolah->latitude ?>, <?= $sekolah->longitude ?><br>
                            <i class="bi bi-broadcast me-1"></i> Radius: <?= $sekolah->radius_meter ?> meter
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Absensi -->
    <div class="col-xl-6 col-md-6">
        <div class="card-dashboard h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-success"></i> Status Absensi</span>
            </div>
            <div class="card-body">
                 <?php if ($sesi): ?>
                    <div class="d-flex justify-content-between mb-4">
                        <div class="text-center w-50 border-end pe-3">
                            <div class="small text-muted text-uppercase fw-bold mb-1">Check-In</div>
                            <div class="h5 fw-bold text-primary"><?= $sesi->jam_mulai_ci ?> - <?= ($sesi->jam_selesai_ci == '00:00:00' ? '23:59:59' : $sesi->jam_selesai_ci) ?></div>
                        </div>
                        <div class="text-center w-50 ps-3">
                            <div class="small text-muted text-uppercase fw-bold mb-1">Check-Out</div>
                            <div class="h5 fw-bold text-danger"><?= $sesi->jam_mulai_co ?> - <?= ($sesi->jam_selesai_co == '00:00:00' ? '23:59:59' : $sesi->jam_selesai_co) ?></div>
                        </div>
                    </div>
                    
                    <?php 
                        $has_ci = false; $has_co = false;
                        foreach($logs as $log) {
                            if($log->jenis == 'ci') $has_ci = true;
                            if($log->jenis == 'co') $has_co = true;
                        }
                        $now = date('H:i:s');
                        $jam_mulai_ci = $sesi->jam_mulai_ci;
                        $jam_mulai_co = $sesi->jam_mulai_co;
                        $jam_selesai_ci = ($sesi->jam_selesai_ci == '00:00:00') ? '23:59:59' : $sesi->jam_selesai_ci;
                        $jam_selesai_co = ($sesi->jam_selesai_co == '00:00:00') ? '23:59:59' : $sesi->jam_selesai_co;

                        $ci_open = ($jam_mulai_ci <= $jam_selesai_ci)
                            ? ($now >= $jam_mulai_ci && $now <= $jam_selesai_ci)
                            : ($now >= $jam_mulai_ci || $now <= $jam_selesai_ci);

                        $co_open = ($jam_mulai_co <= $jam_selesai_co)
                            ? ($now >= $jam_mulai_co && $now <= $jam_selesai_co)
                            : ($now >= $jam_mulai_co || $now <= $jam_selesai_co);
                    ?>

                    <div class="d-grid gap-2">
                        <?php if (!$has_ci): ?>
                            <?php if ($ci_open): ?>
                                <button onclick="getLocation('ci')" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Lakukan Check-in
                                </button>
                                <form id="form_ci" action="<?= base_url('pegawai/absen') ?>" method="post" style="display:none;">
                                    <input type="hidden" name="jenis" value="ci">
                                    <input type="hidden" name="latitude" id="lat_ci">
                                    <input type="hidden" name="longitude" id="lng_ci">
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg" disabled><i class="bi bi-slash-circle me-2"></i> Waktu Check-in Tutup</button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-success btn-lg" disabled><i class="bi bi-check-circle-fill me-2"></i> Sudah Check-in</button>
                        <?php endif; ?>

                        <?php if (!$has_co): ?>
                            <?php if ($co_open): ?>
                                <button onclick="getLocation('co')" class="btn btn-warning btn-lg shadow-sm text-dark">
                                    <i class="bi bi-box-arrow-left me-2"></i> Lakukan Check-out
                                </button>
                                <form id="form_co" action="<?= base_url('pegawai/absen') ?>" method="post" style="display:none;">
                                    <input type="hidden" name="jenis" value="co">
                                    <input type="hidden" name="latitude" id="lat_co">
                                    <input type="hidden" name="longitude" id="lng_co">
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg" disabled><i class="bi bi-slash-circle me-2"></i> Waktu Check-out Tutup</button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-success btn-lg" disabled><i class="bi bi-check-circle-fill me-2"></i> Sudah Check-out</button>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <div class="alert alert-warning mb-0 border-0 text-center py-4">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                        Tidak ada sesi absensi aktif hari ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function getLocation(type) {
    if (navigator.geolocation) {
        // Show loading state if needed
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('lat_' + type).value = position.coords.latitude;
            document.getElementById('lng_' + type).value = position.coords.longitude;
            document.getElementById('form_' + type).submit();
        }, function(error) {
            alert("Gagal mendapatkan lokasi. Pastikan GPS aktif dan izin diberikan.");
        });
    } else {
        alert("Browser ini tidak mendukung Geolocation.");
    }
}
</script>
