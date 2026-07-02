<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufBerkas extends Model
{
    protected $table = 'taaruf_berkas';

    protected $fillable = [
        'user_id',
        'judul',
        'keterangan',
        'nama_file_asli',
        'path_file',
        'ekstensi',
        'ukuran_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
