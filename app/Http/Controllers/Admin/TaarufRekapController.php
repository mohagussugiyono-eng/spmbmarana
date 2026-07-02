<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\TaarufKelompok;
use App\Models\TaarufPenilaian;
use App\Models\TaarufPenilaianKelompok;
use Barryvdh\DomPDF\Facade\Pdf;

class TaarufRekapController extends Controller
{
    public function index()
    {
        $rekapPeserta = $this->getRekapPeserta();

        $juaraPeserta = $rekapPeserta
            ->where('jumlah_nilai', '>', 0)
            ->sortByDesc('rata_rata')
            ->take(3)
            ->values();

        $rekapKelompok = $this->getRekapKelompok();

        $kelompokTerbaik = $rekapKelompok
            ->where('jumlah_nilai', '>', 0)
            ->sortByDesc('rata_rata')
            ->first();

        return view('admin.taaruf.rekap.index', compact(
            'rekapPeserta',
            'juaraPeserta',
            'rekapKelompok',
            'kelompokTerbaik'
        ));
    }

    public function cetakPeserta()
    {
        $rekapPeserta = $this->getRekapPeserta()
            ->sortByDesc('rata_rata')
            ->values();

        $pdf = Pdf::loadView('admin.taaruf.rekap.pdf-peserta', compact('rekapPeserta'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('rekap-nilai-taaruf-peserta.pdf');
    }

    public function cetakJuara()
    {
        $juaraPeserta = $this->getRekapPeserta()
            ->where('jumlah_nilai', '>', 0)
            ->sortByDesc('rata_rata')
            ->take(3)
            ->values();

        $pdf = Pdf::loadView('admin.taaruf.rekap.pdf-juara', compact('juaraPeserta'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('juara-peserta-taaruf.pdf');
    }

    public function cetakKelompokTerbaik()
    {
        $rekapKelompok = $this->getRekapKelompok()
            ->sortByDesc('rata_rata')
            ->values();

        $pdf = Pdf::loadView('admin.taaruf.rekap.pdf-kelompok', compact('rekapKelompok'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('kelompok-terbaik-taaruf.pdf');
    }

    private function getRekapPeserta()
    {
        $pendaftars = Pendaftar::with([
            'taarufAnggota.kelompok',
        ])
            ->whereHas('taarufAnggota')
            ->orderBy('nama_lengkap')
            ->get();

        $nilaiPeserta = TaarufPenilaian::with(['aspek', 'user'])
            ->get()
            ->groupBy('pendaftar_id');

        return $pendaftars->map(function ($pendaftar) use ($nilaiPeserta) {
            $nilai = $nilaiPeserta->get($pendaftar->id, collect());

            $totalNilai = $nilai->sum('nilai');
            $jumlahNilai = $nilai->whereNotNull('nilai')->count();
            $rataRata = $jumlahNilai > 0 ? $totalNilai / $jumlahNilai : 0;

            return (object) [
                'pendaftar' => $pendaftar,
                'kelompok' => $pendaftar->taarufAnggota->kelompok ?? null,
                'nilai_detail' => $nilai,
                'total_nilai' => $totalNilai,
                'jumlah_nilai' => $jumlahNilai,
                'rata_rata' => $rataRata,
            ];
        })->values();
    }

    private function getRekapKelompok()
    {
        $kelompoks = TaarufKelompok::withCount('anggotas')
            ->orderBy('urutan_kelompok')
            ->get();

        $nilaiKelompok = TaarufPenilaianKelompok::with(['aspek', 'user'])
            ->get()
            ->groupBy('taaruf_kelompok_id');

        return $kelompoks->map(function ($kelompok) use ($nilaiKelompok) {
            $nilai = $nilaiKelompok->get($kelompok->id, collect());

            $totalNilai = $nilai->sum('nilai');
            $jumlahNilai = $nilai->whereNotNull('nilai')->count();
            $rataRata = $jumlahNilai > 0 ? $totalNilai / $jumlahNilai : 0;

            return (object) [
                'kelompok' => $kelompok,
                'nilai_detail' => $nilai,
                'total_nilai' => $totalNilai,
                'jumlah_nilai' => $jumlahNilai,
                'rata_rata' => $rataRata,
            ];
        })->values();
    }
}
