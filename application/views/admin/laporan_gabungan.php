<?php $export_base = site_url('admin/export_laporan') . '?' . $_SERVER['QUERY_STRING']; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Laporan Gabungan</h2>
        <p class="text-muted mb-0">Rekapitulasi absensi seluruh sekolah</p>
    </div>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-secondary shadow-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-file-earmark-arrow-down me-2"></i> Export
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="<?= $export_base . '&format=csv' ?>">
                    <i class="bi bi-filetype-csv me-2"></i> CSV
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="<?= $export_base . '&format=excel' ?>">
                    <i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="<?= $export_base . '&format=pdf' ?>" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF / Cetak
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="card-dashboard mb-4">
    <div class="card-header">Filter Data</div>
    <div class="card-body">
        <form action="" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Sekolah</label>
                <select name="id_sekolah" class="form-select border-0 bg-light">
                    <option value="">-- Semua Sekolah --</option>
                    <?php foreach ($sekolah_list as $s): ?>
                        <option value="<?= $s->id_sekolah ?>" <?= $this->input->get('id_sekolah') == $s->id_sekolah ? 'selected' : '' ?>>
                            <?= $s->nama_sekolah ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control border-0 bg-light" value="<?= $this->input->get('tanggal_mulai') ?: date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small text-uppercase text-muted">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" class="form-control border-0 bg-light" value="<?= $this->input->get('tanggal_akhir') ?: date('Y-m-d') ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i> Tampilkan Data</button>
            </div>
        </form>
    </div>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Sekolah</th>
                        <th>Nama Pegawai</th>
                        <th>Jenis</th>
                        <th>Jarak</th>
                        <th class="text-end pe-4">Status Radius</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada data ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= date('d/m/Y H:i', strtotime($log->waktu)) ?></td>
                            <td><i class="bi bi-building me-1 text-muted"></i> <?= $log->nama_sekolah ?></td>
                            <td>
                                <div class="fw-bold"><?= $log->nama ?></div>
                                <div class="small text-muted"><?= $log->username ?></div>
                            </td>
                            <td>
                                <span class="badge badge-custom bg-<?= $log->jenis == 'ci' ? 'success' : 'warning' ?> bg-opacity-10 text-<?= $log->jenis == 'ci' ? 'success' : 'warning' ?> border border-<?= $log->jenis == 'ci' ? 'success' : 'warning' ?>">
                                    <?= $log->jenis == 'ci' ? 'CHECK-IN' : 'CHECK-OUT' ?>
                                </span>
                            </td>
                            <td><i class="bi bi-geo-alt me-1 text-muted"></i> <?= number_format($log->jarak_meter, 0) ?> m</td>
                            <td class="text-end pe-4">
                                <?php if ($log->di_dalam_radius): ?>
                                    <span class="badge badge-custom bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle me-1"></i> Di Dalam Radius</span>
                                <?php else: ?>
                                    <span class="badge badge-custom bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle me-1"></i> Di Luar Radius</span>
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
