@extends('layouts.admin')

@section('content')
    <div class="space-y-6">

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-bold text-slate-500">Total Pendaftar</p>
                <p class="mt-3 text-4xl font-black text-emerald-700">{{ $totalPendaftar }}</p>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-bold text-slate-500">Pendaftar Hari Ini</p>
                <p class="mt-3 text-4xl font-black text-sky-700">{{ $pendaftarHariIni }}</p>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-bold text-slate-500">Sudah Diverifikasi</p>
                <p class="mt-3 text-4xl font-black text-violet-700">{{ $sudahDiverifikasi }}</p>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-bold text-slate-500">Belum Diverifikasi</p>
                <p class="mt-3 text-4xl font-black text-amber-700">{{ $belumDiverifikasi }}</p>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            {{-- Grafik Banyaknya Pendaftaran --}}
            <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Grafik Pendaftaran</h3>
                    <p class="mt-1 text-sm text-slate-500">Banyaknya pendaftaran dalam 7 hari terakhir.</p>
                </div>

                <div class="p-5 sm:p-7">
                    <div class="h-[320px]">
                        <canvas id="chartPendaftaran"></canvas>
                    </div>
                </div>
            </div>

            {{-- Statistik Gender --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Statistik Gender</h3>
                    <p class="mt-1 text-sm text-slate-500">Perbandingan jumlah pendaftar berdasarkan jenis kelamin.</p>
                </div>

                <div class="p-5 sm:p-7">
                    <div class="h-[320px]">
                        <canvas id="chartGender"></canvas>
                    </div>
                </div>
            </div>

            {{-- Statistik Zonasi --}}
            <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-lg font-black text-slate-900">Statistik Asal Zonasi</h3>
                    <p class="mt-1 text-sm text-slate-500">Sebaran asal zonasi pendaftar.</p>
                </div>

                <div class="p-5 sm:p-7">
                    <div class="h-[320px]">
                        <canvas id="chartZonasi"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Pendaftar Terbaru --}}
        <div class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 sm:px-7 py-5 border-b border-slate-200 bg-slate-50">
                <h3 class="text-lg font-black text-slate-900">Pendaftar Terbaru</h3>
                <p class="mt-1 text-sm text-slate-500">Data pendaftar yang baru masuk.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-white border-b border-slate-200">
                        <tr class="text-left text-slate-500">
                            <th class="px-5 py-4 font-black">No</th>
                            <th class="px-5 py-4 font-black">Nomor</th>
                            <th class="px-5 py-4 font-black">Nama</th>
                            <th class="px-5 py-4 font-black">NIK</th>
                            <th class="px-5 py-4 font-black">Zonasi</th>
                            <th class="px-5 py-4 font-black">Status</th>
                            <th class="px-5 py-4 font-black">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendaftarTerbaru as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">
                                    <a href="{{ route('admin.pendaftar.show', $item) }}" class="hover:underline">
                                        {{ $item->nomor_pendaftaran }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">{{ $item->nama_lengkap }}
                                </td>
                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">{{ $item->nik }}</td>
                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">{{ $item->status_zonasi ?? '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                                        {{ $item->status_verifikasi }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada data pendaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labelsPendaftaran = @json($labelsPendaftaran);
        const dataPendaftaran = @json($dataPendaftaran);

        const labelsGender = @json($labelsGender);
        const dataGender = @json($dataGender);

        const labelsZonasi = @json($labelsZonasi);
        const dataZonasi = @json($dataZonasi);

        // Grafik Pendaftaran
        new Chart(document.getElementById('chartPendaftaran'), {
            type: 'bar',
            data: {
                labels: labelsPendaftaran,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: dataPendaftaran,
                    backgroundColor: 'rgba(16, 185, 129, 0.7)',
                    borderColor: 'rgba(5, 150, 105, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        // Grafik Gender
        new Chart(document.getElementById('chartGender'), {
            type: 'doughnut',
            data: {
                labels: labelsGender,
                datasets: [{
                    data: dataGender,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Grafik Zonasi
        new Chart(document.getElementById('chartZonasi'), {
            type: 'pie',
            data: {
                labels: labelsZonasi,
                datasets: [{
                    data: dataZonasi,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(249, 115, 22, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
