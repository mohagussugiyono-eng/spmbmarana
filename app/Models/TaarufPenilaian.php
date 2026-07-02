<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufPenilaian extends Model
{
    protected $fillable = [
        'taaruf_kelompok_id',
        'pendaftar_id',
        'taaruf_penilaian_aspek_id',
        'user_id',
        'nilai',
        'catatan',
    ];

    public function kelompok()
    {
        return $this->belongsTo(TaarufKelompok::class, 'taaruf_kelompok_id');
    }

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function aspek()
    {
        return $this->belongsTo(TaarufPenilaianAspek::class, 'taaruf_penilaian_aspek_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
