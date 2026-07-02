<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin SPMB Marana' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-mobile bg-slate-100 text-slate-800 pb-20 lg:pb-0">

    <div class="min-h-screen flex">
        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex lg:w-72 bg-slate-950 text-white flex-col">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-full bg-white p-1 flex items-center justify-center shadow-sm overflow-hidden">
                        <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah"
                            class="w-full h-full object-contain">
                    </div>

                    <div>
                        <h1 class="font-black text-lg">Admin SPMB</h1>
                        <p class="text-xs text-slate-400">Marana Panel</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-2">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.pendaftar.index') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.pendaftar.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Data Pendaftar
                    </a>

                    <a href="{{ route('admin.verifikasi.index') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.verifikasi.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Verifikasi Berkas
                    </a>

                    <a href="{{ route('admin.seleksi.index') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.seleksi.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Seleksi Peserta
                    </a>

                    <a href="{{ route('admin.pengumuman.index') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.pengumuman.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Pengumuman
                    </a>

                    <a href="{{ route('admin.heregistrasi.index') }}"
                        class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.heregistrasi.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                        Heregistrasi
                    </a>
                @endif

                <a href="{{ route('admin.taaruf.index') }}"
                    class="flex items-center rounded-2xl px-4 py-3 font-bold {{ request()->routeIs('admin.taaruf.*') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">
                    Ta’aruf
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-2xl bg-red-600 px-4 py-3 font-bold text-white hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">
            <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
                <div class="px-3 sm:px-6 lg:px-8 py-2.5 sm:py-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-2xl font-black text-slate-950 leading-tight truncate">
                            {{ $pageTitle ?? 'Dashboard' }}
                        </h2>

                        <p class="text-[11px] sm:text-sm text-slate-500 leading-snug">
                            Panel pengelolaan Sistem Penerimaan Murid Baru
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <div class="hidden sm:block text-right">
                            <p class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>

                        <form action="{{ route('admin.logout') }}" method="POST" class="lg:hidden">
                            @csrf
                            <button type="submit"
                                class="rounded-xl bg-red-600 px-3 py-1.5 text-[11px] font-bold text-white">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-2.5 sm:p-5 lg:p-8">
                @yield('content')
            </main>

            <footer
                class="mt-auto px-4 sm:px-6 lg:px-8 py-3 mb-20 lg:mb-0 border-t border-slate-200 bg-white text-center text-[11px] sm:text-sm text-slate-500">
                &copy; {{ date('Y') }} Moh. Agus Sugiyono
            </footer>
        </div>
    </div>

    {{-- Mobile Bottom Navigation --}}
    <nav class="fixed bottom-0 left-0 right-0 z-[9999] lg:hidden">
        <div class="relative mx-auto w-full max-w-md px-2 pb-2">

            {{-- Tombol Tengah: Dashboard / Beranda --}}
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('admin.taaruf.index') }}"
                class="absolute left-1/2 top-0 z-20 -translate-x-1/2 -translate-y-1/2">
                <div
                    class="flex h-14 w-14 items-center justify-center rounded-full border-[4px] border-white bg-emerald-600 text-white shadow-xl">
                    <div class="text-center leading-none">
                        <div class="text-base">🏠</div>
                        <div class="mt-0.5 text-[7px] font-black">
                            {{ auth()->user()->role === 'admin' ? 'DASH' : 'HOME' }}
                        </div>
                    </div>
                </div>
            </a>

            {{-- Bar Menu --}}
            <div class="rounded-t-[1.6rem] rounded-b-2xl border border-slate-200 bg-white px-4 pt-4 pb-2 shadow-xl">
                <div class="flex items-end justify-between">

                    @if (auth()->user()->role === 'admin')
                        {{-- Menu PPDB --}}
                        <details class="relative w-16">
                            <summary
                                class="flex cursor-pointer list-none flex-col items-center justify-center gap-0.5 text-[10px] font-bold {{ request()->routeIs('admin.pendaftar.*') || request()->routeIs('admin.verifikasi.*') || request()->routeIs('admin.seleksi.*') || request()->routeIs('admin.pengumuman.*') || request()->routeIs('admin.heregistrasi.*') ? 'text-emerald-700' : 'text-slate-600' }}">
                                <div
                                    class="flex h-8 w-8 items-center justify-center rounded-xl {{ request()->routeIs('admin.pendaftar.*') || request()->routeIs('admin.verifikasi.*') || request()->routeIs('admin.seleksi.*') || request()->routeIs('admin.pengumuman.*') || request()->routeIs('admin.heregistrasi.*') ? 'bg-emerald-100' : 'bg-slate-50' }}">
                                    <span class="text-base leading-none">📋</span>
                                </div>
                                <span>PPDB</span>
                            </summary>

                            {{-- Pakai fixed supaya dropdown selalu muncul ke atas --}}
                            <div
                                class="fixed bottom-20 left-3 z-[10000] w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                                <a href="{{ route('admin.pendaftar.index') }}"
                                    class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    👥 Data Pendaftar
                                </a>

                                <a href="{{ route('admin.verifikasi.index') }}"
                                    class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    ✅ Verifikasi Berkas
                                </a>

                                <a href="{{ route('admin.seleksi.index') }}"
                                    class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    📝 Seleksi Peserta
                                </a>

                                <a href="{{ route('admin.pengumuman.index') }}"
                                    class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    📢 Pengumuman
                                </a>

                                <a href="{{ route('admin.heregistrasi.index') }}"
                                    class="block px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    💳 Heregistrasi
                                </a>

                                <div class="border-t border-slate-100"></div>

                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full px-4 py-2.5 text-left text-xs font-bold text-red-600 hover:bg-red-50">
                                        🚪 Logout
                                    </button>
                                </form>
                            </div>
                        </details>

                        {{-- Spacer tengah untuk tombol dashboard --}}
                        <div class="w-16"></div>

                        {{-- Menu Ta'aruf langsung ke halaman Ta'aruf --}}
                        <a href="{{ route('admin.taaruf.index') }}"
                            class="flex w-16 flex-col items-center justify-center gap-0.5 text-[10px] font-bold {{ request()->routeIs('admin.taaruf.*') ? 'text-emerald-700' : 'text-slate-600' }}">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl {{ request()->routeIs('admin.taaruf.*') ? 'bg-emerald-100' : 'bg-slate-50' }}">
                                <span class="text-base leading-none">⭐</span>
                            </div>
                            <span>Ta’aruf</span>
                        </a>
                    @else
                        {{-- Panitia: Ta'aruf --}}
                        <a href="{{ route('admin.taaruf.index') }}"
                            class="flex w-16 flex-col items-center justify-center gap-0.5 text-[10px] font-bold {{ request()->routeIs('admin.taaruf.*') ? 'text-emerald-700' : 'text-slate-600' }}">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl {{ request()->routeIs('admin.taaruf.*') ? 'bg-emerald-100' : 'bg-slate-50' }}">
                                <span class="text-base leading-none">⭐</span>
                            </div>
                            <span>Ta’aruf</span>
                        </a>

                        {{-- Spacer tengah untuk tombol Home --}}
                        <div class="w-16"></div>

                        {{-- Panitia: Logout --}}
                        <form action="{{ route('admin.logout') }}" method="POST" class="w-16">
                            @csrf
                            <button type="submit"
                                class="flex w-16 flex-col items-center justify-center gap-0.5 text-[10px] font-bold text-red-600">
                                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50">
                                    <span class="text-base leading-none">🚪</span>
                                </div>
                                <span>Logout</span>
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    showConfirmButton: false,
                    timer: 2200,
                    timerProgressBar: true
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: @json(session('error')),
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
            });
        </script>
    @endif

</body>

</html>
