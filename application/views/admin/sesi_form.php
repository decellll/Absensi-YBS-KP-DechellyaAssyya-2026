<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary"><?= isset($sesi) ? 'Edit Sesi Absensi' : 'Buat Sesi Absensi' ?></h2>
        <p class="text-muted mb-0">Atur jadwal absensi harian sekolah</p>
    </div>
    <a href="<?= site_url('admin/sesi') ?>" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left me-2"></i> Kembali</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-dashboard">
            <div class="card-header"><?= isset($sesi) ? 'Edit Jadwal' : 'Form Jadwal Baru' ?></div>
            <div class="card-body p-4">
                <form action="" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Pilih Sekolah</label>
                            <select name="id_sekolah" class="form-select" required>
                                <option value="">-- Pilih Sekolah --</option>
                                <?php foreach ($sekolah_list as $s): ?>
                                    <option value="<?= $s->id_sekolah ?>" <?= set_select('id_sekolah', $s->id_sekolah, (isset($sesi) && $sesi->id_sekolah == $s->id_sekolah)) ?>><?= $s->nama_sekolah ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= form_error('id_sekolah', '<small class="text-danger mt-1">', '</small>') ?>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= set_value('tanggal', isset($sesi) ? $sesi->tanggal : '') ?>" required>
                            <?= form_error('tanggal', '<small class="text-danger mt-1">', '</small>') ?>
                        </div>
                        
                        <div class="col-12">
                            <div class="row g-4">
                                <!-- Sesi Check-in -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-primary border-opacity-25 bg-primary bg-opacity-10">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold text-primary mb-3"><i class="bi bi-box-arrow-in-right me-2"></i>Sesi Masuk (Check-In)</h6>
                                            <div class="mb-3">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Jam Mulai</label>
                                                <input type="time" name="jam_mulai_ci" class="form-control border-primary border-opacity-25" value="<?= set_value('jam_mulai_ci', isset($sesi) ? $sesi->jam_mulai_ci : '') ?>" required>
                                                <?= form_error('jam_mulai_ci', '<small class="text-danger">', '</small>') ?>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Jam Selesai</label>
                                                <input type="time" name="jam_selesai_ci" class="form-control border-primary border-opacity-25" value="<?= set_value('jam_selesai_ci', isset($sesi) ? $sesi->jam_selesai_ci : '') ?>" required>
                                                <?= form_error('jam_selesai_ci', '<small class="text-danger">', '</small>') ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sesi Check-out -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-warning border-opacity-25 bg-warning bg-opacity-10">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold text-dark mb-3"><i class="bi bi-box-arrow-left me-2"></i>Sesi Pulang (Check-Out)</h6>
                                            <div class="mb-3">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Jam Mulai</label>
                                                <input type="time" name="jam_mulai_co" class="form-control border-warning border-opacity-25" value="<?= set_value('jam_mulai_co', isset($sesi) ? $sesi->jam_mulai_co : '') ?>" required>
                                                <?= form_error('jam_mulai_co', '<small class="text-danger">', '</small>') ?>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label small text-muted text-uppercase fw-bold">Jam Selesai</label>
                                                <input type="time" name="jam_selesai_co" class="form-control border-warning border-opacity-25" value="<?= set_value('jam_selesai_co', isset($sesi) ? $sesi->jam_selesai_co : '') ?>" required>
                                                <?= form_error('jam_selesai_co', '<small class="text-danger">', '</small>') ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 pt-3 border-top text-end">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan Sesi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>