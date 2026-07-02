@extends('layouts.public')

@section('content')
    @php
        $slides = [
            [
                'image' => asset('images/sekolah/slide-1.jpg'),
                'badge' => 'SPMB Tahun Ajaran 2026/2027',
                'title' => 'Pendaftaran Siswa Baru Lebih Mudah dan Terarah',
                'desc' =>
                    'Daftar tanpa login, isi formulir, upload dokumen persyaratan, lalu simpan nomor pendaftaran untuk cek status verifikasi dan pengumuman.',
            ],
            [
                'image' => asset('images/sekolah/slide-2.jpg'),
                'badge' => 'Madrasah Aliyah Raudlah Najiyah',
                'title' => 'Sekolah Islami dengan Lingkungan Belajar yang Nyaman',
                'desc' =>
                    'Membangun generasi berilmu, berakhlak, dan siap menghadapi masa depan bersama pendidikan yang terarah.',
            ],
            [
                'image' => asset('images/sekolah/slide-3.jpg'),
                'badge' => 'Lengkong Bragung Guluk-Guluk Sumenep',
                'title' => 'Ayo Bergabung Bersama SPMB Online Marana',
                'desc' =>
                    'Pantau pendaftaran, cek status, dan lihat hasil pengumuman secara mudah melalui sistem online yang responsif.',
            ],
        ];
    @endphp

    <section class="relative overflow-hidden">

        {{-- Background hijau dari gambar kamu --}}
        <div class="absolute inset-0 -z-20 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('images/bg-public.jpg') }}');">
        </div>

        {{-- Overlay supaya konten tetap jelas --}}
        <div class="absolute inset-0 -z-10 bg-white/25"></div>

        {{-- HERO SLIDER --}}
        <div class="mx-auto max-w-7xl px-3 pt-4 sm:px-4 md:pt-7">
            <div
                class="relative overflow-hidden rounded-[1.8rem] border border-emerald-100 bg-white/60 shadow-2xl backdrop-blur-sm">
                <div id="hero-slider" class="relative h-[230px] sm:h-[320px] lg:h-[460px]">

                    @foreach ($slides as $index => $slide)
                        <div class="hero-slide absolute inset-0 transition-opacity duration-700 {{ $index === 0 ? 'z-10 opacity-100' : 'z-0 opacity-0' }}"
                            style="background-image: url('{{ $slide['image'] }}'); background-size: cover; background-position: center;">

                            <div
                                class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-900/50 to-emerald-700/15">
                            </div>

                            <div class="relative z-20 flex h-full items-center">
                                <div class="w-full max-w-3xl px-5 sm:px-8 md:px-10">
                                    <span
                                        class="inline-flex rounded-full bg-emerald-500/95 px-3 py-1 text-[10px] font-bold text-white shadow sm:text-xs">
                                        {{ $slide['badge'] }}
                                    </span>

                                    <h2
                                        class="mt-3 text-2xl font-black leading-tight text-white drop-shadow sm:text-3xl lg:text-5xl">
                                        {{ $slide['title'] }}
                                    </h2>

                                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-100 sm:text-base">
                                        {{ $slide['desc'] }}
                                    </p>

                                    <div class="mt-5 flex gap-3">
                                        <a href="{{ route('pendaftaran.create') }}"
                                            class="inline-flex flex-1 justify-center rounded-xl bg-emerald-500 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-emerald-600/30 transition hover:bg-emerald-600 sm:flex-none sm:px-5 sm:text-sm">
                                            Mulai Daftar
                                        </a>

                                        <a href="{{ route('cek-status') }}"
                                            class="inline-flex flex-1 justify-center rounded-xl bg-white/95 px-4 py-3 text-xs font-bold text-slate-700 shadow transition hover:bg-white sm:flex-none sm:px-5 sm:text-sm">
                                            Cek Status
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Prev --}}
                    <button type="button" id="prevSlide"
                        class="absolute left-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow hover:bg-white md:h-9 md:w-9">
                        &#10094;
                    </button>

                    {{-- Next --}}
                    <button type="button" id="nextSlide"
                        class="absolute right-3 top-1/2 z-30 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow hover:bg-white md:h-9 md:w-9">
                        &#10095;
                    </button>

                    {{-- Dots --}}
                    <div class="absolute bottom-4 left-1/2 z-30 flex -translate-x-1/2 items-center gap-2">
                        @foreach ($slides as $index => $slide)
                            <button type="button"
                                class="slider-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-8 bg-emerald-400' : 'w-2.5 bg-white/70' }}"
                                data-index="{{ $index }}">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- STATISTIK + ALUR --}}
        <div class="mx-auto max-w-7xl px-3 pt-4 sm:px-4 md:pt-6">
            <div
                class="rounded-2xl border border-emerald-100 bg-white/90 p-4 shadow-xl backdrop-blur-sm md:rounded-[2rem] md:p-6">

                {{-- Statistik --}}
                <div class="grid grid-cols-2 gap-3 md:gap-4">
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 md:rounded-3xl md:p-6">
                        <p class="text-[11px] font-semibold text-slate-500 md:text-sm">Total Pendaftar</p>
                        <p class="mt-2 text-2xl font-black text-emerald-700 md:mt-3 md:text-4xl">
                            {{ $totalPendaftar ?? 0 }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4 md:rounded-3xl md:p-6">
                        <p class="text-[11px] font-semibold text-slate-500 md:text-sm">Terverifikasi</p>
                        <p class="mt-2 text-2xl font-black text-sky-700 md:mt-3 md:text-4xl">
                            {{ $terverifikasi ?? 0 }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4 md:rounded-3xl md:p-6">
                        <p class="text-[11px] font-semibold text-slate-500 md:text-sm">Belum Dicek</p>
                        <p class="mt-2 text-2xl font-black text-amber-700 md:mt-3 md:text-4xl">
                            {{ $belumDicek ?? 0 }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4 md:rounded-3xl md:p-6">
                        <p class="text-[11px] font-semibold text-slate-500 md:text-sm">Lulus Seleksi</p>
                        <p class="mt-2 text-2xl font-black text-violet-700 md:mt-3 md:text-4xl">
                            {{ $lulusSeleksi ?? 0 }}
                        </p>
                    </div>
                </div>

                {{-- Alur --}}
                <div
                    class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white/80 p-4 md:mt-6 md:rounded-3xl md:p-6">
                    <p class="text-sm font-black text-slate-900 md:text-base">Alur Pendaftaran</p>

                    <div class="mt-3 space-y-2.5 text-xs text-slate-600 md:mt-4 md:space-y-3 md:text-sm">
                        <div class="flex items-start gap-2.5 md:gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white md:h-7 md:w-7 md:text-xs">
                                1
                            </span>
                            <p>Isi data identitas calon siswa.</p>
                        </div>

                        <div class="flex items-start gap-2.5 md:gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white md:h-7 md:w-7 md:text-xs">
                                2
                            </span>
                            <p>Upload dokumen persyaratan.</p>
                        </div>

                        <div class="flex items-start gap-2.5 md:gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white md:h-7 md:w-7 md:text-xs">
                                3
                            </span>
                            <p>Simpan nomor pendaftaran.</p>
                        </div>

                        <div class="flex items-start gap-2.5 md:gap-3">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[10px] font-bold text-white md:h-7 md:w-7 md:text-xs">
                                4
                            </span>
                            <p>Cek status dan pengumuman secara online.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FEATURE CARDS --}}
        <div class="mx-auto max-w-7xl px-3 pt-4 pb-8 sm:px-4 md:pt-6 md:pb-14">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-3 md:gap-6">

                <div
                    class="rounded-2xl border border-emerald-100 bg-white/90 p-4 shadow-sm backdrop-blur-sm md:rounded-3xl md:p-7">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            🔐
                        </div>

                        <div>
                            <h3 class="text-base font-black text-slate-900 md:text-xl">Tanpa Login</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 md:mt-3 md:text-base">
                                Pendaftar cukup mengisi formulir dan menyimpan nomor pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-sky-100 bg-white/90 p-4 shadow-sm backdrop-blur-sm md:rounded-3xl md:p-7">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-xl text-sky-700">
                            📁
                        </div>

                        <div>
                            <h3 class="text-base font-black text-slate-900 md:text-xl">Upload Berkas</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 md:mt-3 md:text-base">
                                KK, foto 3x4, akta lahir, ijazah/SKL, dan KIP/PKH jika ada.
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-violet-100 bg-white/90 p-4 shadow-sm backdrop-blur-sm md:rounded-3xl md:p-7">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-xl text-violet-700">
                            🔎
                        </div>

                        <div>
                            <h3 class="text-base font-black text-slate-900 md:text-xl">Cek Status</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 md:mt-3 md:text-base">
                                Status verifikasi dan hasil seleksi dapat dicek melalui website.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SCRIPT SLIDER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');

            let current = 0;
            let interval = null;

            function showSlide(index) {
                slides.forEach((slide, i) => {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0');

                    dots[i].classList.remove('w-8', 'bg-emerald-400');
                    dots[i].classList.add('w-2.5', 'bg-white/70');
                });

                slides[index].classList.remove('opacity-0', 'z-0');
                slides[index].classList.add('opacity-100', 'z-10');

                dots[index].classList.remove('w-2.5', 'bg-white/70');
                dots[index].classList.add('w-8', 'bg-emerald-400');

                current = index;
            }

            function nextSlide() {
                let next = current + 1;
                if (next >= slides.length) {
                    next = 0;
                }
                showSlide(next);
            }

            function prevSlide() {
                let prev = current - 1;
                if (prev < 0) {
                    prev = slides.length - 1;
                }
                showSlide(prev);
            }

            function startAutoSlide() {
                interval = setInterval(nextSlide, 4000);
            }

            function resetAutoSlide() {
                clearInterval(interval);
                startAutoSlide();
            }

            nextBtn.addEventListener('click', function() {
                nextSlide();
                resetAutoSlide();
            });

            prevBtn.addEventListener('click', function() {
                prevSlide();
                resetAutoSlide();
            });

            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    showSlide(index);
                    resetAutoSlide();
                });
            });

            showSlide(0);
            startAutoSlide();
        });
    </script>
@endsection
