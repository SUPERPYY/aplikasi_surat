<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Ikut Orang Tua</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 50px;
            line-height: 1.6;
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
            /* lebar tetap untuk logo */
        }

        .header-text {
            flex: 1;
            text-align: center;
        }

        .header h3,
        .header p {
            margin: 2px 0;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .title h4 {
            text-decoration: underline;
            margin-bottom: 0;
        }

        .title p {
            margin-top: 0;
        }

        .content {
            margin-left: 60px;
            margin-right: 60px;
        }

        table {
            margin-top: 10px;
        }

        table td {
            padding: 4px 8px;
            vertical-align: top;
        }

        .footer {
            margin-top: 50px;
            text-align: right;
            margin-right: 60px;
        }

        .ttd {
            margin-top: 80px;
            font-weight: bold;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                font-size: 10pt;
            }

            html,
            body {
                height: 100%;
                overflow: hidden;
            }

            .header,
            .title,
            .content,
            .footer {
                page-break-inside: avoid;
            }

            table,
            tr,
            td {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="logo">
            <img src="{{ asset('images/logohss.png') }}" alt="Logo" width="90">
        </div>
        <div class="header-text">
            <h3>PEMERINTAH KABUPATEN HULU SUNGAI SELATAN</h3>
            <h3>KECAMATAN SIMPUR</h3>
            <h3>DESA PANJAMPANG BAHAGIA</h3>
            <p>Jl. Panjampang Bahagia RT 03 / II Kode Pos 71261</p>
        </div>
    </div>

    <div class="title">
        <h4>SURAT KETERANGAN IKUT ORANG TUA</h4>
        <p><strong>Nomor: {{ optional($item->suratSelesai)->no_surat ?? '____/SKD/KPD/PB/I-2025' }}</strong></p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa Panjampang Bahagia Kecamatan Simpur Kabupaten Hulu Sungai
            Selatan, menerangkan dengan sebenarnya bahwa:</p>

        <table>
            <tr>
                <td style="width: 180px;">NIK</td>
                <td>: {{ optional($item->suratIkutOrtu)->nik }}</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: {{ optional($item->suratIkutOrtu)->nama }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ optional($item->suratIkutOrtu)->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>Tempat/Tanggal Lahir</td>
                <td>: {{ optional($item->suratIkutOrtu)->tempat_lahir }},
                    {{ \Carbon\Carbon::parse(optional($item->suratIkutOrtu)->tanggal_lahir)->translatedFormat('d-m-Y') }}
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ optional($item->suratIkutOrtu)->alamat }}</td>
            </tr>
        </table>

        <p>Masih Ikut Orang Tua dan Terdaftar dalam Kartu Keluarga tersebut diatas dengan atas nama Kepala Keluarga tersebut dibawah ini:</p>

        <table>
            <tr>
                <td style="width: 180px;">Nomor KK</td>
                <td>: {{ optional($item->suratIkutOrtu)->no_kk }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>: {{ optional($item->suratIkutOrtu)->nik_ortu }}</td>
            </tr>
            <tr>
                <td>Nama Kepala Keluarga</td>
                <td>: {{ optional($item->suratIkutOrtu)->nama_ortu }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ optional($item->suratIkutOrtu)->jenis_kelamin_ortu }}</td>
            </tr>
            <tr>
                <td>Tempat/Tanggal Lahir</td>
                <td>: {{ optional($item->suratIkutOrtu)->tempat_lahir_ortu }},
                    {{ \Carbon\Carbon::parse(optional($item->suratIkutOrtu)->tanggal_lahir_ortu)->translatedFormat('d-m-Y') }}
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ optional($item->suratIkutOrtu)->alamat }}</td>
            </tr>
        </table>

        <p>Demikian surat keterangan ini dibuat dan diberikan untuk diketahui dan dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <p>Panjampang Bahagia,
            {{ \Carbon\Carbon::parse(optional($item->suratIkutOrtu)->updated_at)->translatedFormat('d F Y') }}
        </p>
        <p><strong>Kepala Desa</strong></p>
        <div class="ttd">
            {{ optional($item->suratSelesai)->tanda_tangan ?? 'NAMA KEPALA DESA' }}
        </div>
    </div>

    <script type="text/javascript">
        window.print();
    </script>

</body>

</html>
