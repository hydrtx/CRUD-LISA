@extends('layouts.app')
@section('title', 'Data Karyawan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Karyawan</h4>
        <p class="text-muted mb-0" style="font-size:0.9rem;">Daftar seluruh pekerja galangan beserta unit departemen dan jabatan.</p>
    </div>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Karyawan
        </a>
    @endif
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                <input name="cari" value="{{ request('cari') }}" class="form-control border-start-0" placeholder="Cari nama atau NIP...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="departemen_id" class="form-select">
                <option value="">Semua departemen</option>
                @foreach ($departemen as $d)
                    <option value="{{ $d->id }}" @selected(request('departemen_id') == $d->id)>{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['Tetap', 'Kontrak', 'Harian'] as $s)
                    <option @selected(request('status') == $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-primary w-100">Filter</button>
            @if (request()->hasAny(['cari', 'departemen_id', 'status']) && (request('cari') || request('departemen_id') || request('status')))
                <a href="{{ route('karyawan.index') }}" class="btn btn-light border" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </div>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($karyawan as $k)
                @php
                    $inisial = collect(explode(' ', $k->nama))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    $badgeClass = ['Tetap' => 'badge-soft-success', 'Kontrak' => 'badge-soft-primary', 'Harian' => 'badge-soft-secondary'][$k->status_kerja];
                @endphp
                <tr>
                    <td><span class="badge bg-light text-dark border mono">{{ $k->nip }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-initials">{{ $inisial }}</span>
                            <div>
                                <div class="fw-semibold text-dark">{{ $k->nama }}</div>
                                <small class="text-muted">{{ $k->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $k->departemen->nama }}</td>
                    <td class="text-muted fw-medium">{{ $k->jabatan->nama }}</td>
                    <td><span class="badge {{ $badgeClass }} px-2 py-1 rounded-pill">{{ $k->status_kerja }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('karyawan.show', $k) }}" class="btn btn-sm btn-light border" title="Detail & Sertifikasi">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('karyawan.edit', $k) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus {{ $k->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Data karyawan tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $karyawan->links() }}</div>
@endsection