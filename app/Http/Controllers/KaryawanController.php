<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $karyawan = Karyawan::with(['departemen', 'jabatan'])
            ->when($request->cari, fn ($q, $cari) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('nip', 'like', "%{$cari}%")))
            ->when($request->departemen_id, fn ($q, $id) => $q->where('departemen_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status_kerja', $s))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $departemen = Departemen::orderBy('nama')->get();

        return view('karyawan.index', compact('karyawan', 'departemen'));
    }

    public function create()
    {
        return view('karyawan.form', $this->formData(new Karyawan()));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $karyawan = Karyawan::create(Arr::except($data, 'detail'));
            $karyawan->detail()->create($data['detail']);
        });

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load(['departemen', 'jabatan', 'detail', 'sertifikasi']);
        $semuaSertifikasi = Sertifikasi::orderBy('nama')->get();

        return view('karyawan.show', compact('karyawan', 'semuaSertifikasi'));
    }

    public function edit(Karyawan $karyawan)
    {
        $karyawan->load('detail');
        return view('karyawan.form', $this->formData($karyawan));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate($this->rules($karyawan));

        DB::transaction(function () use ($data, $karyawan) {
            $karyawan->update(Arr::except($data, 'detail'));
            $karyawan->detail()->updateOrCreate([], $data['detail']);
        });

        return redirect()->route('karyawan.show', $karyawan)->with('success', 'Data karyawan diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete(); // detail & sertifikasinya ikut terhapus (ON DELETE CASCADE)
        return redirect()->route('karyawan.index')->with('success', 'Karyawan dihapus.');
    }

    // ---- Many-to-Many: kelola sertifikasi karyawan ----
    public function tambahSertifikasi(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'sertifikasi_id'     => ['required', 'exists:sertifikasi,id',
                Rule::unique('karyawan_sertifikasi')->where('karyawan_id', $karyawan->id)],
            'no_sertifikat'      => 'required|max:50',
            'tanggal_terbit'     => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after:tanggal_terbit',
        ], ['sertifikasi_id.unique' => 'Karyawan sudah memiliki sertifikasi ini.']);

        $karyawan->sertifikasi()->attach($data['sertifikasi_id'], Arr::except($data, 'sertifikasi_id'));

        return back()->with('success', 'Sertifikasi ditambahkan.');
    }

    public function hapusSertifikasi(Karyawan $karyawan, Sertifikasi $sertifikasi)
    {
        $karyawan->sertifikasi()->detach($sertifikasi->id);
        return back()->with('success', 'Sertifikasi dilepas dari karyawan.');
    }

    // ---- helper ----
    private function formData(Karyawan $karyawan): array
    {
        return [
            'karyawan'   => $karyawan,
            'departemen' => Departemen::orderBy('nama')->get(),
            'jabatan'    => Jabatan::orderBy('nama')->get(),
        ];
    }

    private function rules(?Karyawan $karyawan = null): array
    {
        $id       = $karyawan?->id;
        $detailId = $karyawan?->detail?->id;

        return [
            'nip'                => ['required', 'max:20', Rule::unique('karyawan', 'nip')->ignore($id)],
            'nama'               => 'required|max:100',
            'jenis_kelamin'      => 'required|in:L,P',
            'tanggal_lahir'      => 'required|date|before:today',
            'no_hp'              => 'nullable|max:20',
            'email'              => ['required', 'email', 'max:100', Rule::unique('karyawan', 'email')->ignore($id)],
            'alamat'             => 'nullable',
            'tanggal_masuk'      => 'required|date',
            'status_kerja'       => 'required|in:Tetap,Kontrak,Harian',
            'departemen_id'      => 'required|exists:departemen,id',
            'jabatan_id'         => 'required|exists:jabatan,id',
            'detail.no_ktp'      => ['required', 'digits:16', Rule::unique('detail_karyawan', 'no_ktp')->ignore($detailId)],
            'detail.npwp'        => 'nullable|max:20',
            'detail.no_bpjs'     => 'nullable|max:20',
            'detail.nama_bank'   => 'nullable|max:50',
            'detail.no_rekening' => 'nullable|max:30',
        ];
    }
}
