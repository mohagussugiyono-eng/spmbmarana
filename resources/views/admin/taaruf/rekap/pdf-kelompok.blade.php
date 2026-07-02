<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelompok Terbaik Ta'aruf</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 14px;
            line-height: 1.2;
        }

        .header h1,
        .header h2,
        .header h3,
        .header p {
            margin: 0;
            padding: 0;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .header h2 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .header h3 {
            font-size: 12px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #9ca3af;
            padding: 6px;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .rank-1 {
            background: #fef08a;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>KELOMPOK TERBAIK TA’ARUF SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="50">Rank</th>
                <th>Nama Kelompok</th>
                <th class="text-center" width="90">Gender</th>
                <th class="text-center" width="70">Anggota</th>
                <th class="text-center" width="70">Total</th>
                <th class="text-center" width="70">Jumlah</th>
                <th class="text-center" width="70">Rata-rata</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($rekapKelompok as $item)
                <tr class="{{ $loop->iteration == 1 && $item->jumlah_nilai > 0 ? 'rank-1' : '' }}">
                    <td class="text-center">{{ $item->jumlah_nilai > 0 ? $loop->iteration : '-' }}</td>
                    <td>{{ $item->kelompok->nama_kelompok }}</td>
                    <td class="text-center">{{ $item->kelompok->jenis_kelamin }}</td>
                    <td class="text-center">{{ $item->kelompok->anggotas_count }}</td>
                    <td class="text-center">{{ number_format($item->total_nilai, 2) }}</td>
                    <td class="text-center">{{ $item->jumlah_nilai }}</td>
                    <td class="text-center">{{ number_format($item->rata_rata, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data kelompok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br><br>

    @if ($rekapKelompok->first() && $rekapKelompok->first()->jumlah_nilai > 0)
        <h3>Rincian Nilai Kelompok Terbaik</h3>

        <table>
            <thead>
                <tr>
                    <th>Aspek</th>
                    <th class="text-center">Hari</th>
                    <th class="text-center">Nilai</th>
                    <th>Panitia</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rekapKelompok->first()->nilai_detail->sortBy(fn($nilai) => $nilai->aspek->hari . '-' . $nilai->aspek->urutan) as $nilai)
                    <tr>
                        <td>{{ $nilai->aspek->nama_aspek }}</td>
                        <td class="text-center">Hari {{ $nilai->aspek->hari }}</td>
                        <td class="text-center">{{ number_format($nilai->nilai, 2) }}</td>
                        <td>{{ $nilai->user->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>

</html>
