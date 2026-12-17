<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKaryawan extends Model
{
    protected $table = 'detail_karyawan';
    protected $fillable = ['karyawan_id', 'no_ktp', 'npwp', 'no_bpjs', 'nama_bank', 'no_rekening'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}