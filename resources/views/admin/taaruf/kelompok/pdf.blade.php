<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $kelompok->nama_kelompok }}</title>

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

        .info {
            margin-bottom: 12px;
            border: 1px solid #9ca3af;
            padding: 8px;
            background: #f9fafb;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 2px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #e5e7eb;
            font-weight: bold;
        }

        table.data th,
        table.data td {
            border: 1px solid #9ca3af;
            padding: 6px;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .ketua-row {
            background: #fef08a;
            font-weight: bold;
        }

        .ttd {
            margin-top: 36px;
            width: 240px;
            float: right;
            text-align: center;
        }

        .ttd-space {
            height: 60px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>DAFTAR KELOMPOK TA’ARUF SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="25%"><strong>Nama Kelompok</strong></td>
                <td>: {{ $kelompok->nama_kelompok }}</td>
            </tr>
            <tr>
                <td><strong>Gender Kelompok</strong></td>
                <td>: {{ $kelompok->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td><strong>Jumlah Anggota</strong></td>
                <td>: {{ $kelompok->anggotas->count() }} peserta</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" width="50">No Urut</th>
                <th width="130">Nomor Pendaftaran</th>
                <th>Nama Peserta</th>
                <th class="text-center" width="100">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($kelompok->anggotas as $anggota)
                <tr class="{{ $anggota->is_ketua ? 'ketua-row' : '' }}">
                    <td class="text-center">{{ $anggota->nomor_urut }}</td>
                    <td>{{ $anggota->pendaftar->nomor_pendaftaran }}</td>
                    <td>{{ $anggota->pendaftar->nama_lengkap }}</td>
                    <td class="text-center">
                        {{ $anggota->is_ketua ? 'Ketua' : 'Anggota' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        <p>Panitia Ta’aruf SPMB 2026</p>
        <div class="ttd-space"></div>
        <p>(................................)</p>
    </div>
</body>

</html>
