@extends('layouts.app')
@section('title', $karyawan->nama)

@section('content')
@php
    $inisial = collect(explode(' ', $karyawan->nama))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
    $badgeClass = ['Tetap' => 'badge-soft-success', 'Kontrak' => 'badge-soft-primary', 'Harian' => 'badge-soft-secondary'][$karyawan->status_kerja];
@endphp

<div class="card p-4 mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-initials" style="width:56px;height:56px;font-size:1.25rem;border-radius:14px;">
                {{ $inisial }}
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h4 class="fw-bold mb-0">{{ $karyawan->nama }}</h4>
                    <span class="badge {{ $badgeClass }} px-2 py-1 rounded-pill">{{ $karyawan->status_kerja }}</span>
                </div>
                <div class="text-muted" style="font-size:0.9rem;">
                    <span class="mono fw-semibold text-dark">{{ $karyawan->nip }}</span> · {{ $karyawan->jabatan->nama }} — {{ $karyawan->departemen->nama }}
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('karyawan.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('karyawan.edit', $karyawan) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit Profil</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3 text-uppercase text-muted" style="font-size:0.78rem;letter-spacing:0.05em;">
                <i class="bi bi-briefcase me-1 text-primary"></i> Informasi Kepegawaian
            </h6>
            <dl class="row mb-0 gy-2">
                <dt class="col-5 text-muted fw-medium">Departemen</dt><dd class="col-7 fw-semibold">{{ $karyawan->departemen->nama }}</dd>
                <dt class="col-5 text-muted fw-medium">Jabatan</dt><dd class="col-7 fw-semibold">{{ $karyawan->jabatan->nama }}</dd>
                <dt class="col-5 text-muted fw-medium">Tanggal Masuk</dt><dd class="col-7">{{ $karyawan->tanggal_masuk->format('d M Y') }}</dd>
                <dt class="col-5 text-muted fw-medium">Gaji Pokok</dt><dd class="col-7 fw-bold text-success">Rp {{ number_format($karyawan->jabatan->gaji_pokok, 0, ',', '.') }}</dd>
                <dt class="col-5 text-muted fw-medium">Email</dt><dd class="col-7">{{ $karyawan->email }}</dd>
                <dt class="col-5 text-muted fw-medium">No. HP</dt><dd class="col-7 mono">{{ $karyawan->no_hp ?? '-' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3 text-uppercase text-muted" style="font-size:0.78rem;letter-spacing:0.05em;">
                <i class="bi bi-person-vcard me-1 text-primary"></i> Data Pribadi & Payroll (1:1)
            </h6>
            @if ($karyawan->detail)
                <dl class="row mb-0 gy-2">
                    <dt class="col-5 text-muted fw-medium">No. KTP</dt><dd class="col-7 mono fw-semibold">{{ $karyawan->detail->no_ktp }}</dd>
                    <dt class="col-5 text-muted fw-medium">NPWP</dt><dd class="col-7 mono">{{ $karyawan->detail->npwp ?? '-' }}</dd>
                    <dt class="col-5 text-muted fw-medium">No. BPJS</dt><dd class="col-7 mono">{{ $karyawan->detail->no_bpjs ?? '-' }}</dd>
                    <dt class="col-5 text-muted fw-medium">Rekening Bank</dt><dd class="col-7 fw-semibold">{{ $karyawan->detail->nama_bank }} <span class="mono fw-normal">{{ $karyawan->detail->no_rekening }}</span></dd>
                </dl>
            @else
                <div class="text-center text-muted py-4 bg-light rounded-3">
                    <i class="bi bi-info-circle d-block fs-4 mb-1"></i>
                    Data pribadi belum dilengkapi.
                </div>
            @endif
        </div>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0">Sertifikasi Kompetensi (M:N)</h6>
            <small class="text-muted">Lisensi keahlian teknis & keselamatan kerja yang dimiliki</small>
        </div>
        <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $karyawan->sertifikasi->count() }} Sertifikat</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Sertifikasi</th>
                    <th>No. Sertifikat</th>
                    <th>Terbit</th>
                    <th>Kedaluwarsa</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($karyawan->sertifikasi as $s)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $s->nama }}</div>
                        <small class="text-muted">Penerbit: {{ $s->penerbit }}</small>
                    </td>
                    <td><span class="badge bg-light text-dark border mono">{{ $s->pivot->no_sertifikat }}</span></td>
                    <td class="mono text-muted">{{ $s->pivot->tanggal_terbit }}</td>
                    <td class="mono">{{ $s->pivot->tanggal_kadaluarsa ?? '-' }}</td>
                    <td class="text-end">
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('karyawan.sertifikasi.destroy', [$karyawan, $s]) }}"
                                  onsubmit="return confirm('Lepas sertifikasi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Lepas Sertifikasi"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada sertifikasi terdaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="p-3 px-4 bg-light border-top">
            <form method="POST" action="{{ route('karyawan.sertifikasi.store', $karyawan) }}" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-4">
                    <select name="sertifikasi_id" class="form-select @error('sertifikasi_id') is-invalid @enderror">
                        @foreach ($semuaSertifikasi as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kode }})</option>
                        @endforeach
                    </select>
                    @error('sertifikasi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3"><input name="no_sertifikat" class="form-control" placeholder="No. sertifikat" required></div>
                <div class="col-md-2"><input type="date" name="tanggal_terbit" class="form-control" required title="Tanggal terbit"></div>
                <div class="col-md-2"><input type="date" name="tanggal_kadaluarsa" class="form-control" title="Tanggal kedaluwarsa"></div>
                <div class="col-md-1 d-grid"><button class="btn btn-primary" title="Tambah Sertifikasi"><i class="bi bi-plus-lg"></i></button></div>
            </form>
        </div>
    @endif
</div>
@endsection