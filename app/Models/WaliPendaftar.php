<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliPendaftar extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'nama_wali',
        'status_wali',
        'nomor_hp_wali',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
