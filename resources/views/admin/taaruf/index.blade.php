@extends('layouts.admin')

@section('content')
    <div class="space-y-5">

        {{-- Container utama --}}
        <div class="relative overflow-hidden rounded-[2rem] border border-emerald-100 bg-white shadow-sm">

            {{-- Dekorasi background kanan atas --}}
            <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-emerald-100/70 blur-2xl">
            </div>
            <div class="pointer-events-none absolute right-8 top-10 hidden sm:block text-6xl opacity-20 rotate-12">
                ✈️
            </div>
            <div class="pointer-events-none absolute right-24 top-24 hidden sm:block h-2 w-2 rounded-full bg-emerald-300">
            </div>
            <div class="pointer-events-none absolute right-40 top-16 hidden sm:block h-2 w-2 rounded-full bg-emerald-300">
            </div>

            {{-- Header --}}
            <div class="relative px-5 py-5 sm:px-8 sm:py-7">
                <div class="flex items-start gap-3">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 shadow-sm">
                        <span class="text-2xl">▦</span>
                    </div>

                    <div>
                        <h3 class="text-2xl font-black tracking-tight text-emerald-950 sm:text-3xl">
                            Ta’aruf / Ospek
                        </h3>
                        <p class="mt-2 max-w-xl text-sm font-medium leading-relaxed text-slate-500 sm:text-base">
                            Pilih menu pengelolaan kegiatan ta’aruf.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Menu 2x2 --}}
            <div class="relative px-5 pb-7 sm:px-8 sm:pb-8">
                <div class="grid grid-cols-2 gap-4 sm:gap-7">

                    {{-- Kelompok --}}
                    <a href="{{ route('admin.taaruf.kelompok.index') }}"
                        class="group relative min-h-[165px] overflow-hidden rounded-[1.8rem] border border-emerald-100 bg-white p-4 shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_22px_55px_rgba(16,185,129,0.16)] sm:min-h-[260px] sm:p-8">

                        <div
                            class="pointer-events-none absolute -bottom-10 -left-10 h-32 w-32 rounded-full bg-emerald-100/80 blur-xl">
                        </div>

                        <div
                            class="relative flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-50 to-emerald-100 text-3xl shadow-sm sm:h-24 sm:w-24 sm:text-5xl">
                            👥
                        </div>

                        <div class="relative mt-5 sm:mt-10">
                            <h4 class="text-lg font-black text-emerald-800 sm:text-3xl">
                                Kelompok
                            </h4>

                            <p class="mt-2 hidden max-w-xs text-base font-medium leading-relaxed text-slate-500 sm:block">
                                Kelola data kelompok peserta ta’aruf.
                            </p>
                        </div>

                        <div
                            class="absolute bottom-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-xl font-black text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white sm:bottom-8 sm:right-8 sm:h-12 sm:w-12">
                            →
                        </div>
                    </a>

                    {{-- Penilaian --}}
                    <a href="{{ route('admin.taaruf.penilaian.index') }}"
                        class="group relative min-h-[165px] overflow-hidden rounded-[1.8rem] border border-emerald-100 bg-white p-4 shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_22px_55px_rgba(16,185,129,0.16)] sm:min-h-[260px] sm:p-8">

                        <div
                            class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-50 blur-xl">
                        </div>

                        <div
                            class="relative flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-50 to-lime-100 text-3xl shadow-sm sm:h-24 sm:w-24 sm:text-5xl">
                            📄
                        </div>

                        <div class="relative mt-5 sm:mt-10">
                            <h4 class="text-lg font-black text-emerald-800 sm:text-3xl">
                                Penilaian
                            </h4>

                            <p class="mt-2 hidden max-w-xs text-base font-medium leading-relaxed text-slate-500 sm:block">
                                Kelola penilaian kegiatan ta’aruf peserta.
                            </p>
                        </div>

                        <div
                            class="absolute bottom-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-xl font-black text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white sm:bottom-8 sm:right-8 sm:h-12 sm:w-12">
                            →
                        </div>
                    </a>

                    {{-- Rekap --}}
                    <a href="{{ route('admin.taaruf.rekap.index') }}"
                        class="group relative min-h-[165px] overflow-hidden rounded-[1.8rem] border border-emerald-100 bg-white p-4 shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_22px_55px_rgba(16,185,129,0.16)] sm:min-h-[260px] sm:p-8">

                        <div
                            class="pointer-events-none absolute -bottom-10 -left-10 h-32 w-32 rounded-full bg-lime-100/80 blur-xl">
                        </div>

                        <div
                            class="relative flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-yellow-50 to-amber-100 text-3xl shadow-sm sm:h-24 sm:w-24 sm:text-5xl">
                            🏆
                        </div>

                        <div class="relative mt-5 sm:mt-10">
                            <h4 class="text-lg font-black text-emerald-800 sm:text-3xl">
                                Rekap
                            </h4>

                            <p class="mt-2 hidden max-w-xs text-base font-medium leading-relaxed text-slate-500 sm:block">
                                Lihat rekapitulasi hasil kegiatan ta’aruf.
                            </p>
                        </div>

                        <div
                            class="absolute bottom-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-xl font-black text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white sm:bottom-8 sm:right-8 sm:h-12 sm:w-12">
                            →
                        </div>
                    </a>

                    {{-- Berkas --}}
                    <a href="{{ route('admin.taaruf.berkas.index') }}"
                        class="group relative min-h-[165px] overflow-hidden rounded-[1.8rem] border border-emerald-100 bg-white p-4 shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_22px_55px_rgba(16,185,129,0.16)] sm:min-h-[260px] sm:p-8">

                        <div class="pointer-events-none absolute right-7 top-8 hidden grid-cols-4 gap-2 opacity-40 sm:grid">
                            @for ($i = 0; $i < 16; $i++)
                                <div class="h-1.5 w-1.5 rounded-full bg-emerald-200"></div>
                            @endfor
                        </div>

                        <div
                            class="relative flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-emerald-50 to-green-100 text-3xl shadow-sm sm:h-24 sm:w-24 sm:text-5xl">
                            📁
                        </div>

                        <div class="relative mt-5 sm:mt-10">
                            <h4 class="text-lg font-black text-emerald-800 sm:text-3xl">
                                Berkas
                            </h4>

                            <p class="mt-2 hidden max-w-xs text-base font-medium leading-relaxed text-slate-500 sm:block">
                                Kelola berkas dan dokumen kegiatan ta’aruf.
                            </p>
                        </div>

                        <div
                            class="absolute bottom-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-xl font-black text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white sm:bottom-8 sm:right-8 sm:h-12 sm:w-12">
                            →
                        </div>
                    </a>

                </div>
            </div>
        </div>

    </div>
@endsection
