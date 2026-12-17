<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalKaryawan   = Karyawan::count();
        $totalDepartemen = Departemen::count();

        $gaji = DB::table('karyawan')
            ->join('jabatan', 'jabatan.id', '=', 'karyawan.jabatan_id')
            ->selectRaw('SUM(jabatan.gaji_pokok + jabatan.tunjangan) AS total,
                         AVG(jabatan.gaji_pokok) AS rata,
                         MIN(jabatan.gaji_pokok) AS terendah,
                         MAX(jabatan.gaji_pokok) AS tertinggi')
            ->first();

        $perDepartemen = Departemen::withCount('karyawan')->orderBy('nama')->get();

        $perStatus = Karyawan::select('status_kerja', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('status_kerja')
            ->pluck('jumlah', 'status_kerja');

        $sertifikatHabis = DB::table('karyawan_sertifikasi')
            ->join('karyawan', 'karyawan.id', '=', 'karyawan_sertifikasi.karyawan_id')
            ->join('sertifikasi', 'sertifikasi.id', '=', 'karyawan_sertifikasi.sertifikasi_id')
            ->whereDate('karyawan_sertifikasi.tanggal_kadaluarsa', '<=', now()->addDays(90))
            ->orderBy('karyawan_sertifikasi.tanggal_kadaluarsa')
            ->select('karyawan.id', 'karyawan.nama AS nama_karyawan',
                     'sertifikasi.nama AS nama_sertifikasi',
                     'karyawan_sertifikasi.tanggal_kadaluarsa')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalKaryawan', 'totalDepartemen', 'gaji',
            'perDepartemen', 'perStatus', 'sertifikatHabis'
        ));
    }
}