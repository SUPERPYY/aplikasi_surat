<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Surat Keterangan Ahli Waris</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 50px;
            color: #000;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 4px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            width: 90px;
        }

        .header-text {
            flex: 1;
            text-align: center;
        }

        .header h3,
        .header p {
            margin: 2px 0;
        }

        h4.title {
            text-align: center;
            text-decoration: underline;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .footer {
            margin-top: 60px;
            text-align: right;
        }

        .ttd {
            margin-top: 80px;
            font-weight: bold;
        }

        @media print {
            body {
                margin: 0;
                font-size: 11pt;
            }

            .header,
            .title,
            .footer {
                page-break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr,
            td,
            th {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <img src="{{ asset('images/logohss.png') }}" alt="Logo" width="90" onerror="this.style.display='none'">
        </div>
        <div class="header-text">
            <h3>PEMERINTAH KABUPATEN HULU SUNGAI SELATAN</h3>
            <h3>KECAMATAN SIMPUR</h3>
            <h3>DESA PANJAMPANG BAHAGIA</h3>
            <p>Jl. Panjampang Bahagia RT 03 / II Kode Pos 71261</p>
        </div>
    </div>

    <!-- JUDUL -->
    <h4 class="title">LAPORAN SURAT KETERANGAN AHLI WARIS</h4>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Selesai</th>
                <th>No. Surat</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Agama</th>
                <th>Alamat</th>
                <th>NIK Almarhum</th>
                <th>Nama Almarhum</th>
                <th>Jenis Kelamin Almarhum</th>
                <th>Tempat, Tanggal Lahir Almarhum</th>
                <th>Agama Almarhum</th>
                <th>Alamat Almarhum</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($surat as $i => $item)
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>
                        {{ optional($item->permintaanSurat)?->tanggal_pengajuan
                            ? \Carbon\Carbon::parse($item->permintaanSurat->tanggal_pengajuan)->translatedFormat('d F Y')
                            : '-' }}
                    </td>
                    <td>
                        {{ optional($item->suratSelesai)?->tanggal_selesai
                            ? \Carbon\Carbon::parse($item->suratSelesai->tanggal_selesai)->translatedFormat('d F Y')
                            : '-' }}
                    </td>
                    <td>{{ $item->suratSelesai->no_surat ?? '-' }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->tempat_lahir }},
                        {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $item->agama }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->nik_alm }}</td>
                    <td>{{ $item->nama_alm }}</td>
                    <td>{{ $item->jenis_kelamin_alm }}</td>
                    <td>{{ $item->tempat_lahir_alm }},
                        {{ \Carbon\Carbon::parse($item->tanggal_lahir_alm)->format('d-m-Y') }}</td>
                    <td>{{ $item->agama_alm }}</td>
                    <td>{{ $item->alamat_alm }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="16" style="text-align: center;">Data surat ahli waris kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p>Panjampang Bahagia, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p><strong>Kepala Desa</strong></p>
        <div class="ttd">
            MUHAMMAD SYA’RAWI
        </div>
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>

</body>

</html>
