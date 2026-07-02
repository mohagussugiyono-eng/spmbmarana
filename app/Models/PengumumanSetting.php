<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanSetting extends Model
{
    protected $fillable = [
        'nama_penandatangan',
        'is_published',
    ];
}
