@extends('layouts.public')

@section('content')
    @php
        $inputClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
    @endphp

    <section class="min-h-[70vh] bg-gradient-to-br from-emerald-50 via-white to-sky-50">
        <div class="max-w-5xl mx-auto px-4 py-10 sm:py-14">
            <div class="mb-8">
                <span
                    class="inline-flex rounded-full bg-emerald-100 px-4 py-2 text-xs sm:text-sm font-bold text-emerald-700">
                    Cek Status
                </span>

                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">
                    Cek Status Pendaftaran SPMB
                </h2>

                <p class="mt-3 text-sm sm:text-base text-slate-600 max-w-2xl">
                    Masukkan nomor pendaftaran dan tanggal lahir untuk melihat status pendaftaran.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-red-200 bg-red-50 p-5 text-red-700">
                    <p class="font-bold mb-2">Data tidak sesuai:</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                <div class="lg:col-span-2">
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                        <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                            <h3 class="text-lg sm:text-xl font-black text-slate-900">Form Cek Status</h3>
                            <p class="mt-1 text-sm text-slate-500">Gunakan data yang muncul setelah pendaftaran berhasil.
                            </p>
                        </div>

                        <form action="{{ route('cek-status.proses') }}" method="POST" class="p-5 sm:p-7 space-y-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-bold text-slate-700">
                                    Nomor Pendaftaran <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nomor_pendaftaran"
                                    value="{{ old('nomor_pendaftaran', $pendaftar->nomor_pendaftaran ?? '') }}" required
                                    class="{{ $inputClass }}" placeholder="Contoh: SPMB-2026-0001">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">
                                    Tanggal Lahir <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                    class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            </div>

                            <button type="submit"
                                class="w-full inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                                Cek Status
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    @isset($pendaftar)
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                            <div class="border-b border-slate-200 bg-slate-50 px-5 sm:px-7 py-5">
                                <h3 class="text-lg sm:text-xl font-black text-slate-900">Hasil Cek Status</h3>
                                <p class="mt-1 text-sm text-slate-500">Berikut informasi pendaftaran calon murid.</p>
                            </div>

                            <div class="p-5 sm:p-7">
                                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                                    <p class="text-sm font-bold text-slate-500">Nomor Pendaftaran</p>
                                    <p class="mt-2 text-2xl sm:text-4xl font-black text-emerald-700 break-words">
                                        {{ $pendaftar->nomor_pendaftaran }}
                                    </p>
                                </div>

                                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Nama Lengkap</p>
                                        <p class="mt-1 font-bold text-slate-900">{{ $pendaftar->nama_lengkap }}</p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">NIK</p>
                                        <p class="mt-1 font-bold text-slate-900">{{ $pendaftar->nik }}</p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Asal Sekolah</p>
                                        <p class="mt-1 font-bold text-slate-900">
                                            {{ $pendaftar->pendidikanAsal->asal_sekolah ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Asal Zonasi</p>
                                        <p class="mt-1 font-bold text-slate-900">
                                            {{ $pendaftar->status_zonasi ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Status Verifikasi</p>

                                        @if ($pendaftar->status_verifikasi === 'Lengkap')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-700">
                                                {{ $pendaftar->status_verifikasi }}
                                            </p>
                                        @elseif ($pendaftar->status_verifikasi === 'Perlu Revisi')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-700">
                                                {{ $pendaftar->status_verifikasi }}
                                            </p>
                                        @elseif ($pendaftar->status_verifikasi === 'Ditolak')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-red-700">
                                                {{ $pendaftar->status_verifikasi }}
                                            </p>
                                        @else
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-bold text-slate-700">
                                                {{ $pendaftar->status_verifikasi }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Status Seleksi</p>

                                        @if ($pendaftar->status_seleksi === 'Lulus')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-700">
                                                Tuntas
                                            </p>
                                        @elseif ($pendaftar->status_seleksi === 'Tes Ulang' || $pendaftar->status_seleksi === 'Cadangan')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-700">
                                                {{ $pendaftar->status_seleksi }}
                                            </p>
                                        @elseif ($pendaftar->status_seleksi === 'Tidak Lulus (Pembinaan)')
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-bold text-red-700">
                                                Tidak Tuntas (Pembinaan)
                                            </p>
                                        @else
                                            <p
                                                class="mt-1 inline-flex rounded-full bg-sky-100 px-3 py-1 text-sm font-bold text-sky-700">
                                                {{ $pendaftar->status_seleksi }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Tanggal Daftar</p>
                                        <p class="mt-1 font-bold text-slate-900">
                                            {{ $pendaftar->created_at->format('d-m-Y H:i') }}
                                        </p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <p class="text-sm font-bold text-slate-500">Nomor HP/WA</p>
                                        <p class="mt-1 font-bold text-slate-900">
                                            {{ $pendaftar->nomor_hp }}
                                        </p>
                                    </div>
                                </div>

                                @if ($pendaftar->dokumen && $pendaftar->dokumen->catatan_verifikasi)
                                    <div class="mt-6 rounded-3xl border border-amber-200 bg-amber-50 p-5">
                                        <p class="font-black text-amber-800">Catatan Verifikasi</p>
                                        <p class="mt-2 text-sm text-amber-700 leading-relaxed">
                                            {{ $pendaftar->dokumen->catatan_verifikasi }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-7">
                            <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                                <div
                                    class="mx-auto w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-3xl">
                                    🔎
                                </div>

                                <h3 class="mt-5 text-xl font-black text-slate-900">
                                    Belum Ada Data Ditampilkan
                                </h3>

                                <p class="mt-2 text-sm text-slate-600">
                                    Silakan masukkan nomor pendaftaran dan tanggal lahir untuk melihat status.
                                </p>
                            </div>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </section>
@endsection
