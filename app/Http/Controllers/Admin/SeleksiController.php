<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\NilaiSeleksi;
use Illuminate\Http\Request;

class SeleksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftar::with(['nilaiSeleksi'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status_seleksi')) {
            $query->where('status_seleksi', $request->status_seleksi);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $pendaftars = $query->paginate(10)->withQueryString();

        return view('admin.seleksi.index', compact('pendaftars'));
    }

    public function edit(Pendaftar $pendaftar)
    {
        $pendaftar->load(['nilaiSeleksi']);
        return view('admin.seleksi.edit', compact('pendaftar'));
    }

    public function update(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            // Pilihan ganda: hanya isi jawaban benar, total soal PATEN 60
            'pg_umum_benar'       => ['required', 'integer', 'min:0', 'max:60'],
            'pg_agama_benar'      => ['required', 'integer', 'min:0', 'max:60'],
            'pg_bahasa_benar'     => ['required', 'integer', 'min:0', 'max:60'],
            // Baca Tulis Al-Quran
            'nilai_tulis_alquran' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_baca_alquran'  => ['required', 'numeric', 'min:0', 'max:100'],
            // Psikotes
            'nilai_psikotes'      => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan'             => ['nullable', 'string'],
        ], [
            'pg_umum_benar.required'       => 'Jumlah benar Pengetahuan Umum wajib diisi.',
            'pg_umum_benar.max'            => 'Jawaban benar maksimal 60 soal.',
            'pg_agama_benar.required'      => 'Jumlah benar Pengetahuan Agama wajib diisi.',
            'pg_agama_benar.max'           => 'Jawaban benar maksimal 60 soal.',
            'pg_bahasa_benar.required'     => 'Jumlah benar Pengetahuan Bahasa wajib diisi.',
            'pg_bahasa_benar.max'          => 'Jawaban benar maksimal 60 soal.',
            'nilai_tulis_alquran.required' => 'Nilai Tulis Al-Quran wajib diisi.',
            'nilai_baca_alquran.required'  => 'Nilai Baca Al-Quran wajib diisi.',
            'nilai_psikotes.required'      => 'Nilai Psikotes wajib diisi.',
        ]);

        // Total soal PATEN 60
        $totalSoalPG = 60;

        // Hitung nilai PG → skala 0–100
        $nilaiUmum   = ($validated['pg_umum_benar']   / $totalSoalPG) * 100;
        $nilaiAgama  = ($validated['pg_agama_benar']  / $totalSoalPG) * 100;
        $nilaiBahasa = ($validated['pg_bahasa_benar'] / $totalSoalPG) * 100;

        // Baca Tulis = rata-rata Tulis + Baca Al-Quran
        $nilaiTulisAlquran = (float) $validated['nilai_tulis_alquran'];
        $nilaiBacaAlquran  = (float) $validated['nilai_baca_alquran'];
        $nilaiBacaTulis    = ($nilaiTulisAlquran + $nilaiBacaAlquran) / 2;

        $nilaiPsikotes = (float) $validated['nilai_psikotes'];

        // Total keseluruhan (jumlah 5 komponen)
        $totalNilai = $nilaiUmum + $nilaiAgama + $nilaiBahasa + $nilaiBacaTulis + $nilaiPsikotes;

        // Nilai Akhir = rata-rata 5 komponen
        $nilaiAkhir = $totalNilai / 5;

        // Lulus jika nilai akhir >= 60
        $statusSeleksi = $nilaiAkhir >= 60 ? 'Lulus' : 'Tidak Lulus (Pembinaan)';

        NilaiSeleksi::updateOrCreate(
            ['pendaftar_id' => $pendaftar->id],
            [
                'nilai_pengetahuan_umum'  => round($nilaiUmum, 2),
                'nilai_pengetahuan_agama' => round($nilaiAgama, 2),
                'nilai_bahasa'            => round($nilaiBahasa, 2),
                'nilai_tulis_alquran'     => $nilaiTulisAlquran,
                'nilai_baca_alquran'      => $nilaiBacaAlquran,
                'nilai_baca_tulis'        => round($nilaiBacaTulis, 2),
                'nilai_psikotes'          => $nilaiPsikotes,
                'total_nilai_keseluruhan' => round($totalNilai, 2),
                'nilai_akhir'             => round($nilaiAkhir, 2),
                'catatan'                 => $validated['catatan'] ?? null,
            ]
        );

        $pendaftar->update(['status_seleksi' => $statusSeleksi]);

        return redirect()
            ->route('admin.seleksi.edit', $pendaftar)
            ->with('success', 'Nilai seleksi berhasil disimpan.');
    }
}
