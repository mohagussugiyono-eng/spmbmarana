<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = Pendaftar::count();

        $pendaftarHariIni = Pendaftar::whereDate('created_at', today())->count();

        $sudahDiverifikasi = Pendaftar::where('status_verifikasi', 'Lengkap')->count();

        $belumDiverifikasi = Pendaftar::where('status_verifikasi', 'Belum Diverifikasi')->count();

        $pendaftarTerbaru = Pendaftar::latest()
            ->take(8)
            ->get();

        // =========================
        // Grafik 1: Pendaftaran 7 hari terakhir
        // =========================
        $tanggalAwal = now()->subDays(6)->startOfDay();

        $pendaftaranHarianRaw = Pendaftar::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('created_at', '>=', $tanggalAwal)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->pluck('total', 'tanggal');

        $labelsPendaftaran = [];
        $dataPendaftaran = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i);
            $formatTanggalDb = $tanggal->format('Y-m-d');
            $formatTanggalLabel = $tanggal->format('d M');

            $labelsPendaftaran[] = $formatTanggalLabel;
            $dataPendaftaran[] = $pendaftaranHarianRaw[$formatTanggalDb] ?? 0;
        }

        // =========================
        // Grafik 2: Statistik gender
        // =========================
        $genderRaw = Pendaftar::selectRaw('jenis_kelamin, COUNT(*) as total')
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');

        $labelsGender = ['Laki-laki', 'Perempuan'];
        $dataGender = [
            $genderRaw['Laki-laki'] ?? 0,
            $genderRaw['Perempuan'] ?? 0,
        ];

        // =========================
        // Grafik 3: Statistik zonasi
        // =========================
        $zonasiRaw = Pendaftar::selectRaw('status_zonasi, COUNT(*) as total')
            ->whereNotNull('status_zonasi')
            ->groupBy('status_zonasi')
            ->pluck('total', 'status_zonasi');

        $labelsZonasi = ['Bangkalan', 'Sampang', 'Sumenep', 'Pamekasan', 'Luar Madura'];
        $dataZonasi = [
            $zonasiRaw['Bangkalan'] ?? 0,
            $zonasiRaw['Sampang'] ?? 0,
            $zonasiRaw['Sumenep'] ?? 0,
            $zonasiRaw['Pamekasan'] ?? 0,
            $zonasiRaw['Luar Madura'] ?? 0,
        ];

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'pendaftarHariIni',
            'sudahDiverifikasi',
            'belumDiverifikasi',
            'pendaftarTerbaru',
            'labelsPendaftaran',
            'dataPendaftaran',
            'labelsGender',
            'dataGender',
            'labelsZonasi',
            'dataZonasi'
        ));
    }
}
