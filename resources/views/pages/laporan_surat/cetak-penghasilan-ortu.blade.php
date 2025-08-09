<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Surat Keterangan Penghasilan Orang Tua</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 50px;
            line-height: 1.5;
            color: #000;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 4px solid black;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            flex: 0 0 90px;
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
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
        }

        .ttd {
            margin-top: 80px;
            font-weight: bold;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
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
    <h4 class="title">LAPORAN SURAT KETERANGAN PENGHASILAN ORANG TUA</h4>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Pengajuan</th>
                <th>Tgl Selesai</th>
                <th>No. Surat</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jk</th>
                <th>TTL</th>
                <th>NIK Ortu</th>
                <th>Nama Ortu</th>
                <th>Jk Ortu</th>
                <th>TTL Ortu</th>
                <th>Pekerjaan</th>
                <th>Penghasilan</th>
                <th>Alamat</th>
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
                    <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $item->nik_ortu }}</td>
                    <td>{{ $item->nama_ortu }}</td>
                    <td>{{ $item->jenis_kelamin_ortu }}</td>
                    <td>{{ $item->tempat_lahir_ortu }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir_ortu)->format('d-m-Y') }}</td>
                    <td>{{ $item->pekerjaan_ortu }}</td>
                    <td>{{ $item->penghasilan }}</td>
                    <td>{{ $item->alamat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="15" style="text-align: center;">Data surat penghasilan orang tua tidak tersedia.</td>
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
