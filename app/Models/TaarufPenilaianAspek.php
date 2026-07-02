<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufPenilaianAspek extends Model
{
    protected $fillable = [
        'hari',
        'kode',
        'nama_aspek',
        'tipe_penilaian',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
