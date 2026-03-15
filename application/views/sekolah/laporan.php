<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-secondary">Laporan Absensi</h2>
        <?php if ($mode == 'harian'): ?>
            <p class="text-muted mb-0">Harian: <?= date('d F Y', strtotime($tanggal)) ?></p>
        <?php else: ?>
            <p class="text-muted mb-0">Rentang: <?= date('d F Y', strtotime($tgl_mulai)) ?> s/d <?= date('d F Y', strtotime($tgl_selesai)) ?></p>
        <?php endif; ?>
    </div>
    <form class="d-flex align-items-center" method="get">
        <input type="date" name="tgl_mulai" class="form-control me-2 border-0 shadow-sm" value="<?= $tgl_mulai ?>">
        <span class="mx-1">s/d</span>
        <input type="date" name="tgl_selesai" class="form-control ms-2 me-2 border-0 shadow-sm" value="<?= $tgl_selesai ?>">
        <button type="submit" class="btn btn-primary shadow-sm"><i class="bi bi-calendar-check me-2"></i> Lihat</button>
    </form>
</div>

<div class="card-dashboard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0 text-center">
                <thead>
                    <tr>
                        <?php if ($mode == 'rentang'): ?>
                            <th class="ps-4 text-start">Tanggal</th>
                            <th class="text-start">Nama Pegawai</th>
                        <?php else: ?>
                            <th class="ps-4 text-start">Nama Pegawai</th>
                        <?php endif; ?>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th class="text-end pe-4">Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($mode == 'harian'): ?>
                        <?php foreach ($laporan as $row): ?>
                            <?php
                        $ci_log = null;
                        $co_log = null;
                        foreach ($row->logs as $log) {
                            if ($log->jenis == 'ci') $ci_log = $log;
                            if ($log->jenis == 'co') $co_log = $log;
                        }

                        $status_color = 'danger';
                        $status_text = 'Alpha / Tidak Lengkap';
                        $status_icon = 'x-circle';

                        if (!empty($row->izin)) {
                            $status_color = 'primary';
                            $status_text = 'Izin/Sakit';
                            $status_icon = 'envelope-paper';
                        } elseif ($ci_log && $co_log) {
                            if ($ci_log->di_dalam_radius && $co_log->di_dalam_radius) {
                                $status_color = 'success';
                                $status_text = 'Hadir Lengkap';
                                $status_icon = 'check-circle';
                            } else {
                                $status_color = 'warning';
                                $status_text = 'Hadir (Luar Lokasi)';
                                $status_icon = 'exclamation-circle';
                            }
                        } elseif ($ci_log && !$co_log) {
                            $jam_selesai_co = isset($sesi->jam_selesai_co) ? $sesi->jam_selesai_co : '23:59:59';
                            
                            $is_late = false;
                            $today = date('Y-m-d');
                            if ($tanggal < $today) {
                                $is_late = true;
                            } elseif ($tanggal == $today) {
                                $current_time = date('H:i:s');
                                if ($current_time > $jam_selesai_co) {
                                    $is_late = true;
                                }
                            }
                            
                            if ($is_late) {
                                $status_color = 'warning';
                                $status_text = 'Hadir Tanpa Keterangan Pulang';
                                $status_icon = 'exclamation-triangle';
                            } else {
                                $status_color = 'success';
                                $status_text = 'Sedang Bekerja';
                                $status_icon = 'clock';
                            }
                        } elseif ($co_log && !$ci_log) {
                             $status_color = 'danger'; 
                             $status_text = 'Data Tidak Valid (Hanya CO)';
                             $status_icon = 'question-circle';
                        }
                    ?>
                    <tr>
                        <td class="text-start ps-4 fw-bold text-dark"><?= $row->pegawai->nama ?></td>
                        
                        <td>
                            <?php if ($ci_log): ?>
                                <div class="fw-bold"><?= date('H:i', strtotime($ci_log->waktu)) ?></div>
                                <div class="small">
                                    <?= $ci_log->di_dalam_radius ? '<span class="text-success"><i class="bi bi-geo-alt-fill"></i> Dalam Radius</span>' : '<span class="text-danger"><i class="bi bi-geo-alt-fill"></i> Luar Radius</span>' ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($co_log): ?>
                                <div class="fw-bold"><?= date('H:i', strtotime($co_log->waktu)) ?></div>
                                <div class="small">
                                    <?= $co_log->di_dalam_radius ? '<span class="text-success"><i class="bi bi-geo-alt-fill"></i> Dalam Radius</span>' : '<span class="text-danger"><i class="bi bi-geo-alt-fill"></i> Luar Radius</span>' ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-end pe-4">
                             <span class="badge badge-custom bg-<?= $status_color ?> bg-opacity-10 text-<?= $status_color == 'warning' ? 'dark' : $status_color ?> border border-<?= $status_color ?>">
                                <i class="bi bi-<?= $status_icon ?> me-1"></i> <?= $status_text ?>
                            </span>
                        </td>
                    </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($laporan_range as $item): ?>
                            <?php $tanggal_item = $item['tanggal']; $sesi_item = $item['sesi']; ?>
                            <?php foreach ($item['laporan'] as $row): ?>
                                <?php
                        $ci_log = null;
                        $co_log = null;
                        foreach ($row->logs as $log) {
                            if ($log->jenis == 'ci') $ci_log = $log;
                            if ($log->jenis == 'co') $co_log = $log;
                        }

                        $status_color = 'danger';
                        $status_text = 'Alpha / Tidak Lengkap';
                        $status_icon = 'x-circle';

                        if (!empty($row->izin)) {
                            $status_color = 'primary';
                            $status_text = 'Izin/Sakit';
                            $status_icon = 'envelope-paper';
                        } elseif ($ci_log && $co_log) {
                            if ($ci_log->di_dalam_radius && $co_log->di_dalam_radius) {
                                $status_color = 'success';
                                $status_text = 'Hadir Lengkap';
                                $status_icon = 'check-circle';
                            } else {
                                $status_color = 'warning';
                                $status_text = 'Hadir (Luar Lokasi)';
                                $status_icon = 'exclamation-circle';
                            }
                        } elseif ($ci_log && !$co_log) {
                            $jam_selesai_co = isset($sesi_item->jam_selesai_co) ? $sesi_item->jam_selesai_co : '23:59:59';
                            
                            $is_late = false;
                            $today = date('Y-m-d');
                            if ($tanggal_item < $today) {
                                $is_late = true;
                            } elseif ($tanggal_item == $today) {
                                $current_time = date('H:i:s');
                                if ($current_time > $jam_selesai_co) {
                                    $is_late = true;
                                }
                            }
                            
                            if ($is_late) {
                                $status_color = 'warning';
                                $status_text = 'Hadir Tanpa Keterangan Pulang';
                                $status_icon = 'exclamation-triangle';
                            } else {
                                $status_color = 'success';
                                $status_text = 'Sedang Bekerja';
                                $status_icon = 'clock';
                            }
                        } elseif ($co_log && !$ci_log) {
                             $status_color = 'danger'; 
                             $status_text = 'Data Tidak Valid (Hanya CO)';
                             $status_icon = 'question-circle';
                        }
                    ?>
                    <tr>
                        <td class="text-start ps-4 fw-bold text-dark"><?= date('d M Y', strtotime($tanggal_item)) ?></td>
                        <td class="text-start fw-bold text-dark"><?= $row->pegawai->nama ?></td>
                        
                        <td>
                            <?php if ($ci_log): ?>
                                <div class="fw-bold"><?= date('H:i', strtotime($ci_log->waktu)) ?></div>
                                <div class="small">
                                    <?= $ci_log->di_dalam_radius ? '<span class="text-success"><i class="bi bi-geo-alt-fill"></i> Dalam Radius</span>' : '<span class="text-danger"><i class="bi bi-geo-alt-fill"></i> Luar Radius</span>' ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($co_log): ?>
                                <div class="fw-bold"><?= date('H:i', strtotime($co_log->waktu)) ?></div>
                                <div class="small">
                                    <?= $co_log->di_dalam_radius ? '<span class="text-success"><i class="bi bi-geo-alt-fill"></i> Dalam Radius</span>' : '<span class="text-danger"><i class="bi bi-geo-alt-fill"></i> Luar Radius</span>' ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-end pe-4">
                             <span class="badge badge-custom bg-<?= $status_color ?> bg-opacity-10 text-<?= $status_color == 'warning' ? 'dark' : $status_color ?> border border-<?= $status_color ?>">
                                <i class="bi bi-<?= $status_icon ?> me-1"></i> <?= $status_text ?>
                            </span>
                        </td>
                    </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
