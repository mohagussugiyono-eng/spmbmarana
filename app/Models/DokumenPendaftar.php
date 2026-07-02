<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPendaftar extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'foto_kk',
        'foto_diri',
        'akta_lahir',
        'ijazah_skl',
        'kip_pkh',
        'status_kk',
        'status_foto_diri',
        'status_akta_lahir',
        'status_ijazah_skl',
        'status_kip_pkh',
        'catatan_verifikasi',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
