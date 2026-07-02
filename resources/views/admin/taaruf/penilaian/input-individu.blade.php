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

        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Input Nilai Individu</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Hari ke-{{ $aspek->hari }} — {{ $aspek->nama_aspek }} — {{ $kelompok->nama_kelompok }}
                        </p>
                    </div>

                    <a href="{{ route('admin.taaruf.penilaian.pilih-kelompok', $aspek) }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                        ← Ganti Kelompok
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.taaruf.penilaian.simpan-individu', [$aspek, $kelompok]) }}" method="POST">
                @csrf

                <div class="p-5 sm:p-7">
                    <div class="mb-5 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800">
                        Nilai kosong akan dilewati dan tidak dihitung sebagai 0.
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr class="text-left text-slate-500">
                                    <th class="px-4 py-3 font-black">No</th>
                                    <th class="px-4 py-3 font-black">Nomor</th>
                                    <th class="px-4 py-3 font-black">Nama</th>
                                    <th class="px-4 py-3 font-black">Nilai</th>
                                    <th class="px-4 py-3 font-black">Catatan</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($kelompok->anggotas as $anggota)
                                    @php
                                        $existing = $nilaiLama->get($anggota->pendaftar_id);
                                    @endphp

                                    <tr class="{{ $anggota->is_ketua ? 'bg-yellow-50' : '' }}">
                                        <td class="px-4 py-3 font-bold text-slate-700">
                                            {{ $anggota->nomor_urut }}
                                        </td>

                                        <td class="px-4 py-3 font-bold text-emerald-700 whitespace-nowrap">
                                            {{ $anggota->pendaftar->nomor_pendaftaran }}
                                        </td>

                                        <td class="px-4 py-3 font-black text-slate-900 whitespace-nowrap">
                                            {{ $anggota->pendaftar->nama_lengkap }}

                                            @if ($anggota->is_ketua)
                                                <span
                                                    class="ml-2 inline-flex rounded-full bg-yellow-300 px-2 py-0.5 text-[10px] font-black text-yellow-900">
                                                    Ketua
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3">
                                            <input type="number" name="nilai[{{ $anggota->pendaftar_id }}]"
                                                value="{{ old('nilai.' . $anggota->pendaftar_id, $existing->nilai ?? '') }}"
                                                min="0" max="100" step="0.01"
                                                class="w-28 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                                                placeholder="0-100">
                                        </td>

                                        <td class="px-4 py-3">
                                            <input type="text" name="catatan[{{ $anggota->pendaftar_id }}]"
                                                value="{{ old('catatan.' . $anggota->pendaftar_id, $existing->catatan ?? '') }}"
                                                class="min-w-[220px] rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                                                placeholder="Opsional">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                            Belum ada anggota kelompok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('admin.taaruf.penilaian.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white hover:bg-emerald-700">
                            Simpan Nilai
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
