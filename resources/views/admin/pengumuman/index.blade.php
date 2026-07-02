@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-700 font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-3xl border border-red-200 bg-red-50 p-5 text-red-700">
                <p class="font-bold mb-2">Ada kesalahan:</p>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-xl font-black text-slate-900">Pengumuman Hasil Seleksi</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Atur pengumuman publik dan cetak PDF berdasarkan gender.
                </p>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Tuntas</p>
                    <p class="mt-2 text-4xl font-black text-emerald-700">{{ $totalLulus }}</p>
                </div>

                <div class="rounded-3xl bg-red-50 border border-red-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Pembinaan</p>
                    <p class="mt-2 text-4xl font-black text-red-700">{{ $totalPembinaan }}</p>
                </div>

                <div class="rounded-3xl bg-sky-50 border border-sky-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Laki-laki</p>
                    <p class="mt-2 text-4xl font-black text-sky-700">{{ $lakiLakiCount }}</p>
                </div>

                <div class="rounded-3xl bg-pink-50 border border-pink-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Perempuan</p>
                    <p class="mt-2 text-4xl font-black text-pink-700">{{ $perempuanCount }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Pengaturan Pengumuman</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Nama ini akan muncul di bagian tanda tangan PDF.
                    </p>
                </div>

                <form action="{{ route('admin.pengumuman.update') }}" method="POST" class="p-5 sm:p-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Nama Panitia Penandatangan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_penandatangan"
                            value="{{ old('nama_penandatangan', $setting->nama_penandatangan) }}"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Contoh: K. Rosifi Bukhari">
                    </div>

                    <label
                        class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 p-4 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1"
                            {{ $setting->is_published ? 'checked' : '' }}
                            class="mt-1 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>
                            <span class="block font-bold text-slate-800">Publish pengumuman ke halaman publik</span>
                            <span class="block mt-1 text-sm text-slate-500">
                                Jika dicentang, hasil seleksi akan tampil di halaman /pengumuman.
                            </span>
                        </span>
                    </label>

                    <button type="submit"
                        class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                        Simpan Pengaturan
                    </button>
                </form>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Cetak PDF</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Cetak hasil seleksi berdasarkan gender.
                    </p>
                </div>

                <div class="p-5 sm:p-7 space-y-4">
                    @if (!$setting->nama_penandatangan)
                        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-700">
                            Isi nama panitia penandatangan terlebih dahulu sebelum mencetak PDF.
                        </div>
                    @endif

                    <a href="{{ route('admin.pengumuman.cetak', 'laki-laki') }}" target="_blank"
                        class="flex justify-center rounded-2xl bg-sky-600 px-6 py-3 font-bold text-white hover:bg-sky-700">
                        Cetak PDF Laki-laki
                    </a>

                    <a href="{{ route('admin.pengumuman.cetak', 'perempuan') }}" target="_blank"
                        class="flex justify-center rounded-2xl bg-pink-600 px-6 py-3 font-bold text-white hover:bg-pink-700">
                        Cetak PDF Perempuan
                    </a>

                    <a href="{{ route('pengumuman') }}" target="_blank"
                        class="flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                        Lihat Halaman Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
