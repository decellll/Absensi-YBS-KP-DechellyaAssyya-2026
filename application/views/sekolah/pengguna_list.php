<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Daftar Pengguna</h2>
        <p class="text-muted mb-0">Manajemen staf dan guru sekolah</p>
    </div>
    <a href="<?= site_url('sekolah/pengguna_tambah') ?>" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-2"></i> Tambah Pengguna</a>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>Username</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pengguna as $p): ?>
                    <tr>
                        <td class="ps-4">
                             <div class="fw-bold text-dark"><?= $p->nama ?></div>
                             <div class="small text-muted">ID: #<?= $p->id_pengguna ?></div>
                        </td>
                        <td class="text-muted"><?= $p->username ?></td>
                        <td>
                            <?php 
                            $badge = 'secondary';
                            $icon = 'person';
                            if ($p->peran == 'admin_sekolah') { $badge = 'warning'; $icon = 'building'; }
                            elseif ($p->peran == 'pegawai') { $badge = 'info'; $icon = 'person-badge'; }
                            ?>
                             <span class="badge badge-custom bg-<?= $badge ?> bg-opacity-10 text-<?= $badge == 'warning' ? 'dark' : $badge ?> border border-<?= $badge ?>">
                                <i class="bi bi-<?= $icon ?> me-1"></i> <?= ucwords(str_replace('_', ' ', $p->peran)) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p->status_aktif): ?>
                                <span class="badge badge-custom bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle me-1"></i> Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-custom bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle me-1"></i> Non-aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="<?= site_url('sekolah/pengguna_edit/' . $p->id_pengguna) ?>" class="btn btn-sm btn-light text-warning border me-1"><i class="bi bi-pencil"></i></a>
                            <a href="<?= site_url('sekolah/pengguna_hapus/' . $p->id_pengguna) ?>" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>