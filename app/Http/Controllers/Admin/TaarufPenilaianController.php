<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufKelompok;
use App\Models\TaarufPenilaian;
use App\Models\TaarufPenilaianAspek;
use App\Models\TaarufPenilaianKelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaarufPenilaianController extends Controller
{
    public function index()
    {
        $aspeks = TaarufPenilaianAspek::where('is_active', true)
            ->orderBy('hari')
            ->orderBy('urutan')
            ->get()
            ->groupBy('hari');

        return view('admin.taaruf.penilaian.index', compact('aspeks'));
    }

    public function pilihKelompok(TaarufPenilaianAspek $aspek)
    {
        $kelompoks = TaarufKelompok::withCount('anggotas')
            ->orderBy('urutan_kelompok')
            ->get();

        return view('admin.taaruf.penilaian.pilih-kelompok', compact('aspek', 'kelompoks'));
    }

    public function input(TaarufPenilaianAspek $aspek, TaarufKelompok $kelompok)
    {
        if ($aspek->tipe_penilaian === 'kelompok') {
            $nilaiKelompok = TaarufPenilaianKelompok::where('taaruf_penilaian_aspek_id', $aspek->id)
                ->where('taaruf_kelompok_id', $kelompok->id)
                ->first();

            return view('admin.taaruf.penilaian.input-kelompok', compact(
                'aspek',
                'kelompok',
                'nilaiKelompok'
            ));
        }

        $kelompok->load([
            'anggotas' => function ($q) {
                $q->orderByDesc('is_ketua')
                    ->orderBy('nomor_urut');
            },
            'anggotas.pendaftar',
        ]);

        $nilaiLama = TaarufPenilaian::where('taaruf_penilaian_aspek_id', $aspek->id)
            ->where('taaruf_kelompok_id', $kelompok->id)
            ->get()
            ->keyBy('pendaftar_id');

        return view('admin.taaruf.penilaian.input-individu', compact(
            'aspek',
            'kelompok',
            'nilaiLama'
        ));
    }

    public function simpanIndividu(Request $request, TaarufPenilaianAspek $aspek, TaarufKelompok $kelompok)
    {
        if ($aspek->tipe_penilaian !== 'individu') {
            abort(404);
        }

        $validated = $request->validate([
            'nilai' => ['nullable', 'array'],
            'nilai.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string'],
        ]);

        $nilaiInput = $validated['nilai'] ?? [];
        $catatanInput = $validated['catatan'] ?? [];

        foreach ($nilaiInput as $pendaftarId => $nilai) {
            // Nilai kosong diskip, tidak dihitung sebagai 0.
            if ($nilai === null || $nilai === '') {
                continue;
            }

            TaarufPenilaian::updateOrCreate(
                [
                    'pendaftar_id' => $pendaftarId,
                    'taaruf_penilaian_aspek_id' => $aspek->id,
                ],
                [
                    'taaruf_kelompok_id' => $kelompok->id,
                    'user_id' => Auth::id(),
                    'nilai' => $nilai,
                    'catatan' => $catatanInput[$pendaftarId] ?? null,
                ]
            );
        }

        return redirect()
            ->route('admin.taaruf.penilaian.input', [$aspek, $kelompok])
            ->with('success', 'Nilai individu berhasil disimpan.');
    }

    public function simpanKelompok(Request $request, TaarufPenilaianAspek $aspek, TaarufKelompok $kelompok)
    {
        if ($aspek->tipe_penilaian !== 'kelompok') {
            abort(404);
        }

        $validated = $request->validate([
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string'],
        ]);

        TaarufPenilaianKelompok::updateOrCreate(
            [
                'taaruf_kelompok_id' => $kelompok->id,
                'taaruf_penilaian_aspek_id' => $aspek->id,
            ],
            [
                'user_id' => Auth::id(),
                'nilai' => $validated['nilai'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return redirect()
            ->route('admin.taaruf.penilaian.input', [$aspek, $kelompok])
            ->with('success', 'Nilai kelompok berhasil disimpan.');
    }
}
