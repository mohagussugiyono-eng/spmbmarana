@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Rekap Ta’aruf</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Hasil penilaian peserta, juara peserta, dan kelompok terbaik.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('admin.taaruf.rekap.cetak-peserta') }}" target="_blank"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                            Cetak Semua Peserta
                        </a>

                        <a href="{{ route('admin.taaruf.rekap.cetak-juara') }}" target="_blank"
                            class="inline-flex justify-center rounded-2xl bg-amber-500 px-5 py-3 text-sm font-bold text-white hover:bg-amber-600">
                            Cetak Juara
                        </a>

                        <a href="{{ route('admin.taaruf.rekap.cetak-kelompok-terbaik') }}" target="_blank"
                            class="inline-flex justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white hover:bg-violet-700">
                            Cetak Kelompok
                        </a>

                        <a href="{{ route('admin.taaruf.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Total Peserta Dinilai</p>
                    <p class="mt-2 text-4xl font-black text-emerald-700">
                        {{ $rekapPeserta->where('jumlah_nilai', '>', 0)->count() }}
                    </p>
                </div>

                <div class="rounded-3xl bg-sky-50 border border-sky-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Total Peserta Kelompok</p>
                    <p class="mt-2 text-4xl font-black text-sky-700">
                        {{ $rekapPeserta->count() }}
                    </p>
                </div>

                <div class="rounded-3xl bg-amber-50 border border-amber-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Juara 1 Peserta</p>
                    <p class="mt-2 text-xl font-black text-amber-700 truncate">
                        {{ $juaraPeserta->first()->pendaftar->nama_lengkap ?? '-' }}
                    </p>
                </div>

                <div class="rounded-3xl bg-violet-50 border border-violet-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Kelompok Terbaik</p>
                    <p class="mt-2 text-xl font-black text-violet-700 truncate">
                        {{ $kelompokTerbaik->kelompok->nama_kelompok ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Juara Peserta --}}
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-black text-slate-900">Juara Peserta 1, 2, 3</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Diambil dari rata-rata nilai individu tertinggi. Nilai kosong tidak dihitung.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">Juara</th>
                            <th class="px-5 py-4 font-black">Nomor</th>
                            <th class="px-5 py-4 font-black">Nama</th>
                            <th class="px-5 py-4 font-black">Kelompok</th>
                            <th class="px-5 py-4 font-black">Total</th>
                            <th class="px-5 py-4 font-black">Jumlah Nilai</th>
                            <th class="px-5 py-4 font-black">Rata-rata</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($juaraPeserta as $item)
                            <tr class="{{ $loop->first ? 'bg-yellow-50' : 'hover:bg-slate-50' }}">
                                <td class="px-5 py-4 font-black text-amber-700">
                                    Juara {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">
                                    {{ $item->pendaftar->nomor_pendaftaran }}
                                </td>

                                <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                    {{ $item->pendaftar->nama_lengkap }}
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->kelompok->nama_kelompok ?? '-' }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ number_format($item->total_nilai, 2) }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $item->jumlah_nilai }}
                                </td>

                                <td class="px-5 py-4 font-black text-emerald-700">
                                    {{ number_format($item->rata_rata, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada nilai peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kelompok Terbaik --}}
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-black text-slate-900">Peringkat Kelompok</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Diambil dari nilai tipe kelompok, seperti Harian Kelompok dan General Review Per Kelompok.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">Peringkat</th>
                            <th class="px-5 py-4 font-black">Nama Kelompok</th>
                            <th class="px-5 py-4 font-black">Gender</th>
                            <th class="px-5 py-4 font-black">Anggota</th>
                            <th class="px-5 py-4 font-black">Total</th>
                            <th class="px-5 py-4 font-black">Jumlah Nilai</th>
                            <th class="px-5 py-4 font-black">Rata-rata</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rekapKelompok->sortByDesc('rata_rata')->values() as $item)
                            <tr
                                class="{{ $loop->first && $item->jumlah_nilai > 0 ? 'bg-yellow-50' : 'hover:bg-slate-50' }}">
                                <td class="px-5 py-4 font-black text-slate-700">
                                    {{ $item->jumlah_nilai > 0 ? $loop->iteration : '-' }}
                                </td>

                                <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                    {{ $item->kelompok->nama_kelompok }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($item->kelompok->jenis_kelamin === 'Laki-laki')
                                        <span
                                            class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-700">
                                            Laki-laki
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full bg-pink-100 px-3 py-1 text-xs font-bold text-pink-700">
                                            Perempuan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $item->kelompok->anggotas_count }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ number_format($item->total_nilai, 2) }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $item->jumlah_nilai }}
                                </td>

                                <td class="px-5 py-4 font-black text-emerald-700">
                                    {{ number_format($item->rata_rata, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada kelompok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Total Semua Peserta --}}
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-black text-slate-900">Total Penilaian Semua Peserta</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Rata-rata dihitung dari nilai individu yang sudah terisi saja.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">No</th>
                            <th class="px-5 py-4 font-black">Nomor</th>
                            <th class="px-5 py-4 font-black">Nama</th>
                            <th class="px-5 py-4 font-black">Kelompok</th>
                            <th class="px-5 py-4 font-black">Total</th>
                            <th class="px-5 py-4 font-black">Jumlah Nilai</th>
                            <th class="px-5 py-4 font-black">Rata-rata</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rekapPeserta->sortByDesc('rata_rata')->values() as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">
                                    {{ $item->pendaftar->nomor_pendaftaran }}
                                </td>

                                <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                    {{ $item->pendaftar->nama_lengkap }}
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->kelompok->nama_kelompok ?? '-' }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ number_format($item->total_nilai, 2) }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $item->jumlah_nilai }}
                                </td>

                                <td class="px-5 py-4 font-black text-emerald-700">
                                    {{ number_format($item->rata_rata, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada peserta dalam kelompok ta’aruf.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
