@extends('layouts.admin')

@section('content')
    @php
        $inputClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
        $nilai = $pendaftar->nilaiSeleksi;
    @endphp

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
                <h3 class="text-2xl font-black text-slate-950">Input Nilai Seleksi</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $pendaftar->nama_lengkap }} — {{ $pendaftar->nomor_pendaftaran }}
                </p>
            </div>
            <a href="{{ route('admin.seleksi.index') }}"
                class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- FORM INPUT --}}
            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h4 class="font-black text-slate-900">Form Nilai</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilihan ganda: isi jumlah benar & jumlah soal. Baca Tulis & Psikotes: langsung nilai 0–100.
                    </p>
                </div>

                <form action="{{ route('admin.seleksi.update', $pendaftar) }}" method="POST" class="p-5 sm:p-7 space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- SEKSI 1: Tes Pilihan Ganda --}}
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-emerald-700 mb-4">
                            Tes Pilihan Ganda
                            <span class="text-slate-400 font-normal normal-case ml-1">(total soal: 60)</span>
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                            {{-- Pengetahuan Umum --}}
                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 space-y-3">
                                <p class="font-black text-slate-800 text-sm">Pengetahuan Umum</p>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500">
                                        Jawaban Benar <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" min="0" max="60" name="pg_umum_benar"
                                        value="{{ old('pg_umum_benar') }}" required class="{{ $inputClass }}"
                                        placeholder="0 – 60">
                                </div>
                                <p class="text-xs text-slate-400">Total soal: <strong>60</strong> (tetap)</p>
                                @if ($nilai)
                                    <p class="text-xs text-slate-500">
                                        Nilai tersimpan: <span
                                            class="font-bold text-emerald-700">{{ number_format($nilai->nilai_pengetahuan_umum, 2) }}</span>
                                    </p>
                                @endif
                            </div>

                            {{-- Pengetahuan Agama --}}
                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 space-y-3">
                                <p class="font-black text-slate-800 text-sm">Pengetahuan Agama</p>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500">
                                        Jawaban Benar <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" min="0" max="60" name="pg_agama_benar"
                                        value="{{ old('pg_agama_benar') }}" required class="{{ $inputClass }}"
                                        placeholder="0 – 60">
                                </div>
                                <p class="text-xs text-slate-400">Total soal: <strong>60</strong> (tetap)</p>
                                @if ($nilai)
                                    <p class="text-xs text-slate-500">
                                        Nilai tersimpan: <span
                                            class="font-bold text-emerald-700">{{ number_format($nilai->nilai_pengetahuan_agama, 2) }}</span>
                                    </p>
                                @endif
                            </div>

                            {{-- Pengetahuan Bahasa --}}
                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4 space-y-3">
                                <p class="font-black text-slate-800 text-sm">Pengetahuan Bahasa</p>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500">
                                        Jawaban Benar <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" min="0" max="60" name="pg_bahasa_benar"
                                        value="{{ old('pg_bahasa_benar') }}" required class="{{ $inputClass }}"
                                        placeholder="0 – 60">
                                </div>
                                <p class="text-xs text-slate-400">Total soal: <strong>60</strong> (tetap)</p>
                                @if ($nilai)
                                    <p class="text-xs text-slate-500">
                                        Nilai tersimpan: <span
                                            class="font-bold text-emerald-700">{{ number_format($nilai->nilai_bahasa, 2) }}</span>
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- SEKSI 2: Baca Tulis Al-Quran --}}
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-sky-700 mb-4">
                            Baca Tulis Al-Quran
                            <span class="text-slate-400 font-normal normal-case ml-1">(nilai akhir = rata-rata
                                keduanya)</span>
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- Tulis Al-Quran --}}
                            <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4 space-y-2">
                                <label class="block font-black text-slate-800 text-sm">
                                    Tulis Al-Quran <span class="text-red-500">*</span>
                                </label>
                                <p class="text-xs text-slate-500">Nilai kemampuan menulis huruf Al-Quran (0–100)</p>
                                <input type="number" step="0.01" min="0" max="100"
                                    name="nilai_tulis_alquran"
                                    value="{{ old('nilai_tulis_alquran', $nilai->nilai_tulis_alquran ?? '') }}" required
                                    class="{{ $inputClass }}" placeholder="0 - 100">
                            </div>

                            {{-- Baca Al-Quran --}}
                            <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4 space-y-2">
                                <label class="block font-black text-slate-800 text-sm">
                                    Baca Al-Quran <span class="text-red-500">*</span>
                                </label>
                                <p class="text-xs text-slate-500">Nilai kemampuan membaca Al-Quran (0–100)</p>
                                <input type="number" step="0.01" min="0" max="100" name="nilai_baca_alquran"
                                    value="{{ old('nilai_baca_alquran', $nilai->nilai_baca_alquran ?? '') }}" required
                                    class="{{ $inputClass }}" placeholder="0 - 100">
                            </div>
                        </div>

                        @if ($nilai)
                            <p class="text-xs text-slate-500 mt-2">
                                Tersimpan — Tulis: <span
                                    class="font-bold text-sky-700">{{ number_format($nilai->nilai_tulis_alquran, 2) }}</span>
                                &nbsp;|&nbsp; Baca: <span
                                    class="font-bold text-sky-700">{{ number_format($nilai->nilai_baca_alquran, 2) }}</span>
                                &nbsp;|&nbsp; Rata-rata: <span
                                    class="font-bold text-sky-700">{{ number_format($nilai->nilai_baca_tulis, 2) }}</span>
                            </p>
                        @endif
                    </div>

                    {{-- SEKSI 3: Psikotes --}}
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-violet-700 mb-4">
                            Psikotes
                        </p>
                        <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4 space-y-2">
                            <label class="block font-black text-slate-800 text-sm">
                                Nilai Psikotes <span class="text-red-500">*</span>
                            </label>
                            <p class="text-xs text-slate-500">Diisi berdasarkan hasil penilaian psikolog (0–100)</p>
                            <input type="number" step="0.01" min="0" max="100" name="nilai_psikotes"
                                value="{{ old('nilai_psikotes', $nilai->nilai_psikotes ?? '') }}" required
                                class="{{ $inputClass }}" placeholder="0 - 100">
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Catatan Seleksi</label>
                        <textarea name="catatan" rows="4" class="{{ $inputClass }}" placeholder="Catatan tambahan jika ada">{{ old('catatan', $nilai->catatan ?? '') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <a href="{{ route('admin.seleksi.index') }}"
                            class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Simpan Nilai
                        </button>
                    </div>
                </form>
            </div>

            {{-- PANEL KANAN: Hasil & Rumus --}}
            <div class="space-y-6">

                {{-- Hasil Perhitungan --}}
                <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-5 border-b border-slate-200 bg-slate-50">
                        <h4 class="font-black text-slate-900">Hasil Perhitungan</h4>
                        <p class="mt-1 text-sm text-slate-500">Otomatis setelah nilai disimpan.</p>
                    </div>

                    <div class="p-5 space-y-3 text-sm">
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-500">Pengetahuan Umum</p>
                            <p class="mt-1 text-xl font-black text-slate-900">
                                {{ $nilai ? number_format($nilai->nilai_pengetahuan_umum, 2) : '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-500">Pengetahuan Agama</p>
                            <p class="mt-1 text-xl font-black text-slate-900">
                                {{ $nilai ? number_format($nilai->nilai_pengetahuan_agama, 2) : '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-500">Pengetahuan Bahasa</p>
                            <p class="mt-1 text-xl font-black text-slate-900">
                                {{ $nilai ? number_format($nilai->nilai_bahasa, 2) : '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-sky-100 bg-sky-50 p-4">
                            <p class="font-bold text-slate-500">Baca Tulis Al-Quran</p>
                            <p class="mt-1 text-xl font-black text-sky-700">
                                {{ $nilai ? number_format($nilai->nilai_baca_tulis, 2) : '—' }}
                            </p>
                            @if ($nilai)
                                <p class="text-xs text-slate-400 mt-1">
                                    Tulis {{ number_format($nilai->nilai_tulis_alquran, 2) }}
                                    &nbsp;+&nbsp;
                                    Baca {{ number_format($nilai->nilai_baca_alquran, 2) }}
                                    &nbsp;÷ 2
                                </p>
                            @endif
                        </div>

                        <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4">
                            <p class="font-bold text-slate-500">Psikotes</p>
                            <p class="mt-1 text-xl font-black text-violet-700">
                                {{ $nilai ? number_format($nilai->nilai_psikotes, 2) : '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="font-bold text-emerald-600">Nilai Akhir (Rata-rata 5 Komponen)</p>
                            <p class="mt-1 text-3xl font-black text-emerald-700">
                                {{ $nilai ? number_format($nilai->nilai_akhir, 2) : '—' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 p-4">
                            <p class="font-bold text-slate-500">Status Seleksi</p>
                            @if ($pendaftar->status_seleksi === 'Lulus')
                                <p
                                    class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                    Tuntas
                                </p>
                            @elseif ($pendaftar->status_seleksi === 'Tidak Lulus (Pembinaan)')
                                <p
                                    class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                    Tidak Tuntas (Pembinaan)
                                </p>
                            @else
                                <p
                                    class="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                    Belum Tes
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Info Rumus --}}
                <div class="rounded-3xl bg-amber-50 border border-amber-200 p-5 text-xs text-amber-800 space-y-2">
                    <p class="font-black text-sm">Rumus Perhitungan</p>
                    <p>• <strong>PG:</strong> (Benar ÷ 60) × 100</p>
                    <p>• <strong>Baca Tulis:</strong> (Tulis + Baca Al-Quran) ÷ 2</p>
                    <p>• <strong>Nilai Akhir:</strong> (Umum + Agama + Bahasa + Baca Tulis + Psikotes) ÷ 5</p>
                    <p>• <strong>Lulus</strong> jika Nilai Akhir ≥ 60</p>
                </div>

            </div>
        </div>
    </div>
@endsection
