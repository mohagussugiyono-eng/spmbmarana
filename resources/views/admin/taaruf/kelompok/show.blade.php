@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-700 font-bold">
                {{ session('success') }}
            </div>
        @endif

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

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-2xl font-black text-slate-950">Detail Kelompok Ta’aruf</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $kelompok->nama_kelompok }} — {{ $kelompok->jenis_kelamin }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('admin.taaruf.kelompok.cetak', $kelompok) }}" target="_blank"
                    class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white hover:bg-emerald-700">
                    Cetak PDF
                </a>

                <a href="{{ route('admin.taaruf.kelompok.index') }}"
                    class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Edit Nama Kelompok</h3>
                </div>

                <form action="{{ route('admin.taaruf.kelompok.update', $kelompok) }}" method="POST"
                    class="p-5 sm:p-7 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nama Kelompok</label>
                        <input type="text" name="nama_kelompok"
                            value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white hover:bg-emerald-700">
                        Simpan Nama
                    </button>
                </form>
            </div>

            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Daftar Anggota</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Ketua otomatis ditentukan berdasarkan nilai akhir tertinggi.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white border-b border-slate-200">
                            <tr class="text-left text-slate-500">
                                <th class="px-5 py-4 font-black">No Urut</th>
                                <th class="px-5 py-4 font-black">Nomor Pendaftaran</th>
                                <th class="px-5 py-4 font-black">Nama</th>
                                <th class="px-5 py-4 font-black">Nilai Akhir</th>
                                <th class="px-5 py-4 font-black">Keterangan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($kelompok->anggotas as $anggota)
                                <tr class="{{ $anggota->is_ketua ? 'bg-yellow-100' : 'hover:bg-slate-50' }}">
                                    <td class="px-5 py-4 font-bold text-slate-700">
                                        {{ $anggota->nomor_urut }}
                                    </td>

                                    <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">
                                        {{ $anggota->pendaftar->nomor_pendaftaran }}
                                    </td>

                                    <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                                        {{ $anggota->pendaftar->nama_lengkap }}
                                    </td>

                                    <td class="px-5 py-4 font-bold text-slate-700">
                                        {{ number_format($anggota->pendaftar->nilaiSeleksi->nilai_akhir ?? 0, 2) }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($anggota->is_ketua)
                                            <span
                                                class="inline-flex rounded-full bg-yellow-300 px-3 py-1 text-xs font-black text-yellow-900">
                                                Ketua
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                                Anggota
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada anggota di kelompok ini.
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
