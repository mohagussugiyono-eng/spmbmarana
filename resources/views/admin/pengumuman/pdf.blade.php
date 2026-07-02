<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengumuman SPMB {{ $jenisKelamin }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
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
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .header h2 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .header h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 11px;
            margin-top: 0;
        }

        .meta {
            margin-bottom: 10px;
            font-size: 11px;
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

        .status-lulus {
            font-weight: bold;
            color: #047857;
        }

        .status-pembinaan {
            font-weight: bold;
            color: #b91c1c;
        }

        .ttd {
            margin-top: 36px;
            width: 260px;
            float: right;
            text-align: center;
            font-size: 11px;
        }

        .ttd-space {
            height: 70px;
        }

        .nama {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>PENGUMUMAN HASIL SELEKSI SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
        <p>Kelompok: {{ $jenisKelamin }}</p>
    </div>

    <div class="meta">
        <strong>Total peserta:</strong> {{ $pendaftars->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="20">No</th>
                <th width="85">Nomor</th>
                <th>Nama</th>
                <th class="text-center" width="42">Umum</th>
                <th class="text-center" width="42">Agama</th>
                <th class="text-center" width="42">Bahasa</th>
                <th class="text-center" width="50">Baca Tulis</th>
                <th class="text-center" width="45">Psikotes</th>
                <th class="text-center" width="50">Nilai Akhir</th>
                <th class="text-center" width="85">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendaftars as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nomor_pendaftaran }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_pengetahuan_umum ?? 0, 2) }}
                    </td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_pengetahuan_agama ?? 0, 2) }}
                    </td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_bahasa ?? 0, 2) }}</td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_baca_tulis ?? 0, 2) }}</td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_psikotes ?? 0, 2) }}</td>
                    <td class="text-center">{{ number_format($item->nilaiSeleksi->nilai_akhir ?? 0, 2) }}</td>
                    <td class="text-center">
                        @if ($item->status_seleksi === 'Lulus')
                            <span class="status-lulus">Tuntas</span>
                        @else
                            <span class="status-pembinaan">Tidak Tuntas (Pembinaan)</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Belum ada data pengumuman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        <p>Panitia SPMB 2026 Marana</p>
        <div class="ttd-space"></div>
        <p class="nama">{{ $setting->nama_penandatangan ?? '................................' }}</p>
    </div>
</body>

</html>
