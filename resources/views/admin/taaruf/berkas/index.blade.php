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
                        <h3 class="text-xl font-black text-slate-900">Berkas Ta’aruf</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Upload file kegiatan seperti jadwal, pengumuman, panduan, foto, atau dokumen panitia.
                        </p>
                    </div>

                    <a href="{{ route('admin.taaruf.index') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">
                        ← Kembali ke Menu Ta’aruf
                    </a>
                </div>
            </div>

            <div class="p-5 sm:p-7">
                <form action="{{ route('admin.taaruf.berkas.store') }}" method="POST" enctype="multipart/form-data"
                    class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Judul Berkas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="judul" value="{{ old('judul') }}"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Contoh: Jadwal Ta’aruf Hari Pertama">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Pilih File <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="file"
                            class="mt-2 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-3 text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white file:bg-emerald-600 hover:file:bg-emerald-700">
                        <p class="mt-1 text-xs text-slate-500">
                            Bisa upload file apa saja. Maksimal 20 MB.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Keterangan
                        </label>
                        <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Opsional">
                    </div>

                    <div class="lg:col-span-3 flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                            Upload Berkas
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-black text-slate-900">Daftar Berkas</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Semua file yang sudah diupload oleh admin atau panitia.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">No</th>
                            <th class="px-5 py-4 font-black">Judul</th>
                            <th class="px-5 py-4 font-black">File</th>
                            <th class="px-5 py-4 font-black">Upload Oleh</th>
                            <th class="px-5 py-4 font-black">Ukuran</th>
                            <th class="px-5 py-4 font-black">Tanggal</th>
                            <th class="px-5 py-4 font-black text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($berkas as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-bold text-slate-700">
                                    {{ $berkas->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-black text-slate-900 whitespace-nowrap">
                                        {{ $item->judul }}
                                    </p>

                                    @if ($item->keterangan)
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $item->keterangan }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-700 whitespace-nowrap">
                                        {{ $item->nama_file_asli }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500 uppercase">
                                        {{ $item->ekstensi ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->user->name ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ number_format($item->ukuran_file / 1024, 1) }} KB
                                </td>

                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ asset('storage/' . $item->path_file) }}" target="_blank"
                                            class="rounded-xl bg-sky-600 px-4 py-2 text-xs font-bold text-white hover:bg-sky-700">
                                            Lihat
                                        </a>

                                        <form action="{{ route('admin.taaruf.berkas.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus berkas ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada berkas yang diupload.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 sm:px-7 py-5 border-t border-slate-200">
                {{ $berkas->links() }}
            </div>
        </div>
    </div>
@endsection
