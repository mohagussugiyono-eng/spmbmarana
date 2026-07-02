<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufKelompok extends Model
{
    protected $fillable = [
        'nama_kelompok',
        'jenis_kelamin',
        'urutan_kelompok',
    ];

    public function anggotas()
    {
        return $this->hasMany(TaarufKelompokAnggota::class);
    }

    public function ketua()
    {
        return $this->hasOne(TaarufKelompokAnggota::class)
            ->where('is_ketua', true);
    }
}
