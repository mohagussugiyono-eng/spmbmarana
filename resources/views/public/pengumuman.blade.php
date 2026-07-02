@extends('layouts.public')

@section('content')
    <section class="bg-gradient-to-br from-emerald-50 via-white to-sky-50 min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 py-10 sm:py-14">
            <div class="mb-8">
                <span
                    class="inline-flex rounded-full bg-emerald-100 px-4 py-2 text-xs sm:text-sm font-bold text-emerald-700">
                    Pengumuman
                </span>

                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-950">
                    Pengumuman Hasil Seleksi SPMB
                </h2>

                <p class="mt-3 text-sm sm:text-base text-slate-600 max-w-2xl">
                    Hasil seleksi Sistem Penerimaan Murid Baru Marana.
                </p>
            </div>

            @if (!$setting->is_published)
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8 text-center">
                    <div class="mx-auto w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center text-3xl">
                        ⏳
                    </div>

                    <h3 class="mt-5 text-2xl font-black text-slate-900">
                        Pengumuman Belum Dipublikasikan
                    </h3>

                    <p class="mt-2 text-slate-600">
                        Silakan cek kembali halaman ini setelah pengumuman resmi dibuka oleh panitia.
                    </p>
                </div>
            @else
                <div class="space-y-8">
                    {{-- Laki-laki --}}
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                            <h3 class="text-xl font-black text-slate-900">Hasil Seleksi Laki-laki</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Daftar hasil seleksi calon murid laki-laki.
                            </p>
                        </div>

                        @include('public.partials.tabel-pengumuman', ['items' => $lakiLaki])
                    </div>

                    {{-- Perempuan --}}
                    <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                            <h3 class="text-xl font-black text-slate-900">Hasil Seleksi Perempuan</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Daftar hasil seleksi calon murid perempuan.
                            </p>
                        </div>

                        @include('public.partials.tabel-pengumuman', ['items' => $perempuan])
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
