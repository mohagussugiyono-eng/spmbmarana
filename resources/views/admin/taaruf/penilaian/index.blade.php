@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Penilaian Ta’aruf</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Pilih hari dan aspek penilaian. Input nilai akan dilakukan berdasarkan kelompok.
                        </p>
                    </div>

                    <a href="{{ route('admin.taaruf.index') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                        ← Kembali ke Menu Ta’aruf
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7 grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse ($aspeks as $hari => $items)
                    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                        <div class="px-5 py-4 bg-slate-50 border-b border-slate-200">
                            <h4 class="text-lg font-black text-slate-900">
                                Hari ke-{{ $hari }}
                            </h4>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $items->count() }} aspek penilaian
                            </p>
                        </div>

                        <div class="p-5 space-y-3">
                            @foreach ($items as $aspek)
                                <div
                                    class="rounded-2xl border border-slate-200 bg-slate-50 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div>
                                        <p class="font-black text-slate-900">
                                            {{ $aspek->nama_aspek }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span
                                                class="inline-flex rounded-full bg-white border border-slate-200 px-3 py-1 text-xs font-bold text-slate-600">
                                                Hari {{ $aspek->hari }}
                                            </span>

                                            @if ($aspek->tipe_penilaian === 'individu')
                                                <span
                                                    class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-700">
                                                    Individu
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                                                    Kelompok
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.taaruf.penilaian.pilih-kelompok', $aspek) }}"
                                        class="inline-flex justify-center rounded-2xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                        Input Nilai
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="lg:col-span-2 rounded-3xl border border-amber-200 bg-amber-50 p-6 text-amber-700">
                        <p class="font-bold">Belum ada aspek penilaian.</p>
                        <p class="mt-1 text-sm">
                            Jalankan seeder TaarufPenilaianAspekSeeder terlebih dahulu.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
