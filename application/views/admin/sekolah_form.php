<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary"><?= isset($sekolah) ? 'Edit' : 'Tambah' ?> Sekolah</h2>
        <p class="text-muted mb-0">Kelola data sekolah dan lokasi absensi</p>
    </div>
    <a href="<?= site_url('admin/sekolah') ?>" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Tampilkan Error Validasi -->
        <?php if (validation_errors()): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Gagal Menyimpan!</strong>
                <?= validation_errors() ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card-dashboard">
            <div class="card-header"><?= isset($sekolah) ? 'Data Sekolah' : 'Form Sekolah Baru' ?></div>
            <div class="card-body p-4">
                <form action="" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" value="<?= set_value('nama_sekolah', isset($sekolah) ? $sekolah->nama_sekolah : '') ?>" required placeholder="Masukkan nama sekolah">
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required placeholder="Jalan, No, Kota..."><?= set_value('alamat', isset($sekolah) ? $sekolah->alamat : '') ?></textarea>
                        </div>

                        <div class="col-12">
                             <div class="card bg-light border-0">
                                 <div class="card-body">
                                     <h6 class="card-title fw-bold text-primary mb-3"><i class="bi bi-geo-alt-fill me-2"></i>Koordinat Lokasi</h6>
                                     <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted">Latitude</label>
                                            <input type="text" name="latitude" id="lat" class="form-control font-monospace" value="<?= set_value('latitude', isset($sekolah) ? $sekolah->latitude : '') ?>" required placeholder="-6.175...">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted">Longitude</label>
                                            <input type="text" name="longitude" id="lng" class="form-control font-monospace" value="<?= set_value('longitude', isset($sekolah) ? $sekolah->longitude : '') ?>" required placeholder="106.827...">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small text-muted">Radius (Meter)</label>
                                            <input type="number" name="radius_meter" class="form-control" value="<?= set_value('radius_meter', isset($sekolah) ? $sekolah->radius_meter : '100') ?>" required>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <button type="button" class="btn btn-info btn-sm text-white" onclick="getLocation()">
                                                <i class="bi bi-crosshair me-1"></i> Ambil Lokasi Saya Saat Ini
                                            </button>
                                            <div class="form-text mt-2">
                                                Pastikan Anda berada di lokasi sekolah saat menekan tombol ini.
                                            </div>
                                        </div>
                                     </div>
                                 </div>
                             </div>
                        </div>

                        <?php if (isset($sekolah)): ?>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Status Sekolah</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_aktif" id="status1" value="1" <?= set_radio('status_aktif', '1', $sekolah->status_aktif == 1) ?>>
                                    <label class="form-check-label" for="status1">Aktif</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_aktif" id="status0" value="0" <?= set_radio('status_aktif', '0', $sekolah->status_aktif == 0) ?>>
                                    <label class="form-check-label" for="status0">Non-aktif</label>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="col-12 mt-4 pt-3 border-top text-end">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function getLocation() {
  if (navigator.geolocation) {
    // Optional: Add loading indicator
    navigator.geolocation.getCurrentPosition(showPosition, showError);
  } else { 
    alert("Geolocation tidak didukung oleh browser ini.");
  }
}

function showPosition(position) {
  document.getElementById("lat").value = position.coords.latitude;
  document.getElementById("lng").value = position.coords.longitude;
}

function showError(error) {
  switch(error.code) {
    case error.PERMISSION_DENIED:
      alert("Pengguna menolak permintaan Geolocation.");
      break;
    case error.POSITION_UNAVAILABLE:
      alert("Informasi lokasi tidak tersedia.");
      break;
    case error.TIMEOUT:
      alert("Permintaan lokasi timeout.");
      break;
    case error.UNKNOWN_ERROR:
      alert("Terjadi kesalahan yang tidak diketahui.");
      break;
  }
}
</script>