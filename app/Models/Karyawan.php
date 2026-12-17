<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'email',
        'alamat', 'tanggal_masuk', 'status_kerja', 'departemen_id', 'jabatan_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);       // N:1
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);          // N:1
    }

    public function detail()
    {
        return $this->hasOne(DetailKaryawan::class);      // 1:1
    }

    public function sertifikasi()
    {
        return $this->belongsToMany(Sertifikasi::class, 'karyawan_sertifikasi')   // M:N
            ->withPivot('no_sertifikat', 'tanggal_terbit', 'tanggal_kadaluarsa')
            ->withTimestamps();
    }
}