@extends('layouts.public')

@section('content')
    @php
        $inputClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
        $fileClass =
            'mt-2 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-3 text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white';
    @endphp

    <section class="bg-gradient-to-br from-emerald-50 via-white to-sky-50">
        <div class="max-w-6xl mx-auto px-4 py-8 sm:py-12">
            <div class="mb-8">
                <span
                    class="inline-flex rounded-full bg-emerald-100 px-4 py-2 text-xs sm:text-sm font-bold text-emerald-700">
                    Formulir Online
                </span>

                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">
                    Formulir Pendaftaran SPMB
                </h2>

                <p class="mt-3 text-sm sm:text-base text-slate-600 max-w-2xl">
                    Sistem Penerimaan Murid Baru. Isi data calon murid dengan benar.
                    Field bertanda <span class="font-bold text-red-500">*</span> wajib diisi.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-red-200 bg-red-50 p-5 text-red-700">
                    <p class="font-bold mb-2">Ada data yang belum sesuai:</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- DATA IDENTITAS --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">1. Data Identitas Murid</h3>
                        <p class="mt-1 text-sm text-slate-500">Masukkan data pribadi calon murid.</p>
                    </div>

                    <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">NISN <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" required
                                class="{{ $inputClass }}" placeholder="Masukkan NISN">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">NIK <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nik" value="{{ old('nik') }}" required
                                class="{{ $inputClass }}" placeholder="Masukkan NIK">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nomor KK <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nomor_kk" value="{{ old('nomor_kk') }}" required
                                class="{{ $inputClass }}" placeholder="Masukkan nomor KK">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nama Lengkap <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                                class="{{ $inputClass }}" placeholder="Nama lengkap murid">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Tempat Lahir <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                                class="{{ $inputClass }}" placeholder="Contoh: Pamekasan">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Tanggal Lahir <span
                                    class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Jenis Kelamin <span
                                    class="text-red-500">*</span></label>
                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label
                                    class="flex items-center gap-3 rounded-2xl border border-slate-300 bg-white p-4 cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki"
                                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' }} required
                                        class="text-emerald-600 focus:ring-emerald-500">
                                    <span class="font-semibold text-slate-700">Laki-laki</span>
                                </label>

                                <label
                                    class="flex items-center gap-3 rounded-2xl border border-slate-300 bg-white p-4 cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                                        {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }} required
                                        class="text-emerald-600 focus:ring-emerald-500">
                                    <span class="font-semibold text-slate-700">Perempuan</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Agama <span
                                    class="text-red-500">*</span></label>
                            <select name="agama" required class="{{ $inputClass }}">
                                <option value="">Pilih agama</option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Anak ke- <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="anak_ke" value="{{ old('anak_ke') }}" min="1" required
                                class="{{ $inputClass }}" placeholder="Contoh: 1">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Jumlah Saudara <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="jumlah_saudara" value="{{ old('jumlah_saudara') }}" min="0"
                                required class="{{ $inputClass }}" placeholder="Contoh: 2">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Kewarganegaraan <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="kewarganegaraan"
                                value="{{ old('kewarganegaraan', 'Indonesia') }}" required class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Asal Zonasi <span
                                    class="text-red-500">*</span></label>
                            <select name="status_zonasi" required class="{{ $inputClass }}">
                                <option value="">Pilih asal zonasi</option>
                                <option value="Bangkalan" {{ old('status_zonasi') == 'Bangkalan' ? 'selected' : '' }}>
                                    Bangkalan</option>
                                <option value="Sampang" {{ old('status_zonasi') == 'Sampang' ? 'selected' : '' }}>Sampang
                                </option>
                                <option value="Sumenep" {{ old('status_zonasi') == 'Sumenep' ? 'selected' : '' }}>Sumenep
                                </option>
                                <option value="Pamekasan" {{ old('status_zonasi') == 'Pamekasan' ? 'selected' : '' }}>
                                    Pamekasan</option>
                                <option value="Luar Madura" {{ old('status_zonasi') == 'Luar Madura' ? 'selected' : '' }}>
                                    Luar Madura</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- DATA ALAMAT --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">2. Data Alamat</h3>
                        <p class="mt-1 text-sm text-slate-500">Masukkan alamat tempat tinggal calon murid.</p>
                    </div>

                    <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700">Alamat Lengkap <span
                                    class="text-red-500">*</span></label>
                            <textarea name="alamat_lengkap" rows="4" required class="{{ $inputClass }}"
                                placeholder="Contoh: Dusun, RT/RW, nomor rumah">{{ old('alamat_lengkap') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Desa/Kelurahan <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="desa_kelurahan" value="{{ old('desa_kelurahan') }}" required
                                class="{{ $inputClass }}" placeholder="Nama desa/kelurahan">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Kecamatan <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" required
                                class="{{ $inputClass }}" placeholder="Nama kecamatan">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Kabupaten/Kota <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="kabupaten_kota" value="{{ old('kabupaten_kota') }}" required
                                class="{{ $inputClass }}" placeholder="Nama kabupaten/kota">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Provinsi <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="provinsi" value="{{ old('provinsi') }}" required
                                class="{{ $inputClass }}" placeholder="Contoh: Jawa Timur">
                        </div>
                    </div>
                </div>

                {{-- DATA PENDIDIKAN ASAL --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">3. Data Pendidikan Asal</h3>
                        <p class="mt-1 text-sm text-slate-500">Data sekolah asal calon murid.</p>
                    </div>

                    <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Asal Sekolah <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required
                                class="{{ $inputClass }}" placeholder="Nama sekolah asal">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">NPSN Sekolah Asal <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="npsn_sekolah_asal" value="{{ old('npsn_sekolah_asal') }}"
                                required class="{{ $inputClass }}" placeholder="Masukkan NPSN Sekolah">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Tahun Lulus <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus') }}" min="2000"
                                required max="{{ date('Y') + 1 }}" class="{{ $inputClass }}"
                                placeholder="Contoh: {{ date('Y') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nomor Ijazah / SKL <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nomor_ijazah_skl" value="{{ old('nomor_ijazah_skl') }}" required
                                class="{{ $inputClass }}" placeholder="Masukkan Nomor Ijazah/SKL">
                        </div>
                    </div>
                </div>

                {{-- DATA WALI --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">4. Data Wali</h3>
                        <p class="mt-1 text-sm text-slate-500">Data orang tua atau wali calon murid.</p>
                    </div>

                    <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nama Wali <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_wali" value="{{ old('nama_wali') }}" required
                                class="{{ $inputClass }}" placeholder="Nama orang tua/wali">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Status Wali <span
                                    class="text-red-500">*</span></label>
                            <select name="status_wali" required class="{{ $inputClass }}">
                                <option value="">Pilih status wali</option>
                                <option value="Ayah" {{ old('status_wali') == 'Ayah' ? 'selected' : '' }}>Ayah</option>
                                <option value="Ibu" {{ old('status_wali') == 'Ibu' ? 'selected' : '' }}>Ibu</option>
                                <option value="Wali" {{ old('status_wali') == 'Wali' ? 'selected' : '' }}>Wali</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nomor HP Wali <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nomor_hp_wali" value="{{ old('nomor_hp_wali') }}" required
                                class="{{ $inputClass }}" placeholder="Contoh: 08xxxxxxxxxx">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nomor WA Aktif <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" required
                                class="{{ $inputClass }}" placeholder="Nomor yang bisa dihubungi">
                        </div>
                    </div>
                </div>

                {{-- UPLOAD DOKUMEN --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900">5. Upload Dokumen</h3>
                        <p class="mt-1 text-sm text-slate-500">Format file: JPG, JPEG, PNG, PDF. Maksimal 5 MB.</p>
                    </div>

                    <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Upload Foto KK <span
                                    class="text-red-500">*</span></label>
                            <input type="file" name="foto_kk" required
                                class="{{ $fileClass }} file:bg-emerald-600 hover:file:bg-emerald-700">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Upload Foto Diri 3x4 <span
                                    class="text-red-500">*</span></label>
                            <input type="file" name="foto_diri" required
                                class="{{ $fileClass }} file:bg-emerald-600 hover:file:bg-emerald-700">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Upload Akta Lahir <span
                                    class="text-red-500">*</span></label>
                            <input type="file" name="akta_lahir" required
                                class="{{ $fileClass }} file:bg-emerald-600 hover:file:bg-emerald-700">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Upload Ijazah / SKL <span
                                    class="text-red-500">*</span></label>
                            <input type="file" name="ijazah_skl" required
                                class="{{ $fileClass }} file:bg-emerald-600 hover:file:bg-emerald-700">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Upload KIP / PKH</label>
                            <input type="file" name="kip_pkh"
                                class="{{ $fileClass }} file:bg-slate-700 hover:file:bg-slate-800">
                            <p class="mt-1 text-xs text-slate-500">Lewati jika belum ada.</p>
                        </div>
                    </div>
                </div>

                {{-- PERSETUJUAN --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-5 sm:p-7">
                    <label
                        class="flex items-start gap-3 cursor-pointer rounded-2xl bg-slate-50 border border-slate-200 p-4">
                        <input type="checkbox" name="persetujuan" value="1" required
                            class="mt-1 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-sm sm:text-base text-slate-700">
                            Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan.
                        </span>
                    </label>

                    <div class="mt-7 flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('home') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Simpan / Daftar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    </form>
    </div>
    </section>

    {{-- SCRIPT UNTUK CUSTOM VALIDASI REQUIRED --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Ambil semua elemen form yang wajib diisi (required)
            const requiredElements = document.querySelectorAll(
                'input[required], select[required], textarea[required]');

            requiredElements.forEach(element => {
                // Ubah pesan saat data kosong dan disubmit
                element.addEventListener('invalid', function() {
                    this.setCustomValidity('Data belum diisi.');
                });

                // Hilangkan pesan error saat user mulai mengetik/memilih
                element.addEventListener('input', function() {
                    this.setCustomValidity('');
                });

                // Tambahan khusus untuk select, checkbox, dan input file
                element.addEventListener('change', function() {
                    this.setCustomValidity('');
                });
            });
        });
    </script>
@endsection
