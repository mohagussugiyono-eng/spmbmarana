<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use Illuminate\Http\Request;

class PendaftarController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftar::with(['alamat', 'pendidikanAsal', 'wali', 'dokumen'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('nisn', 'like', '%' . $search . '%')
                    ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $pendaftars = $query->paginate(10)->withQueryString();

        return view('admin.pendaftar.index', compact('pendaftars'));
    }

    public function show(Pendaftar $pendaftar)
    {
        $pendaftar->load(['alamat', 'pendidikanAsal', 'wali', 'dokumen']);

        return view('admin.pendaftar.show', compact('pendaftar'));
    }

    public function verifikasiIndex(Request $request)
    {
        $query = Pendaftar::with(['dokumen'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%')
                    ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        $pendaftars = $query->paginate(10)->withQueryString();

        return view('admin.verifikasi.index', compact('pendaftars'));
    }

    public function verifikasiShow(Pendaftar $pendaftar)
    {
        $pendaftar->load(['alamat', 'pendidikanAsal', 'wali', 'dokumen']);

        return view('admin.verifikasi.show', compact('pendaftar'));
    }

    public function verifikasiUpdate(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            'status_kk' => ['required', 'in:Belum Dicek,Valid,Revisi,Ditolak'],
            'status_foto_diri' => ['required', 'in:Belum Dicek,Valid,Revisi,Ditolak'],
            'status_akta_lahir' => ['required', 'in:Belum Dicek,Valid,Revisi,Ditolak'],
            'status_ijazah_skl' => ['required', 'in:Belum Dicek,Valid,Revisi,Ditolak'],
            'status_kip_pkh' => ['required', 'in:Belum Dicek,Valid,Revisi,Ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        if (!$pendaftar->dokumen) {
            return back()->withErrors([
                'dokumen' => 'Dokumen pendaftar tidak ditemukan.',
            ]);
        }

        $pendaftar->dokumen->update([
            'status_kk' => $validated['status_kk'],
            'status_foto_diri' => $validated['status_foto_diri'],
            'status_akta_lahir' => $validated['status_akta_lahir'],
            'status_ijazah_skl' => $validated['status_ijazah_skl'],
            'status_kip_pkh' => $validated['status_kip_pkh'],
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
        ]);

        $statuses = [
            $validated['status_kk'],
            $validated['status_foto_diri'],
            $validated['status_akta_lahir'],
            $validated['status_ijazah_skl'],
            $validated['status_kip_pkh'],
        ];

        if (in_array('Ditolak', $statuses)) {
            $statusUtama = 'Ditolak';
        } elseif (in_array('Revisi', $statuses)) {
            $statusUtama = 'Perlu Revisi';
        } elseif (in_array('Belum Dicek', $statuses)) {
            $statusUtama = 'Belum Diverifikasi';
        } else {
            $statusUtama = 'Lengkap';
        }

        $pendaftar->update([
            'status_verifikasi' => $statusUtama,
        ]);

        return redirect()
            ->route('admin.verifikasi.show', $pendaftar)
            ->with('success', 'Status verifikasi berkas berhasil diperbarui.');
    }
    public function edit(Pendaftar $pendaftar)
    {
        $pendaftar->load(['alamat', 'pendidikanAsal', 'wali', 'dokumen']);

        return view('admin.pendaftar.edit', compact('pendaftar'));
    }

    public function update(Request $request, Pendaftar $pendaftar)
    {
        $validated = $request->validate([
            // Data identitas
            'nisn' => ['nullable', 'string', 'max:20'],
            'nik' => ['required', 'string', 'max:20', 'unique:pendaftars,nik,' . $pendaftar->id],
            'nomor_kk' => ['required', 'string', 'max:20'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'agama' => ['required', 'string', 'max:50'],
            'anak_ke' => ['nullable', 'integer', 'min:1'],
            'jumlah_saudara' => ['nullable', 'integer', 'min:0'],
            'kewarganegaraan' => ['required', 'string', 'max:100'],
            'status_zonasi' => ['nullable', 'in:Bangkalan,Sampang,Sumenep,Pamekasan,Luar Madura'],

            // Alamat
            'alamat_lengkap' => ['required', 'string'],
            'desa_kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten_kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],

            // Pendidikan asal
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'npsn_sekolah_asal' => ['nullable', 'string', 'max:50'],
            'tahun_lulus' => ['nullable', 'digits:4'],
            'nomor_ijazah_skl' => ['nullable', 'string', 'max:100'],

            // Wali
            'nama_wali' => ['required', 'string', 'max:255'],
            'status_wali' => ['required', 'in:Ayah,Ibu,Wali'],
            'nomor_hp_wali' => ['required', 'string', 'max:20'],

            // Kontak
            'nomor_hp' => ['required', 'string', 'max:20'],

            // Upload dokumen opsional saat edit
            'foto_kk' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'foto_diri' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'akta_lahir' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'ijazah_skl' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'kip_pkh' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $pendaftar->update([
            'nisn' => $validated['nisn'] ?? null,
            'nik' => $validated['nik'],
            'nomor_kk' => $validated['nomor_kk'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'agama' => $validated['agama'],
            'anak_ke' => $validated['anak_ke'] ?? null,
            'jumlah_saudara' => $validated['jumlah_saudara'] ?? null,
            'kewarganegaraan' => $validated['kewarganegaraan'],
            'nomor_hp' => $validated['nomor_hp'],
            'status_zonasi' => $validated['status_zonasi'] ?? null,
        ]);

        $pendaftar->alamat()->updateOrCreate(
            ['pendaftar_id' => $pendaftar->id],
            [
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'desa_kelurahan' => $validated['desa_kelurahan'],
                'kecamatan' => $validated['kecamatan'],
                'kabupaten_kota' => $validated['kabupaten_kota'],
                'provinsi' => $validated['provinsi'] ?? null,
                'kode_pos' => $validated['kode_pos'] ?? null,
            ]
        );

        $pendaftar->pendidikanAsal()->updateOrCreate(
            ['pendaftar_id' => $pendaftar->id],
            [
                'asal_sekolah' => $validated['asal_sekolah'],
                'npsn_sekolah_asal' => $validated['npsn_sekolah_asal'] ?? null,
                'tahun_lulus' => $validated['tahun_lulus'] ?? null,
                'nomor_ijazah_skl' => $validated['nomor_ijazah_skl'] ?? null,
            ]
        );

        $pendaftar->wali()->updateOrCreate(
            ['pendaftar_id' => $pendaftar->id],
            [
                'nama_wali' => $validated['nama_wali'],
                'status_wali' => $validated['status_wali'],
                'nomor_hp_wali' => $validated['nomor_hp_wali'],
            ]
        );

        if ($pendaftar->dokumen) {
            $dokumenData = [];

            if ($request->hasFile('foto_kk')) {
                $dokumenData['foto_kk'] = $request->file('foto_kk')->store('dokumen/kk', 'public');
                $dokumenData['status_kk'] = 'Belum Dicek';
            }

            if ($request->hasFile('foto_diri')) {
                $dokumenData['foto_diri'] = $request->file('foto_diri')->store('dokumen/foto-diri', 'public');
                $dokumenData['status_foto_diri'] = 'Belum Dicek';
            }

            if ($request->hasFile('akta_lahir')) {
                $dokumenData['akta_lahir'] = $request->file('akta_lahir')->store('dokumen/akta-lahir', 'public');
                $dokumenData['status_akta_lahir'] = 'Belum Dicek';
            }

            if ($request->hasFile('ijazah_skl')) {
                $dokumenData['ijazah_skl'] = $request->file('ijazah_skl')->store('dokumen/ijazah-skl', 'public');
                $dokumenData['status_ijazah_skl'] = 'Belum Dicek';
            }

            if ($request->hasFile('kip_pkh')) {
                $dokumenData['kip_pkh'] = $request->file('kip_pkh')->store('dokumen/kip-pkh', 'public');
                $dokumenData['status_kip_pkh'] = 'Belum Dicek';
            }

            if (!empty($dokumenData)) {
                $pendaftar->dokumen->update($dokumenData);

                $pendaftar->update([
                    'status_verifikasi' => 'Belum Diverifikasi',
                ]);
            }
        }

        return redirect()
            ->route('admin.pendaftar.show', $pendaftar)
            ->with('success', 'Data pendaftar berhasil diperbarui.');
    }

    public function cetakFormulir(Pendaftar $pendaftar)
    {
        $pendaftar->load(['alamat', 'pendidikanAsal', 'wali', 'dokumen']);

        $pdf = Pdf::loadView('admin.pendaftar.formulir-pdf', compact('pendaftar'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'formulir-' . $pendaftar->nomor_pendaftaran . '.pdf';

        return $pdf->stream($namaFile);
    }

    public function destroy(Pendaftar $pendaftar)
    {
        $pendaftar->delete();

        return redirect()
            ->route('admin.pendaftar.index')
            ->with('success', 'Data pendaftar berhasil dihapus.');
    }
}
