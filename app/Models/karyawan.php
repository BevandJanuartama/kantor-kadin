<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class karyawan extends Model
{
    protected $fillable = [
        'nama_karyawan',
        'nip',
        'departemen_id',
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }
}
