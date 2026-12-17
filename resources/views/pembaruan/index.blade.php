@extends('layouts.app')

@section('title', 'Riwayat Pembaruan Data SIKEP (Audit Trail)')

@section('content')
<div class="container-fluid px-0" style="max-width: 100%; overflow-x: auto;">

    <!-- Page Header (like dashboard profile-banner) -->
    <div class="profile-banner" style="background: linear-gradient(135deg, var(--ma-dark) 0%, var(--ma-navy) 60%, var(--ma-teal-deep) 100%); max-width: 100%; overflow-x: auto;">
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
            <div class="bp-photo" style="width:62px; height:62px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center; font-size:1.8rem; color:#1B2F4B; border:2px solid rgba(255,255,255,0.35); flex-shrink: 0;">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div style="min-width: 0;">
                <h1 class="bp-name mb-1" style="font-family:'Outfit',sans-serif; font-size:1.15rem; font-weight:700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Riwayat Pembaruan Data SIKEP</h1>
                <div style="font-size:0.82rem; color:#FCD34D; font-weight:500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Audit Trail &amp; Grafik Perubahan Data Kepegawaian</div>
            </div>
        </div>
    </div>

    <!-- Gold Breadcrumb (like dashboard crumb-gold) -->
    <div class="crumb-gold" style="max-width: 100%;">
        <span class="cg-text" style="display: inline-flex; max-width: 100%; overflow: hidden;">
            <span class="cg-seg">Dashboard</span>
            &nbsp;&gt;&gt;&nbsp;
            <span class="cg-seg-strong">Riwayat Pembaruan</span>
        </span>
    </div>

    <!-- Header + Toolbar -->
    <div class="table-card mb-3" style="max-width: 100%;">
        <div class="table-toolbar mb-0" style="flex-wrap: wrap; gap: 0.5rem;">
            <div class="left" style="min-width: 0;">
                <h2 class="h5 fw-bold mb-0" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Riwayat Pembaruan Data SIKEP <span class="badge-code badge badge-status ms-2">Audit Trail</span></h2>
                <small class="text-muted" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 100%;">Catatan kronologis mutasi &amp; perubahan data kepegawaian beserta dokumen pendukung sah</small>
            </div>
            <div class="right" style="flex-shrink: 0; display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <button class="btn-tool" onclick="exportPembaruanExcel()" title="Ekspor data rekapitulasi pembaruan ke Excel">
                    <i class="bi bi-file-earmark-excel"></i> Ekspor Rekap Excel
                </button>
                <button class="btn-tool" onclick="exportAuditTrailExcel()" title="Ekspor audit trail lengkap ke Excel">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor Audit Trail
                </button>
                <span class="period-pill">Semester I 2026</span>
            </div>
        </div>

        <!-- alert integritas -->
        <div style="display:flex; align-items:center; gap:0.85rem; padding:0.85rem 1rem; border-top:1px solid var(--ma-border); background:#ECFDF5; color:#047857; flex-wrap: wrap; max-width: 100%;">
            <i class="bi bi-shield-check" style="font-size:1.4rem; flex-shrink: 0;"></i>
            <div class="small" style="min-width: 0;">
                <strong>Integritas Audit Trail Terjamin:</strong> Seluruh riwayat perubahan pada halaman ini bersifat <em>immutable</em> (tidak dapat diubah atau dihapus) guna menjamin akuntabilitas pengawasan internal Mahkamah Agung RI.
            </div>
        </div>
    </div>

    <!-- KPI kecil -->
    <div class="row g-3 mb-4" style="max-width: 100%;">
        <div class="col-md-4">
            <div class="card-stat" style="max-width: 100%;">
                <div class="d-flex justify-content-between align-items-center" style="flex-wrap: wrap;">
                    <div style="min-width: 0;">
                        <div class="card-stat-title" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Total Pembaruan Tercatat</div>
                        <div class="card-stat-value">28</div>
                        <div class="card-stat-sub">Semester I 2026</div>
                    </div>
                    <div class="card-stat-icon bg-primary" style="flex-shrink: 0;"><i class="bi bi-journals"></i></div>
                </div>
                <div class="card-stat-progress" style="width:100%;"></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat" style="max-width: 100%;">
                <div class="d-flex justify-content-between align-items-center" style="flex-wrap: wrap;">
                    <div style="min-width: 0;">
                        <div class="card-stat-title" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Diverifikasi Pimpinan</div>
                        <div class="card-stat-value text-success">22</div>
                        <div class="card-stat-sub">79% dari total tercatat</div>
                    </div>
                    <div class="card-stat-icon bg-success" style="flex-shrink: 0;"><i class="bi bi-patch-check-fill"></i></div>
                </div>
                <div class="card-stat-progress" style="width:79%; background:var(--ma-success);"></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat" style="max-width: 100%;">
                <div class="d-flex justify-content-between align-items-center" style="flex-wrap: wrap;">
                    <div style="min-width: 0;">
                        <div class="card-stat-title" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Menunggu Verifikasi</div>
                        <div class="card-stat-value">6</div>
                        <div class="card-stat-sub">Dalam antrean reviewer</div>
                    </div>
                    <div class="card-stat-icon" style="flex-shrink: 0;"><i class="bi bi-hourglass-split"></i></div>
                </div>
                <div class="card-stat-progress" style="width:21%;"></div>
            </div>
        </div>
    </div>

    <!-- Grafik Pembaruan per Modul Data -->
    <div class="row g-3 mb-4" style="max-width: 100%;">
        <div class="col-lg-7">
            <div class="table-card" style="max-width: 100%;">
                <div class="table-toolbar mb-0" style="flex-wrap: wrap;">
                    <div class="left">
                        <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line-fill me-2" style="color:var(--ma-teal);"></i>Tren Pembaruan per Modul (6 Bulan Terakhir)</h6>
                    </div>
                    <div class="right">
                        <select id="chartPeriod" class="form-select form-select-sm" style="width:auto; min-width:160px; font-size:0.78rem;" onchange="updateChartPeriod(this.value)">
                            <option value="6">6 Bulan</option>
                            <option value="12">12 Bulan</option>
                            <option value="24">24 Bulan</option>
                        </select>
                    </div>
                </div>
                <div style="padding:1.25rem; position:relative; height:360px; max-width: 100%;">
                    <canvas id="chartModulTrend" style="width:100%; height:100%; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="table-card" style="max-width: 100%;">
                <div class="table-toolbar mb-0">
                    <div class="left">
                        <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill me-2" style="color:var(--ma-teal);"></i>Distribusi Pembaruan per Modul</h6>
                    </div>
                </div>
                <div style="padding:1.25rem; position:relative; height:360px; max-width: 100%;">
                    <canvas id="chartModulDist" style="width:100%; height:100%; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Status Verifikasi Bulanan -->
    <div class="row g-3 mb-4" style="max-width: 100%;">
        <div class="col-lg-6">
            <div class="table-card" style="max-width: 100%;">
                <div class="table-toolbar mb-0">
                    <div class="left">
                        <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2" style="color:var(--ma-teal);"></i>Tren Verifikasi Bulanan</h6>
                    </div>
                </div>
                <div style="padding:1.25rem; position:relative; height:280px; max-width: 100%;">
                    <canvas id="chartVerifTrend" style="width:100%; height:100%; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-card" style="max-width: 100%;">
                <div class="table-toolbar mb-0">
                    <div class="left">
                        <h6 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2" style="color:var(--ma-teal);"></i>Rata-rata Waktu Verifikasi (Hari)</h6>
                    </div>
                </div>
                <div style="padding:1.25rem; position:relative; height:280px; max-width: 100%;">
                    <canvas id="chartAvgVerif" style="width:100%; height:100%; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel audit trail -->
    <div class="table-card" style="max-width: 100%;">
        <div class="table-toolbar mb-0" style="flex-wrap: wrap;">
            <div class="left">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2" style="color:var(--ma-teal);"></i>Histori Perubahan Data</h6>
            </div>
            <div class="right">
                <span class="text-muted small">Menampilkan <strong>4</strong> dari <strong style="color:var(--ma-teal);">28</strong> pembaruan</span>
            </div>
        </div>
        <div class="table-responsive" style="max-width: 100%; overflow-x: auto;">
            <table class="table table-custom mb-0" style="min-width: 100%; width: 100%;">
                <thead>
                    <tr>
                        <th style="width:45px;">No</th>
                        <th>Pegawai Terkait</th>
                        <th>Bidang Data</th>
                        <th>Nilai Data Lama</th>
                        <th>Nilai Data Baru</th>
                        <th>Dasar Dokumen / SK</th>
                        <th>Petugas &amp; Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-muted">1</td>
                        <td>
                            <div class="fw-bold">Ahmad Fauzi, S.H.</div>
                            <div class="small text-muted">NIP: 198504122011011003</div>
                        </td>
                        <td><span class="badge badge-kelompok">Pendidikan Formal</span></td>
                        <td><span style="color:var(--ma-danger);"><del>S1 Hukum</del></span></td>
                        <td><span class="fw-bold" style="color:var(--ma-success);">S2 Magister Hukum</span></td>
                        <td>
                            <div class="small fw-semibold">SK Pencantuman Gelar BKN</div>
                            <div class="small text-muted">No: 128/PG/BKN/2026</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">Admin Kepegawaian</div>
                            <div class="small text-muted">18 Okt 2026, 10:15 WIB</div>
                        </td>
                        <td><span class="badge-status badge-proses">Diajukan</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">2</td>
                        <td>
                            <div class="fw-bold">Budi Santoso, S.H., M.H.</div>
                            <div class="small text-muted">NIP: 198003112006041008</div>
                        </td>
                        <td><span class="badge badge-kelompok">Data Pokok / Pasangan</span></td>
                        <td><span style="color:var(--ma-danger);"><del>3201xxxxxxxx00 (14 Digit)</del></span></td>
                        <td><span class="fw-bold" style="color:var(--ma-success);">3201025508820002 (16 Digit)</span></td>
                        <td>
                            <div class="small fw-semibold">e-KTP &amp; Kartu Keluarga</div>
                            <div class="small text-muted">Kec. Cibinong No: 3201/KK/2024</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">Operator SIKEP</div>
                            <div class="small text-muted">15 Okt 2026, 14:40 WIB</div>
                        </td>
                        <td><span class="badge-status badge-diverifikasi"><i class="bi bi-patch-check-fill"></i> Diverifikasi</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">3</td>
                        <td>
                            <div class="fw-bold">Siti Aminah, A.Md.</div>
                            <div class="small text-muted">NIP: 199009182015032004</div>
                        </td>
                        <td><span class="badge badge-kelompok">Pangkat / Golongan</span></td>
                        <td><span style="color:var(--ma-danger);"><del>TMT 01/10/2024</del></span></td>
                        <td><span class="fw-bold" style="color:var(--ma-success);">TMT 01/04/2024</span></td>
                        <td>
                            <div class="small fw-semibold">SK Kenaikan Pangkat BKN</div>
                            <div class="small text-muted">No: 00452/BKN/KP/2024</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">Admin Kepegawaian</div>
                            <div class="small text-muted">13 Okt 2026, 09:20 WIB</div>
                        </td>
                        <td><span class="badge-status badge-diverifikasi"><i class="bi bi-patch-check-fill"></i> Diverifikasi</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">4</td>
                        <td>
                            <div class="fw-bold">Hendrawan, S.Kom.</div>
                            <div class="small text-muted">NIP: 199305142019031005</div>
                        </td>
                        <td><span class="badge badge-kelompok">Pelatihan &amp; Diklat</span></td>
                        <td><span class="small text-muted">(Kosong / Belum Ada)</span></td>
                        <td><span class="fw-bold" style="color:var(--ma-success);">Diklat Cyber Security BSSN</span></td>
                        <td>
                            <div class="small fw-semibold">Sertifikat Pusdiklat MA</div>
                            <div class="small text-muted">No: STTPL-892/MA/2026</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">Admin Kepegawaian</div>
                            <div class="small text-muted">11 Okt 2026, 11:05 WIB</div>
                        </td>
                        <td><span class="badge-status badge-diverifikasi"><i class="bi bi-patch-check-fill"></i> Diverifikasi</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div style="display:flex; justify-content:space-between; align-items:center; padding:0.85rem 1rem; border-top:1px solid var(--ma-border); flex-wrap: wrap; gap: 0.5rem; max-width: 100%;">
            <div class="small text-muted">Menampilkan 1 - 4 dari <strong>28</strong> pembaruan</div>
            <div class="d-flex gap-1">
                <button class="btn btn-sm btn-outline-teal" disabled><i class="bi bi-chevron-left"></i></button>
                <button class="btn btn-sm btn-teal">1</button>
                <button class="btn btn-sm btn-outline-teal">2</button>
                <button class="btn btn-sm btn-outline-teal">3</button>
                <button class="btn btn-sm btn-outline-teal">&hellip;</button>
                <button class="btn btn-sm btn-outline-teal"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>

    <!-- Spacer untuk footer -->
    <div style="height: 2rem; max-width: 100%;"></div>

</div>

@push('scripts')
<script>
// Chart.js data
const chartData = {
    labels6: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
    labels12: ['Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
    modul: {
        'Biodata': { color: '#1B2F4B', data6: [5, 3, 4, 6, 2, 4], data12: [4, 5, 3, 4, 6, 2, 5, 3, 4, 6, 2, 4] },
        'Pendidikan': { color: '#2563EB', data6: [2, 1, 3, 2, 4, 1], data12: [1, 2, 1, 3, 2, 4, 1, 2, 1, 3, 2, 4] },
        'Pangkat': { color: '#0EA5E9', data6: [3, 2, 1, 4, 3, 2], data12: [2, 3, 2, 1, 4, 3, 2, 3, 2, 1, 4, 3] },
        'Jabatan': { color: '#D97706', data6: [4, 5, 3, 2, 6, 4], data12: [3, 4, 5, 3, 2, 6, 4, 3, 4, 5, 3, 2] },
        'KGB': { color: '#10B981', data6: [1, 2, 2, 1, 3, 2], data12: [2, 1, 2, 2, 1, 3, 2, 1, 2, 2, 1, 3] },
        'PPN': { color: '#8B5CF6', data6: [0, 1, 0, 1, 0, 1], data12: [1, 0, 1, 0, 1, 0, 1, 0, 1, 0, 1, 0] },
        'Pensiun': { color: '#EF4444', data6: [0, 0, 1, 0, 1, 0], data12: [0, 0, 1, 0, 1, 0, 0, 1, 0, 1, 0, 0] },
        'Pelatihan': { color: '#F59E0B', data6: [2, 3, 4, 3, 5, 3], data12: [3, 2, 3, 4, 3, 5, 3, 2, 3, 4, 3, 5] },
        'Sertifikasi': { color: '#EC4899', data6: [1, 0, 1, 2, 1, 1], data12: [0, 1, 0, 1, 2, 1, 1, 0, 1, 0, 1, 2] }
    },
    verif: {
        diverifikasi: [18, 22, 20, 25, 28, 22],
        menunggu: [10, 6, 8, 3, 2, 6],
        ditolak: [2, 1, 1, 0, 1, 0]
    },
    avgVerif: [4.2, 3.8, 4.5, 3.2, 2.9, 3.5]
};

let chartModulTrend, chartModulDist, chartVerifTrend, chartAvgVerif;

function getModulData(period) {
    const labels = period === '12' ? chartData.labels12 : chartData.labels6;
    const datasets = [];
    Object.entries(chartData.modul).forEach(([key, val]) => {
        datasets.push({
            label: key,
            data: period === '12' ? val.data12 : val.data6,
            borderColor: val.color,
            backgroundColor: val.color + '20',
            fill: true,
            tension: 0.3,
            pointRadius: 4,
            pointHoverRadius: 6
        });
    });
    return { labels, datasets };
}

function initCharts() {
    // Chart 1: Tren Pembaruan per Modul (Line Chart)
    const ctx1 = document.getElementById('chartModulTrend').getContext('2d');
    const md1 = getModulData('6');
    chartModulTrend = new Chart(ctx1, {
        type: 'line',
        data: { labels: md1.labels, datasets: md1.datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 10 }, usePointStyle: true, padding: 15 } },
                tooltip: { backgroundColor: '#1B2F4B', titleFont: { size: 11 }, bodyFont: { size: 10 }, padding: 10 }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                y: { beginAtZero: true, grid: { color: '#E5E7EB' }, ticks: { font: { size: 10 }, stepSize: 1 } }
            }
        }
    });

    // Chart 2: Distribusi Pembaruan per Modul (Doughnut Chart)
    const ctx2 = document.getElementById('chartModulDist').getContext('2d');
    const totalPerModul = {};
    Object.entries(chartData.modul).forEach(([key, val]) => {
        totalPerModul[key] = val.data6.reduce((a,b) => a+b, 0);
    });
    chartModulDist = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: Object.keys(totalPerModul),
            datasets: [{
                data: Object.values(totalPerModul),
                backgroundColor: Object.entries(chartData.modul).map(([_,v]) => v.color),
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'right', labels: { font: { size: 10 }, usePointStyle: true, padding: 12 } },
                tooltip: { backgroundColor: '#1B2F4B', titleFont: { size: 11 }, bodyFont: { size: 10 }, padding: 10,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a,b) => a+b, 0);
                            const pct = ((context.raw / total) * 100).toFixed(1);
                            return context.label + ': ' + context.raw + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });

    // Chart 3: Tren Verifikasi Bulanan (Stacked Bar)
    const ctx3 = document.getElementById('chartVerifTrend').getContext('2d');
    chartVerifTrend = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: chartData.labels6,
            datasets: [
                { label: 'Diverifikasi', data: chartData.verif.diverifikasi, backgroundColor: '#10B981' },
                { label: 'Menunggu', data: chartData.verif.menunggu, backgroundColor: '#F59E0B' },
                { label: 'Ditolak', data: chartData.verif.ditolak, backgroundColor: '#EF4444' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 10 }, usePointStyle: true, padding: 15 } },
                tooltip: { backgroundColor: '#1B2F4B', titleFont: { size: 11 }, bodyFont: { size: 10 } }
            },
            scales: {
                x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 } } },
                y: { stacked: true, beginAtZero: true, grid: { color: '#E5E7EB' }, ticks: { font: { size: 10 }, stepSize: 5 } }
            }
        }
    });

    // Chart 4: Rata-rata Waktu Verifikasi (Line Chart)
    const ctx4 = document.getElementById('chartAvgVerif').getContext('2d');
    chartAvgVerif = new Chart(ctx4, {
        type: 'line',
        data: {
            labels: chartData.labels6,
            datasets: [{
                label: 'Rata-rata Hari',
                data: chartData.avgVerif,
                borderColor: '#D97706',
                backgroundColor: '#FEF3C7',
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: '#D97706',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#1B2F4B', titleFont: { size: 11 }, bodyFont: { size: 10 },
                    callbacks: {
                        label: function(context) {
                            return 'Rata-rata: ' + context.raw.toFixed(1) + ' hari';
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                y: { beginAtZero: true, min: 0, max: 6, grid: { color: '#E5E7EB' }, ticks: { font: { size: 10 }, stepSize: 1, callback: v => v + ' h' } }
            }
        }
    });

    // Force resize on load to ensure proper rendering
    setTimeout(() => {
        [chartModulTrend, chartModulDist, chartVerifTrend, chartAvgVerif].forEach(c => c && c.resize());
    }, 100);
}

function updateChartPeriod(period) {
    const md = getModulData(period);
    chartModulTrend.data.labels = md.labels;
    chartModulTrend.data.datasets.forEach((ds, i) => {
        ds.data = md.datasets[i].data;
    });
    chartModulTrend.update();
}

// Export rekapitulasi data pembaruan ke Excel
function exportPembaruanExcel() {
    const wb = XLSX.utils.book_new();
    const today = new Date().toISOString().split('T')[0];

    // Sheet 1: KPI Summary
    const kpiData = [
        ['Rekapitulasi Pembaruan Data SIKEP', '', '', ''],
        ['Periode', 'Semester I 2026', '', ''],
        ['Tanggal Ekspor', today, '', ''],
        ['', '', '', ''],
        ['Indikator', 'Jumlah', 'Persentase', 'Keterangan'],
        ['Total Pembaruan Tercatat', 28, '100%', 'Semua modul'],
        ['Diverifikasi Pimpinan', 22, '79%', 'Sudah diverifikasi'],
        ['Menunggu Verifikasi', 6, '21%', 'Dalam antrean reviewer'],
        ['', '', '', ''],
    ];
    const wsKpi = XLSX.utils.aoa_to_sheet(kpiData);
    wsKpi['!cols'] = [{wch: 30}, {wch: 15}, {wch: 15}, {wch: 30}];
    XLSX.utils.book_append_sheet(wb, wsKpi, 'Ringkasan KPI');

    // Sheet 2: Pembaruan per Modul (6 Bulan)
    const modulLabels = chartData.labels6;
    const modulKeys = Object.keys(chartData.modul);
    const modulHeader = ['Bulan', ...modulKeys, 'Total'];
    const modulRows = [modulHeader];
    
    for (let i = 0; i < modulLabels.length; i++) {
        const row = [modulLabels[i]];
        let total = 0;
        modulKeys.forEach(key => {
            const val = chartData.modul[key].data6[i];
            row.push(val);
            total += val;
        });
        row.push(total);
        modulRows.push(row);
    }
    // Add total row
    const totalRow = ['Total'];
    modulKeys.forEach(key => {
        totalRow.push(chartData.modul[key].data6.reduce((a,b) => a+b, 0));
    });
    totalRow.push(modulKeys.reduce((sum, key) => sum + chartData.modul[key].data6.reduce((a,b) => a+b, 0), 0));
    modulRows.push(totalRow);

    const wsModul = XLSX.utils.aoa_to_sheet(modulRows);
    wsModul['!cols'] = Array(modulKeys.length + 2).fill({wch: 15});
    XLSX.utils.book_append_sheet(wb, wsModul, 'Pembaruan per Modul');

    // Sheet 3: Status Verifikasi Bulanan
    const verifHeader = ['Bulan', 'Diverifikasi', 'Menunggu', 'Ditolak', 'Total'];
    const verifRows = [verifHeader];
    for (let i = 0; i < chartData.labels6.length; i++) {
        const d = chartData.verif.diverifikasi[i];
        const m = chartData.verif.menunggu[i];
        const t = chartData.verif.ditolak[i];
        verifRows.push([chartData.labels6[i], d, m, t, d + m + t]);
    }
    verifRows.push(['Total',
        chartData.verif.diverifikasi.reduce((a,b) => a+b, 0),
        chartData.verif.menunggu.reduce((a,b) => a+b, 0),
        chartData.verif.ditolak.reduce((a,b) => a+b, 0),
        chartData.verif.diverifikasi.reduce((a,b) => a+b, 0) +
        chartData.verif.menunggu.reduce((a,b) => a+b, 0) +
        chartData.verif.ditolak.reduce((a,b) => a+b, 0)
    ]);

    const wsVerif = XLSX.utils.aoa_to_sheet(verifRows);
    wsVerif['!cols'] = [{wch: 15}, {wch: 15}, {wch: 15}, {wch: 15}, {wch: 15}];
    XLSX.utils.book_append_sheet(wb, wsVerif, 'Status Verifikasi');

    // Sheet 4: Rata-rata Waktu Verifikasi
    const avgHeader = ['Bulan', 'Rata-rata Waktu (Hari)'];
    const avgRows = [avgHeader];
    chartData.labels6.forEach((label, i) => {
        avgRows.push([label, chartData.avgVerif[i]]);
    });
    avgRows.push(['Rata-rata Keseluruhan', (chartData.avgVerif.reduce((a,b) => a+b, 0) / chartData.avgVerif.length).toFixed(1)]);

    const wsAvg = XLSX.utils.aoa_to_sheet(avgRows);
    wsAvg['!cols'] = [{wch: 20}, {wch: 25}];
    XLSX.utils.book_append_sheet(wb, wsAvg, 'Waktu Verifikasi');

    XLSX.writeFile(wb, `Rekap_Pembaruan_SIKEP_${today}.xlsx`);
    showAlert('Rekapitulasi pembaruan berhasil diekspor ke Excel.');
}

// Export audit trail lengkap ke Excel
function exportAuditTrailExcel() {
    const wb = XLSX.utils.book_new();
    const today = new Date().toISOString().split('T')[0];

    // Sample audit trail data (in real app, fetch from server)
    const auditData = [
        ['No', 'Pegawai Terkait', 'NIP', 'Bidang Data', 'Nilai Data Lama', 'Nilai Data Baru', 'Dasar Dokumen / SK', 'Petugas', 'Tanggal', 'Status'],
        [1, 'Ahmad Fauzi, S.H.', '198504122011011003', 'Pendidikan Formal', 'S1 Hukum', 'S2 Magister Hukum', 'SK Pencantuman Gelar BKN No: 128/PG/BKN/2026', 'Admin Kepegawaian', '18 Okt 2026, 10:15 WIB', 'Diajukan'],
        [2, 'Budi Santoso, S.H., M.H.', '198003112006041008', 'Data Pokok / Pasangan', '3201xxxxxxxx00 (14 Digit)', '3201025508820002 (16 Digit)', 'e-KTP & Kartu Keluarga Kec. Cibinong No: 3201/KK/2024', 'Operator SIKEP', '15 Okt 2026, 14:40 WIB', 'Diverifikasi'],
        [3, 'Siti Aminah, A.Md.', '199009182015032004', 'Pangkat / Golongan', 'TMT 01/10/2024', 'TMT 01/04/2024', 'SK Kenaikan Pangkat BKN No: 00452/BKN/KP/2024', 'Admin Kepegawaian', '13 Okt 2026, 09:20 WIB', 'Diverifikasi'],
        [4, 'Hendrawan, S.Kom.', '199305142019031005', 'Pelatihan & Diklat', '(Kosong / Belum Ada)', 'Diklat Cyber Security BSSN', 'Sertifikat Pusdiklat MA No: STTPL-892/MA/2026', 'Admin Kepegawaian', '11 Okt 2026, 11:05 WIB', 'Diverifikasi'],
    ];

    const wsAudit = XLSX.utils.aoa_to_sheet(auditData);
    wsAudit['!cols'] = [
        {wch: 5}, {wch: 25}, {wch: 22}, {wch: 25}, {wch: 30}, {wch: 30}, {wch: 40}, {wch: 20}, {wch: 22}, {wch: 15}
    ];
    XLSX.utils.book_append_sheet(wb, wsAudit, 'Audit Trail');

    XLSX.writeFile(wb, `Audit_Trail_SIKEP_${today}.xlsx`);
    showAlert('Audit trail lengkap berhasil diekspor ke Excel.');
}

document.addEventListener('DOMContentLoaded', initCharts);
</script>
@endpush
