<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSeleksi extends Model
{
    protected $fillable = [
        'pendaftar_id',
        // Pilihan ganda
        'nilai_pengetahuan_umum',
        'nilai_pengetahuan_agama',
        'nilai_bahasa',
        // Baca Tulis Al-Quran
        'nilai_tulis_alquran',
        'nilai_baca_alquran',
        'nilai_baca_tulis',
        // Psikotes
        'nilai_psikotes',
        // Hasil
        'total_nilai_keseluruhan',
        'nilai_akhir',
        'status_seleksi',
        'catatan',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
