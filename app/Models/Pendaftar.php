<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $fillable = [
        'nomor_pendaftaran',
        'nisn',
        'nik',
        'nomor_kk',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'anak_ke',
        'jumlah_saudara',
        'kewarganegaraan',
        'nomor_hp',
        'status_zonasi',
        'status_verifikasi',
        'status_seleksi',
        'persetujuan',
    ];

    public function alamat()
    {
        return $this->hasOne(AlamatPendaftar::class);
    }

    public function pendidikanAsal()
    {
        return $this->hasOne(PendidikanAsal::class);
    }

    public function wali()
    {
        return $this->hasOne(WaliPendaftar::class);
    }

    public function dokumen()
    {
        return $this->hasOne(DokumenPendaftar::class);
    }

    public function nilaiSeleksi()
    {
        return $this->hasOne(NilaiSeleksi::class);
    }
    public function heregistrasi()
    {
        return $this->hasOne(Heregistrasi::class);
    }
    public function taarufAnggota()
    {
        return $this->hasOne(TaarufKelompokAnggota::class);
    }
}
