<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class departemen extends Model
{
    protected $fillable = [
        'nama_departemen',
        'supervisor',
        'jumlah_staff',
    ];

    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }
}
