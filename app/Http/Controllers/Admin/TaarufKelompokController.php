<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\TaarufKelompok;
use App\Models\TaarufKelompokAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TaarufKelompokController extends Controller
{
    public function index(Request $request)
    {
        $targetPerKelompok = (int) $request->get('target_per_kelompok', 15);
        $targetPerKelompok = $targetPerKelompok > 0 ? $targetPerKelompok : 15;

        $pesertaLaki = $this->pesertaSiapTaaruf('Laki-laki')->count();
        $pesertaPerempuan = $this->pesertaSiapTaaruf('Perempuan')->count();

        $rekomendasiLaki = $pesertaLaki > 0 ? (int) ceil($pesertaLaki / $targetPerKelompok) : 0;
        $rekomendasiPerempuan = $pesertaPerempuan > 0 ? (int) ceil($pesertaPerempuan / $targetPerKelompok) : 0;

        $kelompoks = TaarufKelompok::with([
            'anggotas.pendaftar.nilaiSeleksi',
            'ketua.pendaftar',
        ])
            ->withCount('anggotas')
            ->orderBy('urutan_kelompok')
            ->get();

        return view('admin.taaruf.kelompok.index', compact(
            'targetPerKelompok',
            'pesertaLaki',
            'pesertaPerempuan',
            'rekomendasiLaki',
            'rekomendasiPerempuan',
            'kelompoks'
        ));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'jumlah_kelompok_laki' => ['required', 'integer', 'min:0'],
            'jumlah_kelompok_perempuan' => ['required', 'integer', 'min:0'],
        ]);

        $jumlahLaki = (int) $validated['jumlah_kelompok_laki'];
        $jumlahPerempuan = (int) $validated['jumlah_kelompok_perempuan'];

        if ($jumlahLaki < 1 && $jumlahPerempuan < 1) {
            return back()->withErrors([
                'jumlah_kelompok' => 'Minimal harus ada 1 kelompok.',
            ]);
        }

        DB::beginTransaction();

        try {
            TaarufKelompokAnggota::query()->delete();
            TaarufKelompok::query()->delete();

            $urutanKelompok = 1;
            $nomorUrutGlobal = 1;

            $kelompokLaki = [];
            for ($i = 1; $i <= $jumlahLaki; $i++) {
                $kelompokLaki[] = TaarufKelompok::create([
                    'nama_kelompok' => 'Kelompok ' . $urutanKelompok,
                    'jenis_kelamin' => 'Laki-laki',
                    'urutan_kelompok' => $urutanKelompok,
                ]);

                $urutanKelompok++;
            }

            $kelompokPerempuan = [];
            for ($i = 1; $i <= $jumlahPerempuan; $i++) {
                $kelompokPerempuan[] = TaarufKelompok::create([
                    'nama_kelompok' => 'Kelompok ' . $urutanKelompok,
                    'jenis_kelamin' => 'Perempuan',
                    'urutan_kelompok' => $urutanKelompok,
                ]);

                $urutanKelompok++;
            }

            $nomorUrutGlobal = $this->bagiPesertaKeKelompok(
                peserta: $this->pesertaSiapTaaruf('Laki-laki')->get(),
                kelompoks: $kelompokLaki,
                nomorUrutAwal: $nomorUrutGlobal
            );

            $nomorUrutGlobal = $this->bagiPesertaKeKelompok(
                peserta: $this->pesertaSiapTaaruf('Perempuan')->get(),
                kelompoks: $kelompokPerempuan,
                nomorUrutAwal: $nomorUrutGlobal
            );

            $this->tentukanKetuaKelompok();

            DB::commit();

            return redirect()
                ->route('admin.taaruf.kelompok.index')
                ->with('success', 'Kelompok ta’aruf berhasil dibuat dan peserta berhasil dibagi otomatis.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat membuat kelompok: ' . $e->getMessage(),
            ]);
        }
    }

    public function show(TaarufKelompok $kelompok)
    {
        $kelompok->load([
            'anggotas' => function ($q) {
                $q->orderByDesc('is_ketua')
                    ->orderBy('nomor_urut');
            },
            'anggotas.pendaftar.nilaiSeleksi',
        ]);

        return view('admin.taaruf.kelompok.show', compact('kelompok'));
    }

    public function update(Request $request, TaarufKelompok $kelompok)
    {
        $validated = $request->validate([
            'nama_kelompok' => ['required', 'string', 'max:255'],
        ], [
            'nama_kelompok.required' => 'Nama kelompok wajib diisi.',
        ]);

        $kelompok->update([
            'nama_kelompok' => $validated['nama_kelompok'],
        ]);

        return back()->with('success', 'Nama kelompok berhasil diperbarui.');
    }

    public function cetakPdf(TaarufKelompok $kelompok)
    {
        $kelompok->load([
            'anggotas' => function ($q) {
                $q->orderByDesc('is_ketua')
                    ->orderBy('nomor_urut');
            },
            'anggotas.pendaftar.nilaiSeleksi',
        ]);

        $pdf = Pdf::loadView('admin.taaruf.kelompok.pdf', compact('kelompok'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'kelompok-taaruf-' . $kelompok->id . '.pdf';

        return $pdf->stream($namaFile);
    }

    private function pesertaSiapTaaruf(string $jenisKelamin)
    {
        return Pendaftar::with(['nilaiSeleksi', 'heregistrasi'])
            ->where('pendaftars.jenis_kelamin', $jenisKelamin)
            ->where('pendaftars.status_seleksi', 'Lulus')
            ->whereHas('heregistrasi', function ($q) {
                $q->whereIn('status_heregistrasi', ['Sudah Heregistrasi', 'Selesai']);
            })
            ->whereHas('nilaiSeleksi')
            ->join('nilai_seleksis', 'pendaftars.id', '=', 'nilai_seleksis.pendaftar_id')
            ->select('pendaftars.*')
            ->orderByDesc('nilai_seleksis.nilai_akhir')
            ->orderBy('pendaftars.nama_lengkap');
    }

    private function bagiPesertaKeKelompok($peserta, array $kelompoks, int $nomorUrutAwal): int
    {
        if (count($kelompoks) === 0) {
            return $nomorUrutAwal;
        }

        $jumlahKelompok = count($kelompoks);
        $nomorUrut = $nomorUrutAwal;

        foreach ($peserta as $index => $pendaftar) {
            $kelompokIndex = $index % $jumlahKelompok;

            TaarufKelompokAnggota::create([
                'taaruf_kelompok_id' => $kelompoks[$kelompokIndex]->id,
                'pendaftar_id' => $pendaftar->id,
                'nomor_urut' => $nomorUrut,
                'is_ketua' => false,
            ]);

            $nomorUrut++;
        }

        return $nomorUrut;
    }

    private function tentukanKetuaKelompok(): void
    {
        $kelompoks = TaarufKelompok::with(['anggotas.pendaftar.nilaiSeleksi'])->get();

        foreach ($kelompoks as $kelompok) {
            $ketua = $kelompok->anggotas
                ->sortByDesc(function ($anggota) {
                    return $anggota->pendaftar->nilaiSeleksi->nilai_akhir ?? 0;
                })
                ->first();

            if ($ketua) {
                $ketua->update([
                    'is_ketua' => true,
                ]);
            }
        }
    }
}
