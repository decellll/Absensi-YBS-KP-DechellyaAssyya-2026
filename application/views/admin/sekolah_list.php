<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Daftar Sekolah</h2>
        <p class="text-muted mb-0">Kelola data sekolah dan radius absensi</p>
    </div>
    <a href="<?= site_url('admin/sekolah_tambah') ?>" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i> Tambah Sekolah</a>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nama Sekolah</th>
                        <th>Alamat</th>
                        <th>Koordinat</th>
                        <th>Radius</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sekolah as $s): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?= $s->id_sekolah ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $s->nama_sekolah ?></div>
                        </td>
                        <td class="small text-muted" style="max-width: 250px;"><?= $s->alamat ?></td>
                        <td class="small"><i class="bi bi-geo-alt text-danger"></i> <?= $s->latitude ?>, <?= $s->longitude ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $s->radius_meter ?> m</span></td>
                        <td>
                            <?php if ($s->status_aktif): ?>
                                <span class="badge badge-custom bg-success bg-opacity-10 text-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-custom bg-danger bg-opacity-10 text-danger">Non-aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="<?= site_url('admin/sekolah_edit/' . $s->id_sekolah) ?>" class="btn btn-sm btn-light text-primary border me-1"><i class="bi bi-pencil"></i></a>
                            <a href="<?= site_url('admin/sekolah_hapus/' . $s->id_sekolah) ?>" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

