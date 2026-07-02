@extends('layouts.admin')

@section('content')
    @php
        $selectClass =
            'mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100';
        $statusOptions = ['Belum Dicek', 'Valid', 'Revisi', 'Ditolak'];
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
                <h3 class="text-2xl font-black text-slate-950">Verifikasi Berkas</h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $pendaftar->nama_lengkap }} — {{ $pendaftar->nomor_pendaftaran }}
                </p>
            </div>

            <a href="{{ route('admin.verifikasi.index') }}"
                class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h4 class="font-black text-slate-900">Dokumen Pendaftar</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Klik tombol lihat untuk membuka file dokumen.
                    </p>
                </div>

                <div class="p-5 sm:p-7 space-y-4">
                    @if ($pendaftar->dokumen)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-3xl border border-slate-200 p-5">
                                <p class="font-black text-slate-900">Foto KK</p>
                                <p class="mt-1 text-sm text-slate-500">Status: {{ $pendaftar->dokumen->status_kk }}</p>
                                <a href="{{ asset('storage/' . $pendaftar->dokumen->foto_kk) }}" target="_blank"
                                    class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                                    Lihat Dokumen
                                </a>
                            </div>

                            <div class="rounded-3xl border border-slate-200 p-5">
                                <p class="font-black text-slate-900">Foto Diri 3x4</p>
                                <p class="mt-1 text-sm text-slate-500">Status: {{ $pendaftar->dokumen->status_foto_diri }}
                                </p>
                                <a href="{{ asset('storage/' . $pendaftar->dokumen->foto_diri) }}" target="_blank"
                                    class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                                    Lihat Dokumen
                                </a>
                            </div>

                            <div class="rounded-3xl border border-slate-200 p-5">
                                <p class="font-black text-slate-900">Akta Lahir</p>
                                <p class="mt-1 text-sm text-slate-500">Status: {{ $pendaftar->dokumen->status_akta_lahir }}
                                </p>

                                @if ($pendaftar->dokumen->akta_lahir)
                                    <a href="{{ asset('storage/' . $pendaftar->dokumen->akta_lahir) }}" target="_blank"
                                        class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <p class="mt-4 text-sm text-slate-500">Tidak diupload.</p>
                                @endif
                            </div>

                            <div class="rounded-3xl border border-slate-200 p-5">
                                <p class="font-black text-slate-900">Ijazah / SKL</p>
                                <p class="mt-1 text-sm text-slate-500">Status: {{ $pendaftar->dokumen->status_ijazah_skl }}
                                </p>

                                @if ($pendaftar->dokumen->ijazah_skl)
                                    <a href="{{ asset('storage/' . $pendaftar->dokumen->ijazah_skl) }}" target="_blank"
                                        class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <p class="mt-4 text-sm text-slate-500">Tidak diupload.</p>
                                @endif
                            </div>

                            <div class="rounded-3xl border border-slate-200 p-5 md:col-span-2">
                                <p class="font-black text-slate-900">KIP / PKH</p>
                                <p class="mt-1 text-sm text-slate-500">Status: {{ $pendaftar->dokumen->status_kip_pkh }}
                                </p>

                                @if ($pendaftar->dokumen->kip_pkh)
                                    <a href="{{ asset('storage/' . $pendaftar->dokumen->kip_pkh) }}" target="_blank"
                                        class="mt-4 inline-flex rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <p class="mt-4 text-sm text-slate-500">Tidak diupload.</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div
                            class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">
                            Dokumen pendaftar belum tersedia.
                        </div>
                    @endif
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h4 class="font-black text-slate-900">Form Verifikasi</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Ubah status dokumen pendaftar.
                    </p>
                </div>

                <form action="{{ route('admin.verifikasi.update', $pendaftar) }}" method="POST"
                    class="p-5 sm:p-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Foto KK</label>
                        <select name="status_kk" class="{{ $selectClass }}">
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ ($pendaftar->dokumen->status_kk ?? 'Belum Dicek') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Foto Diri 3x4</label>
                        <select name="status_foto_diri" class="{{ $selectClass }}">
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ ($pendaftar->dokumen->status_foto_diri ?? 'Belum Dicek') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Akta Lahir</label>
                        <select name="status_akta_lahir" class="{{ $selectClass }}">
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ ($pendaftar->dokumen->status_akta_lahir ?? 'Belum Dicek') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status Ijazah / SKL</label>
                        <select name="status_ijazah_skl" class="{{ $selectClass }}">
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ ($pendaftar->dokumen->status_ijazah_skl ?? 'Belum Dicek') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Status KIP / PKH</label>
                        <select name="status_kip_pkh" class="{{ $selectClass }}">
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ ($pendaftar->dokumen->status_kip_pkh ?? 'Belum Dicek') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">Catatan Verifikasi</label>
                        <textarea name="catatan_verifikasi" rows="5"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Contoh: Foto KK buram, mohon upload ulang.">{{ old('catatan_verifikasi', $pendaftar->dokumen->catatan_verifikasi ?? '') }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                        Simpan Verifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
