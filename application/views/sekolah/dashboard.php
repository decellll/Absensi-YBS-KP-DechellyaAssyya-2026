<style>
    :root {
        --theme-brown: #5e2a04;
        --theme-brown-dark: #3d1a01;
        --theme-orange: #fd7e14;
    }
    
    /* Brown Theme Accents */
    .text-theme { color: var(--theme-brown); }
    .bg-theme { background-color: var(--theme-brown); color: white; }
    
    .card-dashboard {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card-dashboard:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .stat-widget {
        background-color: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        border-left: 5px solid var(--theme-brown);
        height: 100%;
        transition: all 0.2s;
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

    /* Widget Colors */
    .border-success-theme { border-left-color: #198754 !important; }
    .icon-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
    
    .border-warning-theme { border-left-color: #ffc107 !important; }
    .icon-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
    
    .border-danger-theme { border-left-color: #dc3545 !important; }
    .icon-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }

    .border-info-theme { border-left-color: #0dcaf0 !important; }
    .icon-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }

    /* Monitoring Card */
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

    /* Progress Bar */
    .progress-thin {
        height: 8px;
        border-radius: 4px;
        background-color: #e9ecef;
        margin-top: 5px;
        overflow: hidden;
    }

    /* Action Buttons */
    .btn-detail {
        transition: all 0.2s;
    }
    .btn-detail:hover {
        opacity: 0.9;
    }
    .cursor-pointer { cursor: pointer; }
</style>

<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold text-secondary">Dashboard Sekolah</h2>
        <p class="text-muted mb-0">Total Pegawai: <span class="fw-bold text-theme"><?= $total_pegawai ?> Orang</span></p>
    </div>
    <div class="d-none d-md-block">
        <span class="badge bg-white text-secondary border px-3 py-2 shadow-sm">
            <i class="bi bi-calendar-check me-2"></i><?= date('d F Y') ?>
        </span>
    </div>
</div>

<!-- Summary Widgets -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-widget border-success-theme d-flex align-items-center">
            <div class="stat-icon icon-success flex-shrink-0 me-3">
                <i class="bi bi-check-lg"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Hadir</small>
                <h4 class="mb-0 fw-bold text-success"><?= $stats['hadir'] ?></h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-widget border-info-theme d-flex align-items-center">
            <div class="stat-icon icon-info flex-shrink-0 me-3">
                <i class="bi bi-envelope-paper"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Izin</small>
                <h4 class="mb-0 fw-bold text-info"><?= $stats['izin'] ?></h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-widget border-warning-theme d-flex align-items-center">
            <div class="stat-icon icon-warning flex-shrink-0 me-3">
                <i class="bi bi-heart-pulse"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Sakit</small>
                <h4 class="mb-0 fw-bold text-warning"><?= $stats['sakit'] ?></h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-widget border-danger-theme d-flex align-items-center">
            <div class="stat-icon icon-danger flex-shrink-0 me-3">
                <i class="bi bi-x-lg"></i>
            </div>
            <div class="overflow-hidden">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Alpa / Belum</small>
                <h4 class="mb-0 fw-bold text-danger"><?= $stats['alpa'] ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Monitoring Card Section (Replaces Table) -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold text-theme"><i class="bi bi-grid-fill me-2"></i>Monitoring Realtime</h6>
            <button class="btn btn-sm btn-light text-theme fw-bold shadow-sm" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </button>
        </div>

        <div class="monitoring-card p-4">
            <div class="row align-items-center">
                <!-- School Info -->
                <div class="col-md-5 mb-3 mb-md-0">
                    <h5 class="fw-bold text-dark mb-1"><?= $monitoring_item->nama_sekolah ?></h5>
                    <div class="text-muted small mb-3">
                        <i class="bi bi-geo-alt me-1"></i><?= $monitoring_item->alamat ?? '-' ?>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <span class="fw-bold display-6 me-3 <?= $monitoring_item->persentase >= 80 ? 'text-success' : ($monitoring_item->persentase >= 50 ? 'text-warning' : 'text-danger') ?>">
                            <?= $monitoring_item->persentase ?>%
                        </span>
                        <div class="flex-grow-1">
                            <small class="text-muted text-uppercase fw-bold">Kehadiran</small>
                            <div class="progress progress-thin" style="height: 8px;">
                                <div class="progress-bar <?= $monitoring_item->persentase >= 80 ? 'bg-success' : ($monitoring_item->persentase >= 50 ? 'bg-warning' : 'bg-danger') ?>" 
                                     role="progressbar" 
                                     style="width: <?= $monitoring_item->persentase ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="col-md-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="btn-detail p-3 rounded bg-success bg-opacity-10 border border-success border-opacity-25 text-center cursor-pointer h-100"
                                 onclick="showDetail('hadir')"
                                 data-bs-toggle="modal" 
                                 data-bs-target="#detailModal"
                                 role="button">
                                <small class="d-block text-success opacity-75 fw-bold mb-1">HADIR</small>
                                <h3 class="fw-bold text-success mb-0"><?= $monitoring_item->hadir ?></h3>
                                <?php if($monitoring_item->pulang > 0): ?>
                                    <small class="d-block text-muted mt-1">(<?= $monitoring_item->pulang ?> Selesai)</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="btn-detail p-3 rounded bg-danger bg-opacity-10 border border-danger border-opacity-25 text-center cursor-pointer h-100"
                                 onclick="showDetail('tidak_hadir')"
                                 data-bs-toggle="modal" 
                                 data-bs-target="#detailModal"
                                 role="button">
                                <small class="d-block text-danger opacity-75 fw-bold mb-1">BELUM / TIDAK HADIR</small>
                                <h3 class="fw-bold text-danger mb-0"><?= $monitoring_item->tidak_hadir ?></h3>
                                <small class="d-block text-muted mt-1">(Termasuk Izin/Sakit/Alpa)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart & Breakdown Section - Moved to Bottom -->
<div class="row g-3 mb-4">
    <!-- Chart Section -->
    <div class="col-12">
        <div class="card-dashboard h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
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

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-light py-3 px-3 border-bottom d-block">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="modal-title fw-bold text-dark" id="modalTitle">Detail Pegawai</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <input type="text" id="searchPegawai" class="form-control form-control-sm" placeholder="Cari nama pegawai...">
            </div>
            <div class="modal-body p-0" id="modalContent" style="min-height: 200px;">
                <div class="text-center py-5">
                    <div class="spinner-border text-theme" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Pass PHP data to JS
const laporanData = <?= json_encode($laporan_hari_ini) ?>;
const sesiInfo = <?= json_encode($sesi_hari_ini ?? null) ?>;

function showDetail(type) {
    const modalContent = document.getElementById('modalContent');
    const modalTitle = document.getElementById('modalTitle');
    
    // Set Title
    modalTitle.innerText = type === 'hadir' ? 'Daftar Pegawai Hadir' : 'Daftar Pegawai Belum/Tidak Hadir';
    
    // Filter Data
    let filtered = [];
    if (type === 'hadir') {
        filtered = laporanData.filter(row => {
            return row.logs && row.logs.some(l => l.jenis === 'ci');
        });
    } else {
        filtered = laporanData.filter(row => {
            return !row.logs || !row.logs.some(l => l.jenis === 'ci');
        });
    }
    
    // Generate HTML
    let html = '';
    if (filtered.length === 0) {
        html = '<div class="text-center py-5 text-muted"><i class="bi bi-clipboard-x fs-1 opacity-50 mb-2"></i><p>Tidak ada data.</p></div>';
    } else {
        html = '<div class="list-group list-group-flush">';
        filtered.forEach(row => {
            // Logic for times
            let ci = '-';
            let co = '-';
            let statusBadge = '';
            let statusClass = '';
            
            if (row.logs) {
                const logCi = row.logs.find(l => l.jenis === 'ci');
                const logCo = row.logs.find(l => l.jenis === 'co');
                
                if (logCi) ci = logCi.waktu.split(' ')[1].substring(0, 5);
                if (logCo) co = logCo.waktu.split(' ')[1].substring(0, 5);
                
                if (logCi && logCo) {
                    statusBadge = 'Sudah Pulang';
                    statusClass = 'bg-secondary bg-opacity-10 text-secondary border-secondary';
                } else if (logCi) {
                    // Cek apakah sudah lewat jam check-out
                    let isLate = false;
                    if (sesiInfo && sesiInfo.jam_selesai_co) {
                        const now = new Date();
                        const currentHours = String(now.getHours()).padStart(2, '0');
                        const currentMinutes = String(now.getMinutes()).padStart(2, '0');
                        const currentTime = `${currentHours}:${currentMinutes}`;
                        
                        // Asumsi format jam_selesai_co adalah HH:MM:SS
                        if (currentTime > sesiInfo.jam_selesai_co.substring(0, 5)) {
                            isLate = true;
                        }
                    }

                    if (isLate) {
                        statusBadge = 'Hadir Tanpa Keterangan Pulang';
                        statusClass = 'bg-warning bg-opacity-10 text-warning border-warning';
                    } else {
                        statusBadge = 'Sedang Bekerja';
                        statusClass = 'bg-success bg-opacity-10 text-success border-success';
                    }
                }
            }
            
            // If no attendance badge yet (meaning absent or just izin/sakit)
            if (!statusBadge) {
                if (row.izin) {
                    statusBadge = row.izin.jenis.charAt(0).toUpperCase() + row.izin.jenis.slice(1);
                    let color = row.izin.jenis == 'sakit' ? 'warning' : 'info';
                    statusClass = `bg-${color} bg-opacity-10 text-${color} border-${color}`;
                } else {
                    statusBadge = 'Alpa / Belum';
                    statusClass = 'bg-danger bg-opacity-10 text-danger border-danger';
                }
            }
            
            // Avatar Initial
            const initial = row.pegawai.nama ? row.pegawai.nama.charAt(0).toUpperCase() : '?';
            
            html += `
                <div class="list-group-item px-3 py-3 border-bottom-0 border-top">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-secondary border shadow-sm" style="width:40px;height:40px;">
                                ${initial}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size:0.95rem;">${row.pegawai.nama}</h6>
                                <small class="text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-clock me-1"></i>In: <span class="fw-bold ${ci !== '-' ? 'text-primary' : ''}">${ci}</span> • Out: <span class="fw-bold ${co !== '-' ? 'text-danger' : ''}">${co}</span>
                                </small>
                            </div>
                        </div>
                        <div>
                            <span class="badge border ${statusClass} rounded-pill px-3 py-2" style="font-weight: 600;">${statusBadge}</span>
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
    }
    
    modalContent.innerHTML = html;
}

// Search Functionality
document.getElementById('searchPegawai').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    const items = document.querySelectorAll('#modalContent .list-group-item');
    items.forEach(item => {
        const name = item.querySelector('h6').innerText.toLowerCase();
        if (name.includes(term)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});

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
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#5e2a04',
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
                    grid: { borderDash: [5, 5], color: '#f0f0f0' },
                    ticks: { precision: 0 }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>