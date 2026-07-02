<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Juara Peserta Ta'aruf</title>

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

        .card {
            border: 1px solid #9ca3af;
            margin-bottom: 12px;
            padding: 10px;
            border-radius: 8px;
        }

        .rank-1 {
            background: #fef08a;
        }

        .rank-2 {
            background: #f3f4f6;
        }

        .rank-3 {
            background: #ffedd5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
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

        .name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .meta {
            margin: 3px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>JUARA PESERTA TA’ARUF SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
    </div>

    @forelse ($juaraPeserta as $item)
        <div class="card rank-{{ $loop->iteration }}">
            <p class="name">Juara {{ $loop->iteration }} - {{ $item->pendaftar->nama_lengkap }}</p>
            <p class="meta">Nomor Pendaftaran: {{ $item->pendaftar->nomor_pendaftaran }}</p>
            <p class="meta">Kelompok: {{ $item->kelompok->nama_kelompok ?? '-' }}</p>
            <p class="meta">
                Total Nilai: {{ number_format($item->total_nilai, 2) }} |
                Jumlah Nilai: {{ $item->jumlah_nilai }} |
                Rata-rata: {{ number_format($item->rata_rata, 2) }}
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Aspek</th>
                        <th class="text-center">Nilai</th>
                        <th>Panitia</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($item->nilai_detail->sortBy(fn($nilai) => $nilai->aspek->hari . '-' . $nilai->aspek->urutan) as $nilai)
                        <tr>
                            <td class="text-center">Hari {{ $nilai->aspek->hari }}</td>
                            <td>{{ $nilai->aspek->nama_aspek }}</td>
                            <td class="text-center">{{ number_format($nilai->nilai, 2) }}</td>
                            <td>{{ $nilai->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada rincian nilai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @empty
        <p>Belum ada data juara.</p>
    @endforelse
</body>

</html>
