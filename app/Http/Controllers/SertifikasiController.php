<?php

namespace App\Http\Controllers;

use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SertifikasiController extends Controller
{
    public function index()
    {
        $sertifikasi = Sertifikasi::withCount('karyawan')->orderBy('nama')->get();
        return view('sertifikasi.index', compact('sertifikasi'));
    }

    public function create()
    {
        return view('sertifikasi.form', ['sertifikasi' => new Sertifikasi()]);
    }

    public function store(Request $request)
    {
        Sertifikasi::create($request->validate($this->rules()));
        return redirect()->route('sertifikasi.index')->with('success', 'Sertifikasi ditambahkan.');
    }

    public function edit(Sertifikasi $sertifikasi)
    {
        return view('sertifikasi.form', compact('sertifikasi'));
    }

    public function update(Request $request, Sertifikasi $sertifikasi)
    {
        $sertifikasi->update($request->validate($this->rules($sertifikasi)));
        return redirect()->route('sertifikasi.index')->with('success', 'Sertifikasi diperbarui.');
    }

    public function destroy(Sertifikasi $sertifikasi)
    {
        $sertifikasi->delete();
        return redirect()->route('sertifikasi.index')->with('success', 'Sertifikasi dihapus.');
    }

    private function rules(?Sertifikasi $s = null): array
    {
        return [
            'kode'     => ['required', 'max:20', Rule::unique('sertifikasi', 'kode')->ignore($s?->id)],
            'nama'     => 'required|max:100',
            'penerbit' => 'required|max:100',
        ];
    }
}