@extends('layouts.app')

@section('content')
<!-- Memanggil Library Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .dashboard-card {
        border-radius: 10px;
        background: #fff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        padding: 1.25rem;
        height: 100%;
    }
    .chart-container {
        position: relative;
        height: 250px;
        width: 100%;
    }
    .card-title-chart {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #1e293b;
        margin-bottom: 15px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }
    .top-rank-badge {
        width: 35px; height: 35px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%; font-weight: bold; font-size: 1.1rem;
        flex-shrink: 0;
    }
</style>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-dark text-white border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 text-center">
                <h3 class="fw-bold mb-2">Portal Transparansi Goverment Montara</h3>
                <p class="mb-0 text-light">Statistik data sipil dan performa operasional pegawai secara real-time.</p>
            </div>
        </div>
    </div>
</div>

<!-- KARTU STATISTIK UTAMA -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-bottom border-4 border-primary h-100">
            <div class="card-body text-center py-4">
                <i class="fa-solid fa-id-card fa-3x text-primary mb-3"></i>
                <h3 class="fw-bold mb-0">{{ number_format($total_ktp) }}</h3>
                <p class="text-muted fw-semibold mb-0">Total KTP Diterbitkan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-bottom border-4 border-success h-100">
            <div class="card-body text-center py-4">
                <i class="fa-solid fa-file-lines fa-3x text-success mb-3"></i>
                <h3 class="fw-bold mb-0">{{ number_format($total_kk) }}</h3>
                <p class="text-muted fw-semibold mb-0">Kartu Keluarga (KK)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-bottom border-4 border-warning h-100">
            <div class="card-body text-center py-4">
                <i class="fa-solid fa-ring fa-3x text-warning mb-3"></i>
                <h3 class="fw-bold mb-0">{{ number_format($total_nikah) }}</h3>
                <p class="text-muted fw-semibold mb-0">Akta Nikah Terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-bottom border-4 border-danger h-100">
            <div class="card-body text-center py-4">
                <i class="fa-solid fa-user-tie fa-3x text-danger mb-3"></i>
                <h3 class="fw-bold mb-0">{{ number_format($total_pegawai) }}</h3>
                <p class="text-muted fw-semibold mb-0">Pegawai Aktif</p>
            </div>
        </div>
    </div>
</div>

<!-- KLASEMEN TOP PEGAWAI (DIBAGI 2 KOLOM SEJAJAR) -->
<div class="row mb-4 g-4">
    <!-- Top 3 Berdasarkan Jam Duty -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-award text-warning me-2"></i>Top 3 Pegawai (Jam Duty)</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    @forelse($top_3_pegawai as $index => $pegawai)
                        <div class="d-flex align-items-center p-3 border rounded bg-light">
                            <div class="top-rank-badge me-3 text-white 
                                @if($index == 0) bg-warning 
                                @elseif($index == 1) bg-secondary 
                                @else bg-danger @endif">
                                #{{ $index + 1 }}
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $pegawai->nama_petugas }}</h6>
                                <span class="text-success fw-bold">{{ number_format($pegawai->total_jam, 2) }} Jam Layanan</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">Belum ada data absensi pegawai aktif.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Top 3 Berdasarkan Layanan KTP -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-id-card text-primary me-2"></i>Top 3 Staff (Layanan KTP)</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    @forelse($top_3_ktp as $index => $staff)
                        <div class="d-flex align-items-center p-3 border rounded bg-light">
                            <div class="top-rank-badge me-3 text-white 
                                @if($index == 0) bg-warning 
                                @elseif($index == 1) bg-secondary 
                                @else bg-danger @endif">
                                #{{ $index + 1 }}
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $staff->penanggung_jawab }}</h6>
                                <span class="text-primary fw-bold">{{ number_format($staff->total_ktp) }} Data KTP Diterbitkan</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">Belum ada data layanan KTP.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK CHART.JS -->
<div class="row g-3 mb-4">
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="card-title-chart">DUTY HARIAN MINGGU INI (Absensi)</div>
            <div class="chart-container">
                <canvas id="chartDuty"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="card-title-chart">PENANGANAN LAYANAN MINGGU INI</div>
            <div class="chart-container">
                <canvas id="chartLayanan"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-5">
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="card-title-chart">TREN KINERJA: LAYANAN VS ABSENSI</div>
            <div class="chart-container">
                <canvas id="chartTrend"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="card-title-chart">TOP 7 AKTIVITAS PEGAWAI (Jam Kerja)</div>
            <div class="chart-container">
                <canvas id="chartTopPegawai"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    Chart.defaults.font.family = "'Segoe UI', sans-serif";
    Chart.defaults.color = '#64748b';
    Chart.defaults.scale.grid.color = '#f1f5f9';

    const labelsHari = {!! json_encode($label_hari) !!};
    const dataDuty = {!! json_encode($data_absensi_harian) !!};
    const dataLayanan = {!! json_encode($data_layanan_harian) !!};
    const labelsPegawai = {!! json_encode($label_pegawai) !!};
    const dataJamPegawai = {!! json_encode($data_jam_pegawai) !!};

    // Chart 1: Sesi Duty
    new Chart(document.getElementById('chartDuty'), {
        type: 'bar',
        data: {
            labels: labelsHari,
            datasets: [{
                label: 'Jumlah Absensi',
                data: dataDuty,
                backgroundColor: '#3b82f6',
                borderRadius: 4,
                barThickness: 30
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart 2: Layanan Ditangani
    new Chart(document.getElementById('chartLayanan'), {
        type: 'bar',
        data: {
            labels: labelsHari,
            datasets: [{
                label: 'Layanan Ditangani',
                data: dataLayanan,
                backgroundColor: '#f59e0b',
                borderRadius: 4,
                barThickness: 30
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart 3: Tren Multi-Dataset
    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: labelsHari,
            datasets: [
                {
                    label: 'Total Layanan Masuk',
                    data: dataLayanan,
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981'
                },
                {
                    label: 'Total Absensi Pegawai',
                    data: dataDuty,
                    borderColor: '#ef4444',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#ef4444'
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Chart 4: Top 7 Jam Kerja Pegawai
    new Chart(document.getElementById('chartTopPegawai'), {
        type: 'bar',
        data: {
            labels: labelsPegawai.length > 0 ? labelsPegawai : ['Belum ada data'],
            datasets: [{
                label: 'Total Jam Kerja',
                data: dataJamPegawai.length > 0 ? dataJamPegawai : [0],
                backgroundColor: '#8b5cf6',
                borderRadius: 4,
                barThickness: 30
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endsection