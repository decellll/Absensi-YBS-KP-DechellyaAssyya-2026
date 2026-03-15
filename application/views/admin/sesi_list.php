<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Kelola Sesi Absensi</h2>
        <p class="text-muted mb-0">Atur jadwal dan waktu absensi sekolah</p>
    </div>
    <a href="<?= site_url('admin/sesi_tambah') ?>" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i> Buat Sesi Baru</a>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Sekolah</th>
                        <th>Jam Masuk (CI)</th>
                        <th>Jam Pulang (CO)</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sesi)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada sesi dibuat.</td></tr>
                    <?php else: ?>
                        <?php foreach ($sesi as $row): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= date('d M Y', strtotime($row->tanggal)) ?></td>
                            <td><i class="bi bi-building me-1 text-muted"></i> <?= $row->nama_sekolah ?></td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-clock me-1 text-primary"></i> <?= $row->jam_mulai_ci ?> - <?= $row->jam_selesai_ci ?></span></td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-clock me-1 text-danger"></i> <?= $row->jam_mulai_co ?> - <?= $row->jam_selesai_co ?></span></td>
                            <td class="text-end pe-4">
                                <a href="<?= site_url('admin/sesi_edit/' . $row->id_sesi) ?>" class="btn btn-sm btn-light text-primary border me-1"><i class="bi bi-pencil"></i></a>
                                <a href="<?= site_url('admin/sesi_hapus/' . $row->id_sesi) ?>" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Yakin ingin menghapus sesi ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

