@extends('layouts.app')
@section('title', $departemen->exists ? 'Edit Departemen' : 'Tambah Departemen')

@section('content')
<h4 class="mb-3">{{ $departemen->exists ? 'Edit Departemen' : 'Tambah Departemen' }}</h4>
<form method="POST" class="card p-4" style="max-width:600px"
      action="{{ $departemen->exists ? route('departemen.update', $departemen) : route('departemen.store') }}">
    @csrf
    @if ($departemen->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Kode</label>
        <input name="kode" value="{{ old('kode', $departemen->kode) }}" class="form-control @error('kode') is-invalid @enderror">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="nama" value="{{ old('nama', $departemen->nama) }}" class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input name="lokasi" value="{{ old('lokasi', $departemen->lokasi) }}" class="form-control">
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('departemen.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
@endsection