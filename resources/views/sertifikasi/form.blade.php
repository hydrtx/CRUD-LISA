@extends('layouts.app')
@section('title', $sertifikasi->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')

@section('content')
<h4 class="mb-3">{{ $sertifikasi->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi' }}</h4>
<form method="POST" class="card p-4" style="max-width:600px"
      action="{{ $sertifikasi->exists ? route('sertifikasi.update', $sertifikasi) : route('sertifikasi.store') }}">
    @csrf
    @if ($sertifikasi->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Kode</label>
        <input name="kode" value="{{ old('kode', $sertifikasi->kode) }}" class="form-control @error('kode') is-invalid @enderror">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Nama Sertifikasi</label>
        <input name="nama" value="{{ old('nama', $sertifikasi->nama) }}" class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Penerbit</label>
        <input name="penerbit" value="{{ old('penerbit', $sertifikasi->penerbit) }}" class="form-control @error('penerbit') is-invalid @enderror">
        @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('sertifikasi.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
@endsection