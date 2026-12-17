@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-4">Dashboard SDM</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Total karyawan</small>
        <h3 class="mb-0">{{ $totalKaryawan }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Departemen</small>
        <h3 class="mb-0">{{ $totalDepartemen }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Total beban gaji / bulan</small>
        <h5 class="mb-0">Rp {{ number_format($gaji->total ?? 0, 0, ',', '.') }}</h5></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Rata-rata gaji pokok</small>
        <h5 class="mb-0">Rp {{ number_format($gaji->rata ?? 0, 0, ',', '.') }}</h5>
        <small class="text-muted">Min {{ number_format($gaji->terendah ?? 0, 0, ',', '.') }} · Max {{ number_format($gaji->tertinggi ?? 0, 0, ',', '.') }}</small>
    </div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8"><div class="card p-3">
        <h6>Jumlah karyawan per departemen</h6>
        <canvas id="chartDept" height="120"></canvas></div></div>
    <div class="col-lg-4"><div class="card p-3">
        <h6>Komposisi status kerja</h6>
        <canvas id="chartStatus"></canvas></div></div>
</div>

<div class="card p-3">
    <h6><i class="bi bi-exclamation-triangle text-warning"></i> Sertifikat habis / akan habis (≤ 90 hari)</h6>
    <table class="table table-sm mb-0">
        <thead><tr><th>Karyawan</th><th>Sertifikasi</th><th>Kedaluwarsa</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($sertifikatHabis as $s)
            @php $tgl = \Illuminate\Support\Carbon::parse($s->tanggal_kadaluarsa); @endphp
            <tr>
                <td><a href="{{ route('karyawan.show', $s->id) }}">{{ $s->nama_karyawan }}</a></td>
                <td>{{ $s->nama_sertifikasi }}</td>
                <td>{{ $tgl->format('d M Y') }}</td>
                <td>
                    @if ($tgl->isPast()) <span class="badge bg-danger">Sudah habis</span>
                    @else <span class="badge bg-warning text-dark">{{ (int) now()->diffInDays($tgl) }} hari lagi</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Tidak ada sertifikat yang perlu diperpanjang.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartDept'), {
    type: 'bar',
    data: {
        labels: @json($perDepartemen->pluck('nama')),
        datasets: [{ label: 'Karyawan', data: @json($perDepartemen->pluck('karyawan_count')), backgroundColor: '#0b3d5c' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($perStatus->keys()),
        datasets: [{ data: @json($perStatus->values()), backgroundColor: ['#0b3d5c', '#1d9e75', '#ef9f27'] }]
    }
});
</script>
@endpush
