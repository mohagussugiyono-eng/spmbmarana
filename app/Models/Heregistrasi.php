<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Heregistrasi extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'status_heregistrasi',
        'bukti_pembayaran',
        'catatan',
        'tanggal_heregistrasi',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
