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
                        <h3 class="text-xl font-black text-slate-900">Input Nilai Kelompok</h3>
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

            <form action="{{ route('admin.taaruf.penilaian.simpan-kelompok', [$aspek, $kelompok]) }}" method="POST">
                @csrf

                <div class="p-5 sm:p-7 space-y-5">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-bold text-slate-500">Kelompok</p>
                        <p class="mt-1 text-2xl font-black text-slate-900">{{ $kelompok->nama_kelompok }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $kelompok->jenis_kelamin }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Nilai Kelompok</label>
                        <input type="number" name="nilai" value="{{ old('nilai', $nilaiKelompok->nilai ?? '') }}"
                            min="0" max="100" step="0.01" required
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="0-100">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Catatan</label>
                        <textarea name="catatan" rows="5"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Opsional">{{ old('catatan', $nilaiKelompok->catatan ?? '') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('admin.taaruf.penilaian.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white hover:bg-emerald-700">
                            Simpan Nilai Kelompok
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
