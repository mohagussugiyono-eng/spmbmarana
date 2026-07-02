<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\PengumumanSetting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PengumumanController extends Controller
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

        $lakiLakiCount = Pendaftar::where('jenis_kelamin', 'Laki-laki')
            ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus (Pembinaan)'])
            ->count();

        $perempuanCount = Pendaftar::where('jenis_kelamin', 'Perempuan')
            ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus (Pembinaan)'])
            ->count();

        $totalLulus = Pendaftar::where('status_seleksi', 'Lulus')->count();

        $totalPembinaan = Pendaftar::where('status_seleksi', 'Tidak Lulus (Pembinaan)')->count();

        return view('admin.pengumuman.index', compact(
            'setting',
            'lakiLakiCount',
            'perempuanCount',
            'totalLulus',
            'totalPembinaan'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_penandatangan' => ['required', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'nama_penandatangan.required' => 'Nama panitia penandatangan wajib diisi.',
        ]);

        PengumumanSetting::updateOrCreate(
            ['id' => 1],
            [
                'nama_penandatangan' => $validated['nama_penandatangan'],
                'is_published' => $request->boolean('is_published'),
            ]
        );

        return back()->with('success', 'Pengaturan pengumuman berhasil disimpan.');
    }

    public function cetakPdf(string $gender)
    {
        if (!in_array($gender, ['laki-laki', 'perempuan'])) {
            abort(404);
        }

        $jenisKelamin = $gender === 'laki-laki' ? 'Laki-laki' : 'Perempuan';

        $setting = PengumumanSetting::firstOrCreate(
            ['id' => 1],
            [
                'nama_penandatangan' => null,
                'is_published' => false,
            ]
        );

        $pendaftars = Pendaftar::with('nilaiSeleksi')
            ->where('jenis_kelamin', $jenisKelamin)
            ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus (Pembinaan)'])
            ->orderByRaw("FIELD(status_seleksi, 'Lulus', 'Tidak Lulus (Pembinaan)')")
            ->orderByRaw("CAST(SUBSTRING_INDEX(nomor_pendaftaran, '-', -1) AS UNSIGNED) ASC")
            ->get();

        $pdf = Pdf::loadView('admin.pengumuman.pdf', compact(
            'pendaftars',
            'jenisKelamin',
            'setting'
        ))->setPaper('a4', 'landscape');

        $namaFile = 'pengumuman-spmb-' . $gender . '.pdf';

        return $pdf->stream($namaFile);
    }
}
