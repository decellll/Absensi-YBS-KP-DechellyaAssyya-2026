<style>
    :root {
        --theme-brown: #5e2a04;
        --theme-brown-dark: #3d1a01;
        --theme-orange: #fd7e14;
    }
    
    /* Brown Theme Accents */
    .text-theme { color: var(--theme-brown); }
    .bg-theme { background-color: var(--theme-brown); color: white; }
    .border-theme { border-color: var(--theme-brown) !important; }
    
    .card-dashboard {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
    }

    .card-header-theme {
        background: linear-gradient(135deg, var(--theme-brown), var(--theme-brown-dark));
        color: white;
        padding: 15px 20px;
        border-bottom: none;
    }

    .stat-widget {
        background-color: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        border-left: 5px solid var(--theme-brown);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-widget:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(94, 42, 4, 0.08);
        color: var(--theme-brown);
        font-size: 1.5rem;
    }

    /* Table Styles */
    .table-monitoring thead th {
        background-color: #f1f1f1;
        color: #555;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #ddd;
        padding: 12px 15px;
    }
    .table-monitoring tbody td {
        vertical-align: middle;
        padding: 12px 15px;
        font-size: 0.9rem;
        border-bottom: 1px solid #eee;
    }
    .table-monitoring tbody tr:hover {
        background-color: #fdfdfd;
    }

    /* Progress Bar */
    .progress-thin {
        height: 8px;
        border-radius: 4px;
        background-color: #e9ecef;
        margin-top: 5px;
        overflow: hidden;
    }

    /* Action Buttons */
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s;
        border: none;
    }
    .btn-action-view { background: rgba(94, 42, 4, 0.1); color: var(--theme-brown); }
    .btn-action-view:hover { background: var(--theme-brown); color: white; }

    /* Badges */
    .monitoring-card {
        background: white;
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%;
        border-top: 3px solid var(--theme-brown);
    }
    .monitoring-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
</style>

<div class="row g-3 mb-4">
    <!-- Summary Widgets (Compact Top Row) -->
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-widget d-flex align-items-center h-100">
            <div class="stat-icon flex-shrink-0 me-3">
                <i class="bi bi-calendar-week"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tanggal</small>
                <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1rem;"><?= date('d M Y') ?></h5>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-widget d-flex align-items-center h-100">
            <div class="stat-icon flex-shrink-0 me-3">
                <i class="bi bi-buildings-fill"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Sekolah</small>
                <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1rem;"><?= $total_sekolah ?> Unit</h5>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-widget d-flex align-items-center h-100">
            <div class="stat-icon flex-shrink-0 me-3">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Pengguna</small>
                <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1rem;"><?= $total_pengguna ?> Orang</h5>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <div class="stat-widget d-flex align-items-center h-100" style="background: linear-gradient(135deg, var(--theme-brown), var(--theme-brown-dark)); border: none;">
            <div class="stat-icon flex-shrink-0 me-3" style="background: rgba(255,255,255,0.2); color: white;">
                <i class="bi bi-activity"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-white-50 text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status</small>
                <h5 class="mb-0 fw-bold text-white text-truncate" style="font-size: 1rem;">Aktif</h5>
            </div>
        </div>
    </div>
</div>

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h6 class="mb-0 fw-bold text-theme"><i class="bi bi-grid-fill me-2"></i>Monitoring Realtime</h6>
        <small class="text-muted" style="font-size: 0.75rem;">Reset otomatis 24 jam</small>
    </div>
    <button class="btn btn-sm btn-light text-theme fw-bold shadow-sm py-1 px-3" onclick="location.reload()" style="font-size: 0.8rem;">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
</div>

<!-- Monitoring Grid (Compact Cards) -->
<div class="row g-3 mb-4">
    <?php if (!empty($monitoring)): ?>
        <?php foreach ($monitoring as $m): ?>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="monitoring-card p-3 position-relative">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="overflow-hidden pe-2">
                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="<?= $m->nama_sekolah ?>"><?= $m->nama_sekolah ?></h6>
                        <div class="small text-muted text-truncate" style="font-size: 0.75rem;">
                            <i class="bi bi-geo-alt me-1"></i><?= $m->alamat ?? '-' ?>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <span class="fw-bold <?= $m->persentase >= 80 ? 'text-success' : ($m->persentase >= 50 ? 'text-warning' : 'text-danger') ?>" style="font-size: 1.1rem;">
                            <?= $m->persentase ?>%
                        </span>
                    </div>
                </div>

                <div class="progress progress-thin mb-3" style="height: 6px;">
                    <div class="progress-bar <?= $m->persentase >= 80 ? 'bg-success' : ($m->persentase >= 50 ? 'bg-warning' : 'bg-danger') ?>" 
                         role="progressbar" 
                         style="width: <?= $m->persentase ?>%"></div>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="btn-detail p-2 rounded bg-success bg-opacity-10 border border-success border-opacity-25 text-center cursor-pointer h-100"
                             data-id="<?= $m->id_sekolah ?>" 
                             data-status="hadir" 
                             data-bs-toggle="modal" 
                             data-bs-target="#detailModal"
                             role="button">
                            <small class="d-block text-success opacity-75" style="font-size: 0.7rem; font-weight: 600;">HADIR</small>
                            <span class="fw-bold text-success"><?= $m->hadir ?></span>
                            <?php if($m->pulang > 0): ?>
                                <small class="d-block text-muted mt-1" style="font-size: 0.65rem;">(<?= $m->pulang ?> Selesai)</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="btn-detail p-2 rounded bg-danger bg-opacity-10 border border-danger border-opacity-25 text-center cursor-pointer h-100"
                             data-id="<?= $m->id_sekolah ?>" 
                             data-status="tidak_hadir" 
                             data-bs-toggle="modal" 
                             data-bs-target="#detailModal"
                             role="button">
                            <small class="d-block text-danger opacity-75" style="font-size: 0.7rem; font-weight: 600;">BELUM</small>
                            <span class="fw-bold text-danger"><?= $m->tidak_hadir ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="text-center py-5 text-muted">
                <i class="bi bi-info-circle fs-1 mb-2 opacity-50"></i>
                <p>Belum ada data sekolah yang terdaftar.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Bottom Section: Chart -->
<div class="row g-3">
    <!-- Chart Section (Full Width) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Tren Kehadiran Mingguan</h6>
                        <small class="text-muted">Grafik jumlah pegawai hadir dalam 7 hari terakhir</small>
                    </div>
                    <div class="badge bg-theme bg-opacity-10 text-theme px-3 py-2 rounded-pill">
                        <i class="bi bi-graph-up me-1"></i> Analisis
                    </div>
                </div>
                <div style="height: 300px; width: 100%;">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail (Compact & Clean) -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h6 class="modal-title fw-bold text-dark">Detail Pegawai</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="modalContent" style="max-height: 500px; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-theme" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- CHART CONFIGURATION ---
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const trenData = <?= json_encode($tren_kehadiran) ?>;
    
    // Extract labels and data
    const labels = trenData.map(item => item.tanggal);
    const dataValues = trenData.map(item => item.jumlah);
    
    // Create gradient fill
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(94, 42, 4, 0.2)');
    gradient.addColorStop(1, 'rgba(94, 42, 4, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pegawai Hadir',
                data: dataValues,
                borderColor: '#5e2a04',
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#5e2a04',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#3d1a01',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [5, 5],
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // --- EXISTING MODAL LOGIC ---
    const detailBtns = document.querySelectorAll('.btn-detail');
    const modalContent = document.getElementById('modalContent');
    const modalTitle = document.querySelector('#detailModal .modal-title');

    detailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const idSekolah = this.getAttribute('data-id');
            const status = this.getAttribute('data-status');
            const statusText = status === 'hadir' ? 'Hadir' : 'Belum Hadir';
            const colorClass = status === 'hadir' ? 'text-success' : 'text-danger';
            
            modalTitle.innerHTML = `Pegawai <span class="${colorClass}">${statusText}</span>`;
            modalContent.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-theme" role="status"></div>
                    <p class="small text-muted mt-2 mb-0">Memuat data...</p>
                </div>
            `;

            const formData = new FormData();
            formData.append('id_sekolah', idSekolah);
            formData.append('status', status);

            fetch('<?= site_url('admin/ajax_monitoring_detail') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(html => {
                modalContent.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                modalContent.innerHTML = '<div class="p-3 text-center text-danger small">Gagal memuat data. Silakan coba lagi.</div>';
            });
        });
    });
});
</script>