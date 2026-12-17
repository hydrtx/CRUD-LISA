<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatan = Jabatan::withCount('karyawan')->orderBy('nama')->get();
        return view('jabatan.index', compact('jabatan'));
    }

    public function create()
    {
        return view('jabatan.form', ['jabatan' => new Jabatan()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['tunjangan'] = $data['tunjangan'] ?? 0;

        Jabatan::create($data);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.form', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $data = $request->validate($this->rules());
        $data['tunjangan'] = $data['tunjangan'] ?? 0;

        $jabatan->update($data);
        return redirect()->route('jabatan.index')->with('success', 'Jabatan diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        if ($jabatan->karyawan()->exists()) {
            return back()->with('error', 'Jabatan masih digunakan oleh karyawan, tidak bisa dihapus.');
        }
        $jabatan->delete();
        return redirect()->route('jabatan.index')->with('success', 'Jabatan dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama'       => 'required|max:100',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan'  => 'nullable|numeric|min:0',
        ];
    }
}