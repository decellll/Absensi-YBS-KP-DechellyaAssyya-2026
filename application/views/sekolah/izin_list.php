<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Persetujuan Izin / Sakit</h2>
        <p class="text-muted mb-0">Daftar pengajuan izin dari pegawai</p>
    </div>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Pegawai</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($izin)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pengajuan izin.</td></tr>
                    <?php else: ?>
                        <?php foreach ($izin as $i): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= $i->nama ?></td>
                            <td>
                                <span class="badge badge-custom bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                    <?= strtoupper($i->jenis) ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= date('d M Y', strtotime($i->tgl_mulai)) ?></div>
                                <div class="small text-muted">s/d <?= date('d M Y', strtotime($i->tgl_selesai)) ?></div>
                            </td>
                            <td class="text-muted fst-italic">"<?= $i->alasan ?>"</td>
                            <td>
                                <?php if ($i->status == 'pending'): ?>
                                    <span class="badge badge-custom bg-warning bg-opacity-10 text-dark border border-warning"><i class="bi bi-hourglass-split me-1"></i> Menunggu</span>
                                <?php elseif ($i->status == 'disetujui'): ?>
                                    <span class="badge badge-custom bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
                                <?php else: ?>
                                    <span class="badge badge-custom bg-danger bg-opacity-10 text-danger border border-danger"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($i->status == 'pending'): ?>
                                    <a href="<?= site_url('sekolah/izin_aksi/' . $i->id_izin . '/disetujui') ?>" class="btn btn-sm btn-success shadow-sm me-1" onclick="return confirm('Setujui pengajuan ini?')"><i class="bi bi-check-lg"></i> Setujui</a>
                                    <a href="<?= site_url('sekolah/izin_aksi/' . $i->id_izin . '/ditolak') ?>" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Tolak pengajuan ini?')"><i class="bi bi-x-lg"></i> Tolak</a>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="bi bi-lock-fill"></i> Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>