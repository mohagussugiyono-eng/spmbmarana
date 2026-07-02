@extends('layouts.admin')

@section('content')
    @php
        $inputClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
        $fileClass =
            'mt-2 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-3 text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white file:bg-emerald-600 hover:file:bg-emerald-700';
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-2xl font-black text-slate-950">Edit Data Pendaftar</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $pendaftar->nama_lengkap }} — {{ $pendaftar->nomor_pendaftaran }}
                </p>
            </div>

            <a href="{{ route('admin.pendaftar.show', $pendaftar) }}"
                class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="rounded-3xl border border-red-200 bg-red-50 p-5 text-red-700">
                <p class="font-bold mb-2">Ada data yang belum sesuai:</p>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pendaftar.update', $pendaftar) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            {{-- DATA IDENTITAS --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">1. Data Identitas Murid</h3>
                    <p class="mt-1 text-sm text-slate-500">Ubah data pribadi calon murid.</p>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700">NISN</label>
                        <input type="text" name="nisn" value="{{ old('nisn', $pendaftar->nisn) }}"
                            class="{{ $inputClass }}" placeholder="Opsional">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">NIK <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $pendaftar->nik) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nomor KK <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nomor_kk" value="{{ old('nomor_kk', $pendaftar->nomor_kk) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nama Lengkap <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap"
                            value="{{ old('nama_lengkap', $pendaftar->nama_lengkap) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Tempat Lahir <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="tempat_lahir"
                            value="{{ old('tempat_lahir', $pendaftar->tempat_lahir) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Tanggal Lahir <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $pendaftar->tanggal_lahir) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Jenis Kelamin <span
                                class="text-red-500">*</span></label>
                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label
                                class="flex items-center gap-3 rounded-2xl border border-slate-300 bg-white p-4 cursor-pointer hover:bg-slate-50">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                    {{ old('jenis_kelamin', $pendaftar->jenis_kelamin) == 'Laki-laki' ? 'checked' : '' }}
                                    required class="text-emerald-600 focus:ring-emerald-500">
                                <span class="font-semibold text-slate-700">Laki-laki</span>
                            </label>

                            <label
                                class="flex items-center gap-3 rounded-2xl border border-slate-300 bg-white p-4 cursor-pointer hover:bg-slate-50">
                                <input type="radio" name="jenis_kelamin" value="Perempuan"
                                    {{ old('jenis_kelamin', $pendaftar->jenis_kelamin) == 'Perempuan' ? 'checked' : '' }}
                                    required class="text-emerald-600 focus:ring-emerald-500">
                                <span class="font-semibold text-slate-700">Perempuan</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Agama <span
                                class="text-red-500">*</span></label>
                        <select name="agama" required class="{{ $inputClass }}">
                            <option value="">Pilih agama</option>
                            @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                                <option value="{{ $agama }}"
                                    {{ old('agama', $pendaftar->agama) == $agama ? 'selected' : '' }}>
                                    {{ $agama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Anak ke-</label>
                        <input type="number" name="anak_ke" value="{{ old('anak_ke', $pendaftar->anak_ke) }}"
                            min="1" class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Jumlah Saudara</label>
                        <input type="number" name="jumlah_saudara"
                            value="{{ old('jumlah_saudara', $pendaftar->jumlah_saudara) }}" min="0"
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Kewarganegaraan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="kewarganegaraan"
                            value="{{ old('kewarganegaraan', $pendaftar->kewarganegaraan) }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Gender</label>
                        <select name="jenis_kelamin"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            <option value="">Semua Gender</option>
                            <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- DATA ALAMAT --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">2. Data Alamat</h3>
                    <p class="mt-1 text-sm text-slate-500">Ubah alamat tempat tinggal calon murid.</p>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700">Alamat Lengkap <span
                                class="text-red-500">*</span></label>
                        <textarea name="alamat_lengkap" rows="4" required class="{{ $inputClass }}">{{ old('alamat_lengkap', $pendaftar->alamat->alamat_lengkap ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Desa/Kelurahan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="desa_kelurahan"
                            value="{{ old('desa_kelurahan', $pendaftar->alamat->desa_kelurahan ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Kecamatan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="kecamatan"
                            value="{{ old('kecamatan', $pendaftar->alamat->kecamatan ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Kabupaten/Kota <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="kabupaten_kota"
                            value="{{ old('kabupaten_kota', $pendaftar->alamat->kabupaten_kota ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Provinsi</label>
                        <input type="text" name="provinsi"
                            value="{{ old('provinsi', $pendaftar->alamat->provinsi ?? '') }}"
                            class="{{ $inputClass }}">
                    </div>
                </div>
            </div>

            {{-- DATA PENDIDIKAN ASAL --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">3. Data Pendidikan Asal</h3>
                    <p class="mt-1 text-sm text-slate-500">Ubah data sekolah asal calon murid.</p>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Asal Sekolah <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="asal_sekolah"
                            value="{{ old('asal_sekolah', $pendaftar->pendidikanAsal->asal_sekolah ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">NPSN Sekolah Asal</label>
                        <input type="text" name="npsn_sekolah_asal"
                            value="{{ old('npsn_sekolah_asal', $pendaftar->pendidikanAsal->npsn_sekolah_asal ?? '') }}"
                            class="{{ $inputClass }}" placeholder="Lewati jika belum ada">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus"
                            value="{{ old('tahun_lulus', $pendaftar->pendidikanAsal->tahun_lulus ?? '') }}"
                            min="2000" max="{{ date('Y') + 1 }}" class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nomor Ijazah / SKL</label>
                        <input type="text" name="nomor_ijazah_skl"
                            value="{{ old('nomor_ijazah_skl', $pendaftar->pendidikanAsal->nomor_ijazah_skl ?? '') }}"
                            class="{{ $inputClass }}" placeholder="Lewati jika belum ada">
                    </div>
                </div>
            </div>

            {{-- DATA WALI --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">4. Data Wali</h3>
                    <p class="mt-1 text-sm text-slate-500">Ubah data orang tua atau wali calon murid.</p>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nama Wali <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama_wali"
                            value="{{ old('nama_wali', $pendaftar->wali->nama_wali ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Wali <span
                                class="text-red-500">*</span></label>
                        <select name="status_wali" required class="{{ $inputClass }}">
                            <option value="">Pilih status wali</option>
                            @foreach (['Ayah', 'Ibu', 'Wali'] as $wali)
                                <option value="{{ $wali }}"
                                    {{ old('status_wali', $pendaftar->wali->status_wali ?? '') == $wali ? 'selected' : '' }}>
                                    {{ $wali }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nomor HP Wali <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nomor_hp_wali"
                            value="{{ old('nomor_hp_wali', $pendaftar->wali->nomor_hp_wali ?? '') }}" required
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nomor WA Aktif <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $pendaftar->nomor_hp) }}"
                            required class="{{ $inputClass }}">
                    </div>
                </div>
            </div>

            {{-- UPLOAD ULANG DOKUMEN --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                    <h3 class="text-lg sm:text-xl font-black text-slate-900">5. Upload Ulang Dokumen</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Kosongkan jika tidak ingin mengganti dokumen. Jika diganti, status dokumen akan kembali menjadi
                        Belum Dicek.
                    </p>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Ganti Foto KK</label>
                        <input type="file" name="foto_kk" class="{{ $fileClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Ganti Foto Diri 3x4</label>
                        <input type="file" name="foto_diri" class="{{ $fileClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Ganti Akta Lahir</label>
                        <input type="file" name="akta_lahir" class="{{ $fileClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Ganti Ijazah / SKL</label>
                        <input type="file" name="ijazah_skl" class="{{ $fileClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Ganti KIP / PKH</label>
                        <input type="file" name="kip_pkh" class="{{ $fileClass }}">
                    </div>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-5 sm:p-7">
                <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                    <a href="{{ route('admin.pendaftar.show', $pendaftar) }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
