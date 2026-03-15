<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Validasi Absensi Luar Lokasi</h2>
        <p class="text-muted mb-0">Tentukan apakah absensi luar radius dihitung hadir atau tidak</p>
    </div>
    <form class="d-flex" method="get">
        <input type="date" name="tanggal" class="form-control me-2 border-0 shadow-sm" value="<?= $tanggal ?>">
        <button type="submit" class="btn btn-primary shadow-sm"><i class="bi bi-calendar-check me-2"></i> Lihat</button>
    </form>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Pegawai</th>
                        <th>Jenis</th>
                        <th>Waktu</th>
                        <th>Jarak</th>
                        <th>Status Lokasi</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada absensi luar lokasi pada tanggal ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= $log->nama ?></td>
                            <td>
                                <span class="badge badge-custom bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                    <?= $log->jenis == 'ci' ? 'Check-In' : 'Check-Out' ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= date('d M Y', strtotime($log->waktu)) ?></div>
                                <div class="small text-muted"><?= date('H:i', strtotime($log->waktu)) ?></div>
                            </td>
                            <td>
                                <span class="text-danger fw-bold"><?= number_format($log->jarak_meter, 0) ?> m</span>
                            </td>
                            <td>
                                <?php if ($log->validasi_lokasi == 'pending'): ?>
                                    <span class="badge badge-custom bg-warning bg-opacity-10 text-dark border border-warning"><i class="bi bi-hourglass-split me-1"></i> Menunggu Validasi</span>
                                <?php elseif ($log->validasi_lokasi == 'disetujui'): ?>
                                    <span class="badge badge-custom bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-check-circle me-1"></i> Disetujui (Dihitung Hadir)</span>
                                <?php elseif ($log->validasi_lokasi == 'ditolak'): ?>
                                    <span class="badge badge-custom bg-danger bg-opacity-10 text-danger border border-danger"><i class="bi bi-x-circle me-1"></i> Ditolak (Tidak Dihitung)</span>
                                <?php else: ?>
                                    <span class="badge badge-custom bg-secondary bg-opacity-10 text-secondary border border-secondary">Dalam Radius</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($log->validasi_lokasi == 'pending'): ?>
                                    <a href="<?= site_url('sekolah/validasi_lokasi_aksi/' . $log->id_log . '/disetujui') ?>" class="btn btn-sm btn-success shadow-sm me-1" onclick="return confirm('Setujui absensi ini sebagai hadir?')"><i class="bi bi-check-lg"></i> Hitung Hadir</a>
                                    <a href="<?= site_url('sekolah/validasi_lokasi_aksi/' . $log->id_log . '/ditolak') ?>" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Tolak absensi ini sehingga tidak dihitung hadir?')"><i class="bi bi-x-lg"></i> Jadikan Alpha</a>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="bi bi-lock-fill"></i> Sudah Diputuskan</span>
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

