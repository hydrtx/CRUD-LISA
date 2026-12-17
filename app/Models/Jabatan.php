<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $fillable = ['nama', 'gaji_pokok', 'tunjangan'];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class);          // 1:N
    }
}