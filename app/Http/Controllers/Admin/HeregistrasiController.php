<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\Heregistrasi;
use Illuminate\Http\Request;

class HeregistrasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftar::with(['heregistrasi', 'nilaiSeleksi'])
            ->where('status_seleksi', 'Lulus')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('status_heregistrasi')) {
            $query->whereHas('heregistrasi', function ($q) use ($request) {
                $q->where('status_heregistrasi', $request->status_heregistrasi);
            });
        }

        $pendaftars = $query->paginate(10)->withQueryString();

        return view('admin.heregistrasi.index', compact('pendaftars'));
    }

    public function edit(Pendaftar $pendaftar)
    {
        $pendaftar->load(['heregistrasi', 'nilaiSeleksi']);

        if (!$pendaftar->heregistrasi) {
            Heregistrasi::create([
                'pendaftar_id' => $pendaftar->id,
                'status_heregistrasi' => 'Belum Heregistrasi',
            ]);

            $pendaftar->load('heregistrasi');
        }

        return view('admin.heregistrasi.edit', compact('pendaftar'));
    }

    public function update(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            'status_heregistrasi' => ['required', 'in:Belum Heregistrasi,Menunggu Pembayaran,Berkas Kurang,Sudah Heregistrasi,Selesai'],
            'bukti_pembayaran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'catatan' => ['nullable', 'string'],
            'tanggal_heregistrasi' => ['nullable', 'date'],
        ]);

        $data = [
            'status_heregistrasi' => $validated['status_heregistrasi'],
            'catatan' => $validated['catatan'] ?? null,
            'tanggal_heregistrasi' => $validated['tanggal_heregistrasi'] ?? null,
        ];

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')
                ->store('dokumen/bukti-pembayaran', 'public');
        }

        Heregistrasi::updateOrCreate(
            ['pendaftar_id' => $pendaftar->id],
            $data
        );

        return redirect()
            ->route('admin.heregistrasi.edit', $pendaftar)
            ->with('success', 'Data heregistrasi berhasil disimpan.');
    }
}
