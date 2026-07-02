@extends('layouts.public')

@section('content')
    <section class="min-h-[70vh] bg-gradient-to-br from-emerald-50 via-white to-sky-50">
        <div class="max-w-3xl mx-auto px-4 py-12 sm:py-20">
            <div class="rounded-[2rem] bg-white border border-slate-200 shadow-xl p-6 sm:p-10 text-center">
                <div class="mx-auto w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center">
                    <span class="text-4xl">✓</span>
                </div>

                <h2 class="mt-6 text-3xl sm:text-4xl font-black text-slate-950">
                    Pendaftaran Berhasil
                </h2>

                <p class="mt-3 text-slate-600">
                    Data pendaftaran berhasil disimpan. Silakan simpan nomor pendaftaran berikut.
                </p>

                <div class="mt-8 rounded-3xl bg-slate-50 border border-dashed border-slate-300 p-6">
                    <p class="text-sm font-bold text-slate-500">Nomor Pendaftaran</p>
                    <p class="mt-2 text-2xl sm:text-4xl font-black text-emerald-700 break-words">
                        {{ $pendaftar->nomor_pendaftaran }}
                    </p>
                </div>

                <div class="mt-6 text-left rounded-3xl border border-slate-200 p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="font-bold text-slate-500">Nama Lengkap</p>
                            <p class="mt-1 text-slate-900 font-semibold">{{ $pendaftar->nama_lengkap }}</p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">NIK</p>
                            <p class="mt-1 text-slate-900 font-semibold">{{ $pendaftar->nik }}</p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">Status Verifikasi</p>
                            <p class="mt-1 text-amber-700 font-semibold">{{ $pendaftar->status_verifikasi }}</p>
                        </div>

                        <div>
                            <p class="font-bold text-slate-500">Tanggal Daftar</p>
                            <p class="mt-1 text-slate-900 font-semibold">{{ $pendaftar->created_at->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('home') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                        Kembali ke Beranda
                    </a>

                    <a href="{{ route('cek-status') }}"
                        class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                        Cek Status
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
