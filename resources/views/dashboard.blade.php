@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard SDM</h4>
        <p class="text-muted mb-0" style="font-size:0.9rem;">Ringkasan tenaga kerja, struktur gaji, dan masa berlaku sertifikasi galangan.</p>
    </div>
    <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm fw-medium">
        <i class="bi bi-calendar3 text-primary me-1"></i> {{ now()->translatedFormat('d F Y') }}
    </span>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted fw-semibold" style="font-size:0.82rem;">Total Karyawan</span>
                <span class="stat-icon" style="background:#e0f2fe;color:#0284c7;">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalKaryawan }}</h3>
            <small class="text-muted">Tenaga kerja aktif terdaftar</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted fw-semibold" style="font-size:0.82rem;">Unit Departemen</span>
                <span class="stat-icon" style="background:#f3e8ff;color:#7e22ce;">
                    <i class="bi bi-diagram-3-fill"></i>
                </span>
            </div>
            <h3 class="fw-bold mb-1">{{ $totalDepartemen }}</h3>
            <small class="text-muted">Divisi produksi & operasional</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted fw-semibold" style="font-size:0.82rem;">Beban Gaji / Bulan</span>
                <span class="stat-icon" style="background:#dcfce7;color:#15803d;">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>
            <h4 class="fw-bold mb-1">Rp {{ number_format($gaji->total ?? 0, 0, ',', '.') }}</h4>
            <small class="text-muted">Gaji pokok + tunjangan</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted fw-semibold" style="font-size:0.82rem;">Rata-rata Gaji Pokok</span>
                <span class="stat-icon" style="background:#fef3c7;color:#b45309;">
                    <i class="bi bi-graph-up-arrow"></i>
                </span>
            </div>
            <h4 class="fw-bold mb-1">Rp {{ number_format($gaji->rata ?? 0, 0, ',', '.') }}</h4>
            <small class="text-muted">
                Min {{ number_format(($gaji->terendah ?? 0)/1000000, 1) }} jt · Max {{ number_format(($gaji->tertinggi ?? 0)/1000000, 1) }} jt
            </small>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Distribusi Karyawan per Departemen</h6>
                    <small class="text-muted">Jumlah personel pada setiap unit kerja</small>
                </div>
            </div>
            <div style="position:relative; height:250px;">
                <canvas id="chartDept"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold mb-0">Komposisi Status Kerja</h6>
                <small class="text-muted">Perbandingan Tetap, Kontrak & Harian</small>
            </div>
            <div style="position:relative; height:250px;">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="p-3 px-4 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="stat-icon" style="width:36px;height:36px;background:#fef3c7;color:#d97706;font-size:1rem;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold mb-0">Peringatan Sertifikat Kedaluwarsa (≤ 90 Hari)</h6>
                <small class="text-muted">Segera jadwalkan perpanjangan untuk kepatuhan audit K3 & BKI</small>
            </div>
        </div>
        <span class="badge badge-soft-warning px-3 py-2 rounded-pill">{{ $sertifikatHabis->count() }} Sertifikat</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>Sertifikasi Kompetensi</th>
                    <th>Tanggal Kedaluwarsa</th>
                    <th>Status Masa Berlaku</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($sertifikatHabis as $s)
                @php
                    $tgl = \Illuminate\Support\Carbon::parse($s->tanggal_kadaluarsa);
                    $inisial = collect(explode(' ', $s->nama_karyawan))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-initials">{{ $inisial }}</span>
                            <a href="{{ route('karyawan.show', $s->id) }}" class="fw-semibold text-decoration-none text-dark">
                                {{ $s->nama_karyawan }}
                            </a>
                        </div>
                    </td>
                    <td><span class="fw-medium">{{ $s->nama_sertifikasi }}</span></td>
                    <td class="mono text-muted">{{ $tgl->format('d M Y') }}</td>
                    <td>
                        @if ($tgl->isPast())
                            <span class="badge badge-soft-danger px-2 py-1 rounded-pill">
                                <i class="bi bi-x-circle me-1"></i> Sudah habis
                            </span>
                        @else
                            <span class="badge badge-soft-warning px-2 py-1 rounded-pill">
                                <i class="bi bi-clock me-1"></i> {{ (int) now()->diffInDays($tgl) }} hari lagi
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="bi bi-check-circle text-success me-1"></i> Semua sertifikat masih berlaku aman.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.color = '#64748b';

new Chart(document.getElementById('chartDept'), {
    type: 'bar',
    data: {
        labels: @json($perDepartemen->pluck('nama')),
        datasets: [{
            label: 'Jumlah Karyawan',
            data: @json($perDepartemen->pluck('karyawan_count')),
            backgroundColor: '#0b3d5c',
            hoverBackgroundColor: '#0284c7',
            borderRadius: 8,
            maxBarThickness: 38
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                border: { display: false },
                grid: { color: '#f1f5f9' },
                ticks: { precision: 0 }
            }
        }
    }
});

new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($perStatus->keys()),
        datasets: [{
            data: @json($perStatus->values()),
            backgroundColor: ['#0b3d5c', '#0284c7', '#f59e0b'],
            borderWidth: 3,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, padding: 18 }
            }
        }
    }
});
</script>
@endpush