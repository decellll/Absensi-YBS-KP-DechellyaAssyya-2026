<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Kelola Sesi Absensi</h3>
    <a href="<?= site_url('sekolah/sesi_tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Sesi Baru</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk (Mulai - Selesai)</th>
                        <th>Jam Pulang (Mulai - Selesai)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sesi as $s): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($s->tanggal)) ?></td>
                        <td><?= date('H:i', strtotime($s->jam_mulai_ci)) ?> - <?= date('H:i', strtotime($s->jam_selesai_ci)) ?></td>
                        <td><?= date('H:i', strtotime($s->jam_mulai_co)) ?> - <?= date('H:i', strtotime($s->jam_selesai_co)) ?></td>
                        <td>
                            <a href="<?= site_url('sekolah/sesi_hapus/' . $s->id_sesi) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus sesi ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
