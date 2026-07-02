@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-xl font-black text-slate-900">Heregistrasi</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola data heregistrasi peserta yang dinyatakan lulus.
                </p>
            </div>

            <div class="p-5 sm:p-7 border-b border-slate-200">
                <form method="GET" action="{{ route('admin.heregistrasi.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700">Cari Data</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Nama, NIK, atau nomor pendaftaran">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Gender</label>
                        <select name="jenis_kelamin"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            <option value="">Semua Gender</option>
                            <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Heregistrasi</label>
                        <select name="status_heregistrasi"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            <option value="">Semua Status</option>
                            <option value="Belum Heregistrasi"
                                {{ request('status_heregistrasi') == 'Belum Heregistrasi' ? 'selected' : '' }}>Belum
                                Heregistrasi</option>
                            <option value="Menunggu Pembayaran"
                                {{ request('status_heregistrasi') == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu
                                Pembayaran</option>
                            <option value="Berkas Kurang"
                                {{ request('status_heregistrasi') == 'Berkas Kurang' ? 'selected' : '' }}>Berkas Kurang
                            </option>
                            <option value="Sudah Heregistrasi"
                                {{ request('status_heregistrasi') == 'Sudah Heregistrasi' ? 'selected' : '' }}>Sudah
                                Heregistrasi</option>
                            <option value="Selesai" {{ request('status_heregistrasi') == 'Selesai' ? 'selected' : '' }}>
                                Selesai</option>
                        </select>
                    </div>

                    <div class="md:col-span-4 flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('admin.heregistrasi.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Reset
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Filter / Cari
                        </button>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">No</th>
                            <th class="px-5 py-4 font-black">Nomor</th>
                            <th class="px-5 py-4 font-black">Nama</th>
                            <th class="px-5 py-4 font-black">Gender</th>
                            <th class="px-5 py-4 font-black">Nilai Akhir</th>
                            <th class="px-5 py-4 font-black">Status Heregistrasi</th>
                            <th class="px-5 py-4 font-black">Bukti</th>
                            <th class="px-5 py-4 font-black text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendaftars as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-700">
                                    {{ $pendaftars->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">
                                    {{ $item->nomor_pendaftaran }}
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">
                                    {{ $item->nama_lengkap }}
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->jenis_kelamin }}
                                </td>

                                <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                    {{ $item->nilaiSeleksi ? number_format($item->nilaiSeleksi->nilai_akhir, 2) : '-' }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                        {{ $item->heregistrasi->status_heregistrasi ?? 'Belum Heregistrasi' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($item->heregistrasi && $item->heregistrasi->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $item->heregistrasi->bukti_pembayaran) }}"
                                            target="_blank" class="font-bold text-emerald-700 hover:underline">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-slate-400">Belum ada</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.heregistrasi.edit', $item) }}"
                                        class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada peserta lulus untuk heregistrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 sm:px-7 py-5 border-t border-slate-200">
                {{ $pendaftars->links() }}
            </div>
        </div>
    </div>
@endsection
