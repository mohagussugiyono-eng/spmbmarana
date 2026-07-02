<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\PengumumanSetting;

class PengumumanPublikController extends Controller
{
    public function index()
    {
        $setting = PengumumanSetting::firstOrCreate(
            ['id' => 1],
            [
                'nama_penandatangan' => null,
                'is_published' => false,
            ]
        );

        $lakiLaki = collect();
        $perempuan = collect();

        if ($setting->is_published) {
            $lakiLaki = Pendaftar::with('nilaiSeleksi')
                ->where('jenis_kelamin', 'Laki-laki')
                ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus (Pembinaan)'])
                ->orderByRaw("FIELD(status_seleksi, 'Lulus', 'Tidak Lulus (Pembinaan)')")
                ->orderBy('nama_lengkap')
                ->get();

            $perempuan = Pendaftar::with('nilaiSeleksi')
                ->where('jenis_kelamin', 'Perempuan')
                ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus (Pembinaan)'])
                ->orderByRaw("FIELD(status_seleksi, 'Lulus', 'Tidak Lulus (Pembinaan)')")
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('public.pengumuman', compact(
            'setting',
            'lakiLaki',
            'perempuan'
        ));
    }
}
