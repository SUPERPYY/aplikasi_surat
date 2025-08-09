<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Penghasilan Orang Tua</title>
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
    @php
        function terbilang($angka) {
            $angka = abs($angka);
            $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
            $hasil = '';

            if ($angka < 12) {
                $hasil = ' ' . $baca[$angka];
            } elseif ($angka < 20) {
                $hasil = terbilang($angka - 10) . ' Belas';
            } elseif ($angka < 100) {
                $hasil = terbilang($angka / 10) . ' Puluh' . terbilang($angka % 10);
            } elseif ($angka < 200) {
                $hasil = ' Seratus' . terbilang($angka - 100);
            } elseif ($angka < 1000) {
                $hasil = terbilang($angka / 100) . ' Ratus' . terbilang($angka % 100);
            } elseif ($angka < 2000) {
                $hasil = ' Seribu' . terbilang($angka - 1000);
            } elseif ($angka < 1000000) {
                $hasil = terbilang($angka / 1000) . ' Ribu' . terbilang($angka % 1000);
            } elseif ($angka < 1000000000) {
                $hasil = terbilang($angka / 1000000) . ' Juta' . terbilang($angka % 1000000);
            }

            return trim($hasil);
        }

        $jumlah = (int) optional($item->suratPenghasilanOrtu)->penghasilan;
    @endphp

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
        <h4>SURAT KETERANGAN PENGHASILAN ORANG TUA</h4>
        <p><strong>Nomor: {{ optional($item->suratSelesai)->no_surat ?? '____/SKD/KPD/PB/I-2025' }}</strong></p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa Panjampang Bahagia Kecamatan Simpur Kabupaten Hulu Sungai Selatan, menerangkan dengan sebenarnya bahwa:</p>

        <table>
            <tr>
                <td style="width: 180px;">NIK</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->nik }}</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->nama }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>Tempat/Tanggal Lahir</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->tempat_lahir }},
                    {{ \Carbon\Carbon::parse(optional($item->suratPenghasilanOrtu)->tanggal_lahir)->translatedFormat('d-m-Y') }}
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->alamat }}</td>
            </tr>
        </table>

        <p>Nama tersebut di atas adalah putera/puteri dari:</p>

        <table>
            <tr>
                <td style="width: 180px;">NIK</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->nik_ortu }}</td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->nama_ortu }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->jenis_kelamin_ortu }}</td>
            </tr>
            <tr>
                <td>Tempat/Tanggal Lahir</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->tempat_lahir_ortu }},
                    {{ \Carbon\Carbon::parse(optional($item->suratPenghasilanOrtu)->tanggal_lahir_ortu)->translatedFormat('d-m-Y') }}
                </td>
            </tr>
            <tr>
                <td>Pekerjaan</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->pekerjaan_ortu }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ optional($item->suratPenghasilanOrtu)->alamat }}</td>
            </tr>
        </table>

        <p>
            Menurut sepengetahuan kami, orang tua yang namanya tersebut di atas adalah benar-benar mempunyai penghasilan kurang lebih
            <strong>Rp. {{ number_format($jumlah, 0, ',', '.') }},- ({{ ucwords(terbilang($jumlah)) }} Rupiah) per bulan.</strong>
        </p>

        <p>Demikian surat keterangan ini dibuat dan diberikan untuk diketahui dan dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <p>Panjampang Bahagia,
            {{ \Carbon\Carbon::parse(optional($item->suratPenghasilanOrtu)->updated_at)->translatedFormat('d F Y') }}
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