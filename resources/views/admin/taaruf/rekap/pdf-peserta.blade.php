<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Ta'aruf Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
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
            font-size: 17px;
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
            padding: 5px;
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
        <h1>REKAP NILAI TA’ARUF SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
        <p>Total Peserta: {{ $rekapPeserta->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="35">Rank</th>
                <th width="105">Nomor Pendaftaran</th>
                <th>Nama Peserta</th>
                <th width="95">Kelompok</th>
                <th class="text-center" width="65">Total</th>
                <th class="text-center" width="65">Jumlah</th>
                <th class="text-center" width="65">Rata-rata</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($rekapPeserta as $item)
                <tr class="{{ $loop->iteration == 1 && $item->jumlah_nilai > 0 ? 'rank-1' : '' }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->pendaftar->nomor_pendaftaran }}</td>
                    <td>{{ $item->pendaftar->nama_lengkap }}</td>
                    <td>{{ $item->kelompok->nama_kelompok ?? '-' }}</td>
                    <td class="text-center">{{ number_format($item->total_nilai, 2) }}</td>
                    <td class="text-center">{{ $item->jumlah_nilai }}</td>
                    <td class="text-center">{{ number_format($item->rata_rata, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
