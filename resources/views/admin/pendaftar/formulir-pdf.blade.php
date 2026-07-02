<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir {{ $pendaftar->nomor_pendaftaran }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 14px;
            line-height: 1.25;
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
            margin-bottom: 4px;
        }

        .header h2 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .header h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .nomor-box {
            border: 1px solid #111827;
            padding: 8px;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .section-title {
            background: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 6px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            border: 1px solid #d1d5db;
            padding: 5px;
            vertical-align: top;
        }

        .label {
            width: 28%;
            font-weight: bold;
            background: #f9fafb;
        }

        .foto-box {
            width: 105px;
            height: 135px;
            border: 1px solid #111827;
            text-align: center;
            font-size: 10px;
            display: table-cell;
            vertical-align: middle;
        }

        .ttd-wrapper {
            margin-top: 35px;
            width: 100%;
        }

        .ttd {
            width: 230px;
            text-align: center;
            float: right;
        }

        .ttd-space {
            height: 60px;
        }

        .small {
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>FORMULIR PENDAFTARAN SPMB 2026</h1>
        <h2>MADRASAH ALIYAH RAUDLAH NAJIYAH</h2>
        <h3>Lengkong Bragung Guluk-Guluk Sumenep</h3>
    </div>

    <div class="nomor-box">
        Nomor Pendaftaran: {{ $pendaftar->nomor_pendaftaran }}
    </div>

    <table>
        <tr>
            <td style="width: 78%; vertical-align: top;">
                <div class="section-title">1. Data Identitas Murid</div>
                <table class="data-table">
                    <tr>
                        <td class="label">Nama Lengkap</td>
                        <td>{{ $pendaftar->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <td class="label">NISN</td>
                        <td>{{ $pendaftar->nisn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">NIK</td>
                        <td>{{ $pendaftar->nik }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor KK</td>
                        <td>{{ $pendaftar->nomor_kk }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tempat, Tanggal Lahir</td>
                        <td>
                            {{ $pendaftar->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($pendaftar->tanggal_lahir)->format('d-m-Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label">Jenis Kelamin</td>
                        <td>{{ $pendaftar->jenis_kelamin }}</td>
                    </tr>
                    <tr>
                        <td class="label">Agama</td>
                        <td>{{ $pendaftar->agama }}</td>
                    </tr>
                    <tr>
                        <td class="label">Anak ke-</td>
                        <td>{{ $pendaftar->anak_ke ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jumlah Saudara</td>
                        <td>{{ $pendaftar->jumlah_saudara ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Kewarganegaraan</td>
                        <td>{{ $pendaftar->kewarganegaraan }}</td>
                    </tr>
                    <tr>
                        <td class="label">Nomor HP/WA</td>
                        <td>{{ $pendaftar->nomor_hp }}</td>
                    </tr>
                    <tr>
                        <td class="label">Asal Zonasi</td>
                        <td>{{ $pendaftar->status_zonasi ?? '-' }}</td>
                    </tr>
                </table>
            </td>

            <td style="width: 22%; text-align: center; vertical-align: top;">
                @if ($pendaftar->dokumen && $pendaftar->dokumen->foto_diri)
                    <img src="{{ public_path('storage/' . $pendaftar->dokumen->foto_diri) }}"
                        style="width: 105px; height: 135px; object-fit: cover; border: 1px solid #111827;">
                    <p class="small">Foto 3x4</p>
                @else
                    <div class="foto-box">Foto 3x4</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">2. Data Alamat</div>
    <table class="data-table">
        <tr>
            <td class="label">Alamat Lengkap</td>
            <td>{{ $pendaftar->alamat->alamat_lengkap ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Desa/Kelurahan</td>
            <td>{{ $pendaftar->alamat->desa_kelurahan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kecamatan</td>
            <td>{{ $pendaftar->alamat->kecamatan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Kabupaten/Kota</td>
            <td>{{ $pendaftar->alamat->kabupaten_kota ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Provinsi</td>
            <td>{{ $pendaftar->alamat->provinsi ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">3. Data Pendidikan Asal</div>
    <table class="data-table">
        <tr>
            <td class="label">Asal Sekolah</td>
            <td>{{ $pendaftar->pendidikanAsal->asal_sekolah ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">NPSN Sekolah Asal</td>
            <td>{{ $pendaftar->pendidikanAsal->npsn_sekolah_asal ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Lulus</td>
            <td>{{ $pendaftar->pendidikanAsal->tahun_lulus ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nomor Ijazah / SKL</td>
            <td>{{ $pendaftar->pendidikanAsal->nomor_ijazah_skl ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">4. Data Wali</div>
    <table class="data-table">
        <tr>
            <td class="label">Nama Wali</td>
            <td>{{ $pendaftar->wali->nama_wali ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Status Wali</td>
            <td>{{ $pendaftar->wali->status_wali ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nomor HP Wali</td>
            <td>{{ $pendaftar->wali->nomor_hp_wali ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">5. Status Pendaftaran</div>
    <table class="data-table">
        <tr>
            <td class="label">Status Verifikasi</td>
            <td>{{ $pendaftar->status_verifikasi }}</td>
        </tr>
        <tr>
            <td class="label">Status Seleksi</td>
            <td>{{ $pendaftar->status_seleksi }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Daftar</td>
            <td>{{ $pendaftar->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <div class="ttd-wrapper">
        <div class="ttd">
            <p>Wali/Pendaftar</p>
            <div class="ttd-space"></div>
            <p>(................................)</p>
        </div>
    </div>
</body>

</html>
