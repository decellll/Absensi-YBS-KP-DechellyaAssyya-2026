<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Riwayat Absensi</h2>
        <p class="text-muted mb-0">Daftar seluruh riwayat kehadiran Anda</p>
    </div>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Jarak</th>
                        <th>Status Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data absensi.</td></tr>
                    <?php else: ?>
                        <?php foreach ($riwayat as $log): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?= date('d F Y', strtotime($log->waktu)) ?></td>
                            <td><?= date('H:i', strtotime($log->waktu)) ?></td>
                            <td>
                                <span class="badge badge-custom bg-<?= $log->jenis == 'ci' ? 'primary' : 'warning' ?> bg-opacity-10 text-<?= $log->jenis == 'ci' ? 'primary' : 'dark' ?> border border-<?= $log->jenis == 'ci' ? 'primary' : 'warning' ?>">
                                    <?= $log->jenis == 'ci' ? 'Check-In' : 'Check-Out' ?>
                                </span>
                            </td>
                            <td><?= number_format($log->jarak_meter, 0) ?> m</td>
                            <td>
                                <?php if ($log->di_dalam_radius): ?>
                                    <span class="text-success"><i class="bi bi-check-circle me-1"></i> Di Dalam Radius</span>
                                <?php else: ?>
                                    <?php if ($log->validasi_lokasi == 'pending'): ?>
                                        <span class="text-warning"><i class="bi bi-hourglass-split me-1"></i> Luar Radius (Menunggu Validasi Admin)</span>
                                    <?php elseif ($log->validasi_lokasi == 'disetujui'): ?>
                                        <span class="text-success"><i class="bi bi-check-circle me-1"></i> Luar Radius (Disetujui Admin)</span>
                                    <?php elseif ($log->validasi_lokasi == 'ditolak'): ?>
                                        <span class="text-danger"><i class="bi bi-x-circle me-1"></i> Luar Radius (Ditolak, Tidak Dihitung Hadir)</span>
                                    <?php else: ?>
                                        <span class="text-danger"><i class="bi bi-x-circle me-1"></i> Di Luar Radius</span>
                                    <?php endif; ?>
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
