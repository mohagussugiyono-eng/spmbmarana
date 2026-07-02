<div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-white border-b border-slate-200">
            <tr class="text-left text-slate-500">
                <th class="px-5 py-4 font-black">No</th>
                <th class="px-5 py-4 font-black">Nomor</th>
                <th class="px-5 py-4 font-black">Nama</th>
                <th class="px-5 py-4 font-black">Umum</th>
                <th class="px-5 py-4 font-black">Agama</th>
                <th class="px-5 py-4 font-black">Total Tulis</th>
                <th class="px-5 py-4 font-black">Rata Tulis</th>
                <th class="px-5 py-4 font-black">Lisan</th>
                <th class="px-5 py-4 font-black">Psikotes</th>
                <th class="px-5 py-4 font-black">Total</th>
                <th class="px-5 py-4 font-black">Nilai Akhir</th>
                <th class="px-5 py-4 font-black">Status</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $loop->iteration }}</td>
                    <td class="px-5 py-4 font-bold text-emerald-700 whitespace-nowrap">{{ $item->nomor_pendaftaran }}
                    </td>
                    <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">{{ $item->nama_lengkap }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->nilai_pengetahuan_umum ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->nilai_pengetahuan_agama ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->total_nilai_tes_tulis ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->rata_rata_tes_tulis ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->nilai_lisan ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->nilai_psikotes ?? 0, 2) }}</td>
                    <td class="px-5 py-4 font-bold whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->total_nilai_keseluruhan ?? 0, 2) }}</td>
                    <td class="px-5 py-4 font-black text-slate-900 whitespace-nowrap">
                        {{ number_format($item->nilaiSeleksi->nilai_akhir ?? 0, 2) }}</td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if ($item->status_seleksi === 'Lulus')
                            <span
                                class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                Lulus
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                Tidak Lulus (Pembinaan)
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="px-5 py-10 text-center text-slate-500">
                        Belum ada data pengumuman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
