@extends('layouts.admin')

@section('content')
    @php
        $inputClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
        $fileClass =
            'mt-2 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-3 text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white file:bg-emerald-600 hover:file:bg-emerald-700';
    @endphp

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

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-2xl font-black text-slate-950">Kelola Heregistrasi</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $pendaftar->nama_lengkap }} — {{ $pendaftar->nomor_pendaftaran }}
                </p>
            </div>

            <a href="{{ route('admin.heregistrasi.index') }}"
                class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h4 class="font-black text-slate-900">Form Heregistrasi</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Atur status heregistrasi dan upload bukti pembayaran jika ada.
                    </p>
                </div>

                <form action="{{ route('admin.heregistrasi.update', $pendaftar) }}" method="POST"
                    enctype="multipart/form-data" class="p-5 sm:p-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Heregistrasi</label>
                        <select name="status_heregistrasi" class="{{ $inputClass }}" required>
                            @foreach (['Belum Heregistrasi', 'Menunggu Pembayaran', 'Berkas Kurang', 'Sudah Heregistrasi', 'Selesai'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status_heregistrasi', $pendaftar->heregistrasi->status_heregistrasi ?? 'Belum Heregistrasi') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Tanggal Heregistrasi</label>
                        <input type="date" name="tanggal_heregistrasi"
                            value="{{ old('tanggal_heregistrasi', $pendaftar->heregistrasi->tanggal_heregistrasi ?? '') }}"
                            class="{{ $inputClass }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="{{ $fileClass }}">
                        <p class="mt-1 text-xs text-slate-500">Format JPG, JPEG, PNG, PDF. Maksimal 5 MB.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Catatan Heregistrasi</label>
                        <textarea name="catatan" rows="5" class="{{ $inputClass }}"
                            placeholder="Contoh: Bukti pembayaran sudah diterima.">{{ old('catatan', $pendaftar->heregistrasi->catatan ?? '') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('admin.heregistrasi.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Simpan Heregistrasi
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-5 border-b border-slate-200 bg-slate-50">
                        <h4 class="font-black text-slate-900">Ringkasan Peserta</h4>
                    </div>

                    <div class="p-5 space-y-4 text-sm">
                        <div>
                            <p class="font-bold text-slate-500">Nama</p>
                            <p class="font-bold text-slate-900">{{ $pendaftar->nama_lengkap }}</p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">Gender</p>
                            <p class="font-bold text-slate-900">{{ $pendaftar->jenis_kelamin }}</p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">Nilai Akhir</p>
                            <p class="text-2xl font-black text-emerald-700">
                                {{ $pendaftar->nilaiSeleksi ? number_format($pendaftar->nilaiSeleksi->nilai_akhir, 2) : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">Status Seleksi</p>
                            <p
                                class="mt-1 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                {{ $pendaftar->status_seleksi }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-5 border-b border-slate-200 bg-slate-50">
                        <h4 class="font-black text-slate-900">Bukti Pembayaran</h4>
                    </div>

                    <div class="p-5">
                        @if ($pendaftar->heregistrasi && $pendaftar->heregistrasi->bukti_pembayaran)
                            <a href="{{ asset('storage/' . $pendaftar->heregistrasi->bukti_pembayaran) }}" target="_blank"
                                class="inline-flex justify-center rounded-2xl bg-sky-600 px-6 py-3 font-bold text-white hover:bg-sky-700">
                                Lihat Bukti
                            </a>
                        @else
                            <p class="text-sm text-slate-500">Belum ada bukti pembayaran.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
