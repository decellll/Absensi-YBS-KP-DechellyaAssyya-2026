<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Pengajuan Izin / Sakit</h2>
        <p class="text-muted mb-0">Ajukan permohonan ketidakhadiran</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-dashboard h-100">
            <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i> Form Pengajuan</div>
            <div class="card-body p-4">
                <form action="<?= base_url('pegawai/ajukan_izin') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Pengajuan</label>
                        <select name="jenis" class="form-select" required>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Alasan</label>
                        <textarea name="alasan" class="form-control" rows="4" required placeholder="Jelaskan alasan pengajuan..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="bi bi-send me-2"></i> Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-dashboard h-100">
            <div class="card-header"><i class="bi bi-clock-history me-2 text-success"></i> Riwayat Pengajuan</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Jenis</th>
                                <th>Alasan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayat)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat pengajuan.</td></tr>
                            <?php else: ?>
                                <?php foreach($riwayat as $row): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row->tgl_mulai)) ?></div>
                                        <div class="small text-muted">s/d <?= date('d M Y', strtotime($row->tgl_selesai)) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-custom bg-<?= $row->jenis == 'sakit' ? 'warning' : 'info' ?> bg-opacity-10 text-<?= $row->jenis == 'sakit' ? 'dark' : 'info' ?> border border-<?= $row->jenis == 'sakit' ? 'warning' : 'info' ?>">
                                            <?= ucfirst($row->jenis) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?= $row->alasan ?>">
                                            <?= $row->alasan ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            $status_class = 'secondary';
                                            $status_icon = 'clock';
                                            if($row->status == 'disetujui') { $status_class = 'success'; $status_icon = 'check-circle'; }
                                            if($row->status == 'ditolak') { $status_class = 'danger'; $status_icon = 'x-circle'; }
                                        ?>
                                        <span class="badge badge-custom bg-<?= $status_class ?> bg-opacity-10 text-<?= $status_class ?> border border-<?= $status_class ?>">
                                            <i class="bi bi-<?= $status_icon ?> me-1"></i> <?= ucfirst($row->status) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>