@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-2xl font-black text-slate-950">Detail Pendaftar</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi lengkap data calon murid.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('admin.pendaftar.cetak-formulir', $pendaftar) }}" target="_blank"
                        class="inline-flex justify-center rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white hover:bg-emerald-700">
                        Cetak Formulir
                    </a>

                    <a href="{{ route('admin.pendaftar.edit', $pendaftar) }}"
                        class="inline-flex justify-center rounded-2xl bg-amber-500 px-6 py-3 font-bold text-white hover:bg-amber-600">
                        Edit Data
                    </a>

                    <a href="{{ route('admin.pendaftar.index') }}"
                        class="inline-flex justify-center rounded-2xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-700 hover:bg-slate-100">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <p class="text-sm font-bold text-slate-500">Nomor Pendaftaran</p>
                    <h2 class="mt-1 text-3xl font-black text-emerald-700 break-words">
                        {{ $pendaftar->nomor_pendaftaran }}
                    </h2>
                </div>

                <div class="p-5 sm:p-7 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-6">
                        {{-- Identitas --}}
                        <div class="rounded-3xl border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Data Identitas Murid</h4>
                            </div>

                            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="font-bold text-slate-500">Nama Lengkap</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->nama_lengkap }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">NISN</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->nisn ?? '-' }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">NIK</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->nik }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Nomor KK</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->nomor_kk }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Tempat, Tanggal Lahir</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->tempat_lahir }},
                                        {{ \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->format('d-m-Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Jenis Kelamin</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->jenis_kelamin }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Agama</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->agama }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Kewarganegaraan</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->kewarganegaraan }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Anak ke-</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->anak_ke ?? '-' }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Jumlah Saudara</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->jumlah_saudara ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Nomor HP/WA</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->nomor_hp }}</p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Asal Zonasi</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $pendaftar->status_zonasi ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="rounded-3xl border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Data Alamat</h4>
                            </div>

                            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div class="sm:col-span-2">
                                    <p class="font-bold text-slate-500">Alamat Lengkap</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->alamat->alamat_lengkap ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Desa/Kelurahan</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->alamat->desa_kelurahan ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Kecamatan</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->alamat->kecamatan ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Kabupaten/Kota</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->alamat->kabupaten_kota ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Provinsi</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->alamat->provinsi ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Pendidikan --}}
                        <div class="rounded-3xl border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Data Pendidikan Asal</h4>
                            </div>

                            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="font-bold text-slate-500">Asal Sekolah</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->pendidikanAsal->asal_sekolah ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">NPSN</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->pendidikanAsal->npsn_sekolah_asal ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Tahun Lulus</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->pendidikanAsal->tahun_lulus ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Nomor Ijazah / SKL</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->pendidikanAsal->nomor_ijazah_skl ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Wali --}}
                        <div class="rounded-3xl border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Data Wali</h4>
                            </div>

                            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="font-bold text-slate-500">Nama Wali</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->wali->nama_wali ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Status Wali</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->wali->status_wali ?? '-' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Nomor HP Wali</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->wali->nomor_hp_wali ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar Status & Dokumen --}}
                    <div class="space-y-6">
                        <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Status</h4>
                            </div>

                            <div class="p-5 space-y-4 text-sm">
                                <div>
                                    <p class="font-bold text-slate-500">Status Verifikasi</p>
                                    <p
                                        class="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                        {{ $pendaftar->status_verifikasi }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Status Seleksi</p>
                                    <p
                                        class="mt-2 inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-700">
                                        {{ $pendaftar->status_seleksi }}
                                    </p>
                                </div>

                                <div>
                                    <p class="font-bold text-slate-500">Tanggal Daftar</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        {{ $pendaftar->created_at->format('d-m-Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
                            <div class="bg-slate-50 px-5 py-4 border-b border-slate-200">
                                <h4 class="font-black text-slate-900">Dokumen Upload</h4>
                            </div>

                            <div class="p-5 space-y-3 text-sm">
                                @if ($pendaftar->dokumen)
                                    <a href="{{ asset('storage/' . $pendaftar->dokumen->foto_kk) }}" target="_blank"
                                        class="block rounded-2xl border border-slate-200 p-4 font-bold text-emerald-700 hover:bg-slate-50">
                                        Lihat Foto KK
                                    </a>

                                    <a href="{{ asset('storage/' . $pendaftar->dokumen->foto_diri) }}" target="_blank"
                                        class="block rounded-2xl border border-slate-200 p-4 font-bold text-emerald-700 hover:bg-slate-50">
                                        Lihat Foto Diri 3x4
                                    </a>

                                    @if ($pendaftar->dokumen->akta_lahir)
                                        <a href="{{ asset('storage/' . $pendaftar->dokumen->akta_lahir) }}"
                                            target="_blank"
                                            class="block rounded-2xl border border-slate-200 p-4 font-bold text-emerald-700 hover:bg-slate-50">
                                            Lihat Akta Lahir
                                        </a>
                                    @endif

                                    @if ($pendaftar->dokumen->ijazah_skl)
                                        <a href="{{ asset('storage/' . $pendaftar->dokumen->ijazah_skl) }}"
                                            target="_blank"
                                            class="block rounded-2xl border border-slate-200 p-4 font-bold text-emerald-700 hover:bg-slate-50">
                                            Lihat Ijazah / SKL
                                        </a>
                                    @endif

                                    @if ($pendaftar->dokumen->kip_pkh)
                                        <a href="{{ asset('storage/' . $pendaftar->dokumen->kip_pkh) }}" target="_blank"
                                            class="block rounded-2xl border border-slate-200 p-4 font-bold text-emerald-700 hover:bg-slate-50">
                                            Lihat KIP / PKH
                                        </a>
                                    @endif
                                @else
                                    <p class="text-slate-500">Belum ada dokumen.</p>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('admin.pendaftar.destroy', $pendaftar) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data pendaftar ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="w-full rounded-2xl bg-red-600 px-6 py-3 font-bold text-white hover:bg-red-700">
                                Hapus Data Pendaftar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
