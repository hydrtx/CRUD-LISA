@extends('layouts.app')
@section('title', $karyawan->exists ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('content')
<h4 class="mb-3">{{ $karyawan->exists ? 'Edit Karyawan' : 'Tambah Karyawan' }}</h4>

<form method="POST" action="{{ $karyawan->exists ? route('karyawan.update', $karyawan) : route('karyawan.store') }}">
    @csrf
    @if ($karyawan->exists) @method('PUT') @endif

    <div class="card p-4 mb-3">
        <h6 class="mb-3">Data kepegawaian</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">NIP</label>
                <input name="nip" value="{{ old('nip', $karyawan->nip) }}" class="form-control @error('nip') is-invalid @enderror">
                @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label">Nama lengkap</label>
                <input name="nama" value="{{ old('nama', $karyawan->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis kelamin</label>
                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="L" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal masuk</label>
                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_masuk') is-invalid @enderror">
                @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-select @error('departemen_id') is-invalid @enderror">
                    <option value="">-- pilih --</option>
                    @foreach ($departemen as $d)
                        <option value="{{ $d->id }}" @selected(old('departemen_id', $karyawan->departemen_id) == $d->id)>{{ $d->nama }}</option>
                    @endforeach
                </select>
                @error('departemen_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jabatan</label>
                <select name="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror">
                    <option value="">-- pilih --</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->id }}" @selected(old('jabatan_id', $karyawan->jabatan_id) == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('jabatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Status kerja</label>
                <select name="status_kerja" class="form-select">
                    @foreach (['Tetap', 'Kontrak', 'Harian'] as $s)
                        <option @selected(old('status_kerja', $karyawan->status_kerja) == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $karyawan->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $karyawan->alamat) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card p-4 mb-3">
        <h6 class="mb-3">Data pribadi & payroll (tabel <code>detail_karyawan</code>, relasi 1:1)</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">No. KTP (16 digit)</label>
                <input name="detail[no_ktp]" value="{{ old('detail.no_ktp', $karyawan->detail?->no_ktp) }}"
                       class="form-control @error('detail.no_ktp') is-invalid @enderror">
                @error('detail.no_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">NPWP</label>
                <input name="detail[npwp]" value="{{ old('detail.npwp', $karyawan->detail?->npwp) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">No. BPJS</label>
                <input name="detail[no_bpjs]" value="{{ old('detail.no_bpjs', $karyawan->detail?->no_bpjs) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama bank</label>
                <input name="detail[nama_bank]" value="{{ old('detail.nama_bank', $karyawan->detail?->nama_bank) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">No. rekening</label>
                <input name="detail[no_rekening]" value="{{ old('detail.no_rekening', $karyawan->detail?->no_rekening) }}" class="form-control">
            </div>
        </div>
    </div>

    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="{{ route('karyawan.index') }}" class="btn btn-light">Batal</a>
</form>
@endsection