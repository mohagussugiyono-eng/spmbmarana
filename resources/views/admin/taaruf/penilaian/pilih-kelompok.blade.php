@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Pilih Kelompok</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Hari ke-{{ $aspek->hari }} — {{ $aspek->nama_aspek }}
                        </p>
                    </div>

                    <a href="{{ route('admin.taaruf.penilaian.index') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                        ← Kembali ke Penilaian
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <div class="mb-5 flex flex-wrap gap-2">
                    <span
                        class="inline-flex rounded-full bg-white border border-slate-200 px-3 py-1 text-xs font-bold text-slate-600">
                        Hari {{ $aspek->hari }}
                    </span>

                    @if ($aspek->tipe_penilaian === 'individu')
                        <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-700">
                            Penilaian Individu
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                            Penilaian Kelompok
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                    @forelse ($kelompoks as $kelompok)
                        <a href="{{ route('admin.taaruf.penilaian.input', [$aspek, $kelompok]) }}"
                            class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-lg hover:-translate-y-1 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h4 class="text-lg font-black text-slate-900">
                                        {{ $kelompok->nama_kelompok }}
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $kelompok->anggotas_count }} anggota
                                    </p>
                                </div>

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
                            </div>

                            <div class="mt-5 inline-flex rounded-2xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white">
                                Input Nilai
                            </div>
                        </a>
                    @empty
                        <div
                            class="sm:col-span-2 xl:col-span-4 rounded-3xl border border-amber-200 bg-amber-50 p-6 text-amber-700">
                            <p class="font-bold">Belum ada kelompok.</p>
                            <p class="mt-1 text-sm">Silakan generate kelompok ta’aruf terlebih dahulu.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
