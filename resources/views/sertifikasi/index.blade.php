@extends('layouts.app')
@section('title', 'Departemen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Departemen</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('departemen.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    @endif
</div>
<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Lokasi</th><th>Jumlah karyawan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @foreach ($sertifikasi as $d)
            <tr>
                <td>{{ $d->kode }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->lokasi ?? '-' }}</td>
                <td>{{ $d->karyawan_count }}</td>
                <td class="text-end text-nowrap">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('departemen.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('departemen.destroy', $d) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus departemen {{ $d->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
