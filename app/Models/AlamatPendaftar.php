<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlamatPendaftar extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'alamat_lengkap',
        'desa_kelurahan',
        'kecamatan',
        'kabupaten_kota',
        'provinsi',
        'kode_pos',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
