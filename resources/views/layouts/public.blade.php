<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SPMB Online Marana' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="public-compact min-h-screen bg-slate-50 text-slate-800 pb-16 md:pb-0">

    {{-- Header Public --}}
    <header
        class="sticky top-0 z-50 border-b border-emerald-200 bg-gradient-to-r from-emerald-100 via-green-50 to-lime-100 shadow-sm backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-3 py-2.5 sm:px-4 md:py-4">

            {{-- Brand + Menu Admin --}}
            <div class="flex min-w-0 items-center gap-2.5 md:gap-4">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 md:gap-3">
                    <div
                        class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-sm md:h-12 md:w-12 md:rounded-2xl">
                        <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah"
                            class="h-full w-full object-contain">
                    </div>

                    <div class="mt-1 min-w-0">
                        <h1 class="truncate text-[12px] font-black leading-tight text-slate-900 sm:text-sm md:text-lg">
                            SPMB MA. RAUDLAH NAJIYAH
                        </h1>
                        <p class="truncate text-[10px] leading-tight text-slate-600 md:text-xs">
                            Lengkong Bragung Guluk-Guluk Sumenep
                        </p>
                    </div>
                </a>

                {{-- Tombol garis tiga: menu admin --}}
                <details class="relative mt-1">
                    <summary
                        class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-xl border border-emerald-200 bg-white/80 text-slate-700 shadow-sm transition hover:bg-emerald-50 md:h-10 md:w-10">
                        <span class="text-lg leading-none">☰</span>
                    </summary>

                    <div
                        class="absolute right-0 top-11 z-[9999] w-40 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-2xl md:top-12">
                        <a href="{{ route('admin.login') }}"
                            class="block px-4 py-3 text-xs font-black text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 md:text-sm">
                            🔐 Admin
                        </a>
                    </div>
                </details>
            </div>

            {{-- Desktop Nav --}}
            <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-emerald-700' : 'hover:text-emerald-600' }}">
                    Beranda
                </a>

                <a href="{{ route('pendaftaran.create') }}"
                    class="{{ request()->routeIs('pendaftaran.*') ? 'text-emerald-700' : 'hover:text-emerald-600' }}">
                    Daftar
                </a>

                <a href="{{ route('cek-status') }}"
                    class="{{ request()->routeIs('cek-status') ? 'text-emerald-700' : 'hover:text-emerald-600' }}">
                    Cek Status
                </a>

                <a href="{{ route('pengumuman') }}"
                    class="{{ request()->routeIs('pengumuman') ? 'text-emerald-700' : 'hover:text-emerald-600' }}">
                    Pengumuman
                </a>
            </nav>

            {{-- CTA Desktop --}}
            <a href="{{ route('pendaftaran.create') }}"
                class="hidden rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 sm:inline-flex md:rounded-2xl md:px-5 md:py-2.5 md:text-sm">
                Daftar Sekarang
            </a>
        </div>
    </header>

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-8 border-t border-emerald-100 bg-white md:mt-14">
        <div class="mx-auto max-w-7xl px-4 py-4 text-center text-xs text-slate-500 md:py-6 md:text-sm">
            &copy; {{ date('Y') }} SPMB Marana. Semua hak dilindungi.
        </div>
    </footer>

    {{-- Mobile Bottom Navigation --}}
    <nav class="fixed bottom-0 left-0 right-0 z-[9999] md:hidden">
        <div class="mx-3 mb-2 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-2xl">
            <div class="grid grid-cols-4">

                <a href="{{ route('home') }}"
                    class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('home') ? 'text-emerald-700' : 'text-slate-500' }}">
                    <span class="text-base leading-none">🏠</span>
                    <span>Beranda</span>
                </a>

                <a href="{{ route('pendaftaran.create') }}"
                    class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('pendaftaran.*') ? 'text-emerald-700' : 'text-slate-500' }}">
                    <span class="text-base leading-none">📝</span>
                    <span>Daftar</span>
                </a>

                <a href="{{ route('cek-status') }}"
                    class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('cek-status') ? 'text-emerald-700' : 'text-slate-500' }}">
                    <span class="text-base leading-none">🔎</span>
                    <span>Status</span>
                </a>

                <a href="{{ route('pengumuman') }}"
                    class="flex flex-col items-center justify-center gap-0.5 py-2 text-[10px] font-bold {{ request()->routeIs('pengumuman') ? 'text-emerald-700' : 'text-slate-500' }}">
                    <span class="text-base leading-none">📢</span>
                    <span>Info</span>
                </a>

            </div>
        </div>
    </nav>

</body>

</html>
