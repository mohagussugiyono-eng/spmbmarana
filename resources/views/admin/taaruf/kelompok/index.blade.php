@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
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

        {{-- Header --}}
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Kelompok Ta’aruf / Ospek</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Sistem hanya membagi peserta yang Lulus dan sudah Heregistrasi/Selesai.
                        </p>
                    </div>

                    <a href="{{ route('admin.taaruf.index') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                        ← Kembali ke Menu Ta’aruf
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="rounded-3xl bg-sky-50 border border-sky-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Laki-laki Siap</p>
                    <p class="mt-2 text-4xl font-black text-sky-700">{{ $pesertaLaki }}</p>
                </div>

                <div class="rounded-3xl bg-pink-50 border border-pink-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Perempuan Siap</p>
                    <p class="mt-2 text-4xl font-black text-pink-700">{{ $pesertaPerempuan }}</p>
                </div>

                <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Rekomendasi Laki-laki</p>
                    <p class="mt-2 text-4xl font-black text-emerald-700">{{ $rekomendasiLaki }}</p>
                </div>

                <div class="rounded-3xl bg-violet-50 border border-violet-100 p-5">
                    <p class="text-sm font-bold text-slate-500">Rekomendasi Perempuan</p>
                    <p class="mt-2 text-4xl font-black text-violet-700">{{ $rekomendasiPerempuan }}</p>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-1 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Generate Kelompok</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Sistem memberi rekomendasi berdasarkan target anggota per kelompok.
                    </p>
                </div>

                <div class="p-5 sm:p-7 space-y-5">
                    <form method="GET" action="{{ route('admin.taaruf.kelompok.index') }}" class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Target Anggota per Kelompok</label>
                            <input type="number" name="target_per_kelompok" value="{{ $targetPerKelompok }}" min="1"
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                        </div>

                        <button type="submit"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Hitung Rekomendasi
                        </button>
                    </form>

                    <hr class="border-slate-200">

                    <form method="POST" action="{{ route('admin.taaruf.kelompok.generate') }}" class="space-y-4"
                        onsubmit="return confirm('Kelompok lama akan dihapus dan dibuat ulang. Lanjutkan?')">
                        @csrf

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Jumlah Kelompok Laki-laki</label>
                            <input type="number" name="jumlah_kelompok_laki"
                                value="{{ old('jumlah_kelompok_laki', $rekomendasiLaki) }}" min="0"
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700">Jumlah Kelompok Perempuan</label>
                            <input type="number" name="jumlah_kelompok_perempuan"
                                value="{{ old('jumlah_kelompok_perempuan', $rekomendasiPerempuan) }}" min="0"
                                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                        </div>

                        <button type="submit"
                            class="w-full rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Generate Kelompok
                        </button>
                    </form>
                </div>
            </div>

            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Daftar Kelompok</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Nama kelompok bisa diubah. PDF bisa dicetak per kelompok.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white border-b border-slate-200">
                            <tr class="text-left text-slate-500">
                                <th class="px-5 py-4 font-black">Urutan</th>
                                <th class="px-5 py-4 font-black">Nama Kelompok</th>
                                <th class="px-5 py-4 font-black">Gender</th>
                                <th class="px-5 py-4 font-black">Anggota</th>
                                <th class="px-5 py-4 font-black">Ketua</th>
                                <th class="px-5 py-4 font-black text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($kelompoks as $kelompok)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4 font-bold text-slate-700">
                                        {{ $kelompok->urutan_kelompok }}
                                    </td>

                                    <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                        {{ $kelompok->nama_kelompok }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if ($kelompok->jenis_kelamin === 'Laki-laki')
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
                                        {{ $kelompok->anggotas_count }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                        {{ $kelompok->ketua->pendaftar->nama_lengkap ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.taaruf.kelompok.show', $kelompok) }}"
                                                class="rounded-xl bg-sky-600 px-4 py-2 text-xs font-bold text-white hover:bg-sky-700">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.taaruf.kelompok.cetak', $kelompok) }}" target="_blank"
                                                class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                                PDF
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada kelompok. Silakan generate kelompok terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
