<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::withCount('karyawan')->orderBy('nama')->get();
        return view('departemen.index', compact('departemen'));
    }

    public function create()
    {
        return view('departemen.form', ['departemen' => new Departemen()]);
    }

    public function store(Request $request)
    {
        Departemen::create($request->validate($this->rules()));
        return redirect()->route('departemen.index')->with('success', 'Departemen ditambahkan.');
    }

    public function edit(Departemen $departemen)
    {
        return view('departemen.form', compact('departemen'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $departemen->update($request->validate($this->rules($departemen)));
        return redirect()->route('departemen.index')->with('success', 'Departemen diperbarui.');
    }

    public function destroy(Departemen $departemen)
    {
        if ($departemen->karyawan()->exists()) {
            return back()->with('error', 'Departemen masih memiliki karyawan, tidak bisa dihapus.');
        }
        $departemen->delete();
        return redirect()->route('departemen.index')->with('success', 'Departemen dihapus.');
    }

    private function rules(?Departemen $d = null): array
    {
        return [
            'kode'   => ['required', 'max:10', Rule::unique('departemen', 'kode')->ignore($d?->id)],
            'nama'   => 'required|max:100',
            'lokasi' => 'nullable|max:100',
        ];
    }
}
