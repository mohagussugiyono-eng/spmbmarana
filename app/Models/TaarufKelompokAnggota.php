<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufKelompokAnggota extends Model
{
    protected $fillable = [
        'taaruf_kelompok_id',
        'pendaftar_id',
        'nomor_urut',
        'is_ketua',
    ];

    protected $casts = [
        'is_ketua' => 'boolean',
    ];

    public function kelompok()
    {
        return $this->belongsTo(TaarufKelompok::class, 'taaruf_kelompok_id');
    }

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
