<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    protected $table = 'sertifikasi';
    protected $fillable = ['kode', 'nama', 'penerbit'];

    public function karyawan()
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_sertifikasi')
            ->withPivot('no_sertifikat', 'tanggal_terbit', 'tanggal_kadaluarsa')
            ->withTimestamps();
    }
}