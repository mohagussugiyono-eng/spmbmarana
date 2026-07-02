<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendidikanAsal extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'asal_sekolah',
        'npsn_sekolah_asal',
        'tahun_lulus',
        'nomor_ijazah_skl',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
