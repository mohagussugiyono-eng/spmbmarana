<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\AlamatPendaftar;
use App\Models\PendidikanAsal;
use App\Models\WaliPendaftar;
use App\Models\DokumenPendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function create()
    {
        return view('public.daftar');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Data identitas
            'nisn' => ['required', 'string', 'max:20'],
            'nik' => ['required', 'string', 'max:20', 'unique:pendaftars,nik'],
            'nomor_kk' => ['required', 'string', 'max:20'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'agama' => ['required', 'string', 'max:50'],
            'anak_ke' => ['required', 'integer', 'min:1'],
            'jumlah_saudara' => ['required', 'integer', 'min:0'],
            'kewarganegaraan' => ['required', 'string', 'max:100'],
            'status_zonasi' => ['required', 'in:Bangkalan,Sampang,Sumenep,Pamekasan,Luar Madura'],

            // Alamat (Tanpa kode pos)
            'alamat_lengkap' => ['required', 'string'],
            'desa_kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten_kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],

            // Pendidikan asal
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'npsn_sekolah_asal' => ['required', 'string', 'max:50'],
            'tahun_lulus' => ['required', 'digits:4'],
            'nomor_ijazah_skl' => ['required', 'string', 'max:100'],

            // Wali
            'nama_wali' => ['required', 'string', 'max:255'],
            'status_wali' => ['required', 'in:Ayah,Ibu,Wali'],
            'nomor_hp_wali' => ['required', 'string', 'max:20'],

            // Kontak
            'nomor_hp' => ['required', 'string', 'max:20'],

            // Upload dokumen
            'foto_kk' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'foto_diri' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'akta_lahir' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'ijazah_skl' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'kip_pkh' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],

            // Persetujuan
            'persetujuan' => ['accepted'],
        ], [
            // Pesan Error Data Identitas
            'nisn.required' => 'NISN wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini sudah pernah digunakan untuk mendaftar.',
            'nomor_kk.required' => 'Nomor KK wajib diisi.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'agama.required' => 'Agama wajib dipilih.',
            'anak_ke.required' => 'Anak ke- wajib diisi.',
            'jumlah_saudara.required' => 'Jumlah saudara wajib diisi.',
            'kewarganegaraan.required' => 'Kewarganegaraan wajib diisi.',
            'status_zonasi.required' => 'Asal zonasi wajib dipilih.',
            'status_zonasi.in' => 'Asal zonasi tidak valid.',

            // Pesan Error Alamat
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
            'desa_kelurahan.required' => 'Desa/Kelurahan wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kabupaten_kota.required' => 'Kabupaten/Kota wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',

            // Pesan Error Pendidikan Asal
            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'npsn_sekolah_asal.required' => 'NPSN Sekolah Asal wajib diisi.',
            'tahun_lulus.required' => 'Tahun lulus wajib diisi.',
            'tahun_lulus.digits' => 'Tahun lulus harus 4 digit.',
            'nomor_ijazah_skl.required' => 'Nomor Ijazah/SKL wajib diisi.',

            // Pesan Error Wali & Kontak
            'nama_wali.required' => 'Nama wali wajib diisi.',
            'status_wali.required' => 'Status wali wajib dipilih.',
            'nomor_hp_wali.required' => 'Nomor HP wali wajib diisi.',
            'nomor_hp.required' => 'Nomor HP/WA wajib diisi.',

            // Pesan Error Dokumen
            'foto_kk.required' => 'Foto KK wajib diupload.',
            'foto_kk.mimes' => 'Foto KK harus berformat JPG, JPEG, PNG, atau PDF.',
            'foto_kk.max' => 'Ukuran Foto KK maksimal 5 MB.',
            'foto_diri.required' => 'Foto diri 3x4 wajib diupload.',
            'foto_diri.mimes' => 'Foto diri harus berformat JPG, JPEG, atau PNG.',
            'foto_diri.max' => 'Ukuran Foto diri maksimal 5 MB.',

            'akta_lahir.required' => 'Akta Lahir wajib diupload.',
            'akta_lahir.mimes' => 'Akta lahir harus berformat JPG, JPEG, PNG, atau PDF.',
            'akta_lahir.max' => 'Ukuran Akta lahir maksimal 5 MB.',

            'ijazah_skl.required' => 'Ijazah/SKL wajib diupload.',
            'ijazah_skl.mimes' => 'Ijazah/SKL harus berformat JPG, JPEG, PNG, atau PDF.',
            'ijazah_skl.max' => 'Ukuran Ijazah/SKL maksimal 5 MB.',

            'kip_pkh.mimes' => 'KIP/PKH harus berformat JPG, JPEG, PNG, atau PDF.',
            'kip_pkh.max' => 'Ukuran KIP/PKH maksimal 5 MB.',

            'persetujuan.accepted' => 'Anda harus menyetujui bahwa data yang diisi benar.',
        ]);

        DB::beginTransaction();

        try {
            $pendaftar = Pendaftar::create([
                'nomor_pendaftaran' => $this->generateNomorPendaftaran(),
                'nisn' => $validated['nisn'],
                'nik' => $validated['nik'],
                'nomor_kk' => $validated['nomor_kk'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'agama' => $validated['agama'],
                'anak_ke' => $validated['anak_ke'],
                'jumlah_saudara' => $validated['jumlah_saudara'],
                'kewarganegaraan' => $validated['kewarganegaraan'],
                'nomor_hp' => $validated['nomor_hp'],
                'status_zonasi' => $validated['status_zonasi'],
                'persetujuan' => true,
            ]);

            AlamatPendaftar::create([
                'pendaftar_id' => $pendaftar->id,
                'alamat_lengkap' => $validated['alamat_lengkap'],
                'desa_kelurahan' => $validated['desa_kelurahan'],
                'kecamatan' => $validated['kecamatan'],
                'kabupaten_kota' => $validated['kabupaten_kota'],
                'provinsi' => $validated['provinsi'],
                // Kode pos dihapus dari sini
            ]);

            PendidikanAsal::create([
                'pendaftar_id' => $pendaftar->id,
                'asal_sekolah' => $validated['asal_sekolah'],
                'npsn_sekolah_asal' => $validated['npsn_sekolah_asal'],
                'tahun_lulus' => $validated['tahun_lulus'],
                'nomor_ijazah_skl' => $validated['nomor_ijazah_skl'],
            ]);

            WaliPendaftar::create([
                'pendaftar_id' => $pendaftar->id,
                'nama_wali' => $validated['nama_wali'],
                'status_wali' => $validated['status_wali'],
                'nomor_hp_wali' => $validated['nomor_hp_wali'],
            ]);

            DokumenPendaftar::create([
                'pendaftar_id' => $pendaftar->id,
                'foto_kk' => $request->file('foto_kk')->store('dokumen/kk', 'public'),
                'foto_diri' => $request->file('foto_diri')->store('dokumen/foto-diri', 'public'),
                'akta_lahir' => $request->file('akta_lahir')->store('dokumen/akta-lahir', 'public'),
                'ijazah_skl' => $request->file('ijazah_skl')->store('dokumen/ijazah-skl', 'public'),
                'kip_pkh' => $request->hasFile('kip_pkh')
                    ? $request->file('kip_pkh')->store('dokumen/kip-pkh', 'public')
                    : null,
            ]);

            DB::commit();

            return redirect()->route('pendaftaran.success', $pendaftar);
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.',
                ]);
        }
    }

    public function success(Pendaftar $pendaftar)
    {
        return view('public.sukses', compact('pendaftar'));
    }

    public function cekStatus()
    {
        return view('public.cek-status');
    }

    public function prosesCekStatus(Request $request)
    {
        // 1. Ubah validasi dari 'nik' menjadi 'tanggal_lahir'
        $validated = $request->validate([
            'nomor_pendaftaran' => ['required', 'string'],
            'tanggal_lahir'     => ['required', 'date'],
        ], [
            'nomor_pendaftaran.required' => 'Nomor pendaftaran wajib diisi.',
            'tanggal_lahir.required'     => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'         => 'Format tanggal lahir tidak valid.',
        ]);

        // 2. Ubah pencarian database (where clause) menggunakan 'tanggal_lahir'
        $pendaftar = Pendaftar::with(['alamat', 'pendidikanAsal', 'wali', 'dokumen'])
            ->where('nomor_pendaftaran', $validated['nomor_pendaftaran'])
            ->where('tanggal_lahir', $validated['tanggal_lahir'])
            ->first();

        // 3. Sesuaikan pesan error jika tidak ditemukan
        if (!$pendaftar) {
            return back()
                ->withInput()
                ->withErrors([
                    'not_found' => 'Data pendaftaran tidak ditemukan. Pastikan nomor pendaftaran dan tanggal lahir sudah benar.',
                ]);
        }

        return view('public.cek-status', compact('pendaftar'));
    }

    private function generateNomorPendaftaran(): string
    {
        $tahun = date('Y');
        $jumlah = Pendaftar::whereYear('created_at', $tahun)->count() + 1;

        return 'SPMB-' . $tahun . '-' . str_pad($jumlah, 4, '0', STR_PAD_LEFT);
    }
}
