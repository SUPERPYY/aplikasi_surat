<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratDomisili;
use App\Models\SuratTidakMampu;
use App\Models\SuratUsaha;
use App\Models\SuratPenghasilanOrtu;
use App\Models\SuratBelumBekerja;
use App\Models\SuratBelumMenikah;
use App\Models\SuratCerai;
use App\Models\SuratJanda;
use App\Models\SuratDuda;
use App\Models\SuratPisah;
use App\Models\SuratYatim;
use App\Models\SuratIkutOrtu;
use App\Models\SuratIzinOrangTua;
use App\Models\SuratIzinSuami;
use App\Models\SuratBedaNama;
use App\Models\SuratKelahiran;
use App\Models\SuratKematian;
use App\Models\SuratPerwalian;
use App\Models\SuratPindah;
use App\Models\SuratTanah;
use App\Models\SuratAhliWaris;
use App\Models\SuratHilang;
use App\Models\SuratRekomendasi;

class LaporanSuratController extends Controller
{
    private function handleFilter(Request $request, $query)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhereHas('suratSelesai', function ($q2) use ($search) {
                        $q2->where('no_surat', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('year')) {
            $query->whereHas('permintaanSurat', function ($q) use ($request) {
                $q->whereYear('tanggal_pengajuan', $request->year);
            });
        }
        return $query;
    }

    private function renderIndex(Request $request, $modelClass, $viewName, $tablePartial, $perPage = 10)
    {
        $query = $modelClass::with(['permintaanSurat', 'suratSelesai']);
        $query = $this->handleFilter($request, $query);
        $surat = $query->paginate($perPage)->withQueryString();

        if ($request->ajax()) {
            return view($tablePartial, compact('surat'))->render();
        }
        return view($viewName, compact('surat'));
    }

    private function renderCetak(Request $request, $modelClass, $viewName)
    {
        $query = $modelClass::with(['permintaanSurat', 'suratSelesai']);
        $query = $this->handleFilter($request, $query);
        $surat = $query->get();

        return view($viewName, compact('surat'));
    }

    public function tidakMampu(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratTidakMampu::class,
            'pages.laporan_surat.tidak-mampu',
            'pages.laporan_surat.tidak-mampu-table',
            5
        );
    }

    public function cetakTidakMampu(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratTidakMampu::class,
            'pages.laporan_surat.cetak-tidak-mampu'
        );
    }

    public function domisili(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratDomisili::class,
            'pages.laporan_surat.domisili',
            'pages.laporan_surat.domisili-table',
            5
        );
    }

    public function cetakDomisili(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratDomisili::class,
            'pages.laporan_surat.cetak-domisili'
        );
    }

    public function usaha(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratUsaha::class,
            'pages.laporan_surat.usaha',
            'pages.laporan_surat.usaha-table',
            5
        );
    }

    public function cetakUsaha(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratUsaha::class,
            'pages.laporan_surat.cetak-usaha'
        );
    }

    public function penghasilanOrtu(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratPenghasilanOrtu::class,
            'pages.laporan_surat.penghasilan-ortu',
            'pages.laporan_surat.penghasilan-ortu-table',
            5
        );
    }

    public function cetakPenghasilanOrtu(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratPenghasilanOrtu::class,
            'pages.laporan_surat.cetak-penghasilan-ortu'
        );
    }

    public function belumBekerja(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratBelumBekerja::class,
            'pages.laporan_surat.belum-bekerja',
            'pages.laporan_surat.belum-bekerja-table',
            5
        );
    }

    public function cetakBelumBekerja(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratBelumBekerja::class,
            'pages.laporan_surat.cetak-belum-bekerja'
        );
    }

    public function belumMenikah(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratBelumMenikah::class,
            'pages.laporan_surat.belum-menikah',
            'pages.laporan_surat.belum-menikah-table',
            5
        );
    }

    public function cetakBelumMenikah(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratBelumMenikah::class,
            'pages.laporan_surat.cetak-belum-menikah'
        );
    }

    public function cerai(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratCerai::class,
            'pages.laporan_surat.cerai',
            'pages.laporan_surat.cerai-table',
            5
        );
    }

    public function cetakCerai(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratCerai::class,
            'pages.laporan_surat.cetak-cerai'
        );
    }

    public function janda(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratJanda::class,
            'pages.laporan_surat.janda',
            'pages.laporan_surat.janda-table',
            5
        );
    }

    public function cetakJanda(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratJanda::class,
            'pages.laporan_surat.cetak-janda'
        );
    }

    public function duda(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratDuda::class,
            'pages.laporan_surat.duda',
            'pages.laporan_surat.duda-table',
            5
        );
    }

    public function cetakDuda(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratDuda::class,
            'pages.laporan_surat.cetak-duda'
        );
    }

    public function pisah(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratPisah::class,
            'pages.laporan_surat.pisah',
            'pages.laporan_surat.pisah-table',
            5
        );
    }

    public function cetakPisah(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratPisah::class,
            'pages.laporan_surat.cetak-pisah'
        );
    }

    public function yatim(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratYatim::class,
            'pages.laporan_surat.yatim',
            'pages.laporan_surat.yatim-table',
            5
        );
    }

    public function cetakYatim(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratYatim::class,
            'pages.laporan_surat.cetak-yatim'
        );
    }

    public function ikutOrtu(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratIkutOrtu::class,
            'pages.laporan_surat.ikut-ortu',
            'pages.laporan_surat.ikut-ortu-table',
            5
        );
    }

    public function cetakIkutOrtu(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratIkutOrtu::class,
            'pages.laporan_surat.cetak-ikut-ortu'
        );
    }

    public function izinOrangTua(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratIzinOrangTua::class,
            'pages.laporan_surat.izin-orang-tua',
            'pages.laporan_surat.izin-orang-tua-table',
            5
        );
    }

    public function cetakIzinOrangTua(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratIzinOrangTua::class,
            'pages.laporan_surat.cetak-izin-orang-tua'
        );
    }

    public function izinSuami(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratIzinSuami::class,
            'pages.laporan_surat.izin-suami',
            'pages.laporan_surat.izin-suami-table',
            5
        );
    }

    public function cetakIzinSuami(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratIzinSuami::class,
            'pages.laporan_surat.cetak-izin-suami'
        );
    }

    public function bedaNama(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratBedaNama::class,
            'pages.laporan_surat.beda-nama',
            'pages.laporan_surat.beda-nama-table',
            5
        );
    }

    public function cetakBedaNama(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratBedaNama::class,
            'pages.laporan_surat.cetak-beda-nama'
        );
    }

    public function kelahiran(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratKelahiran::class,
            'pages.laporan_surat.kelahiran',
            'pages.laporan_surat.kelahiran-table',
            5
        );
    }

    public function cetakKelahiran(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratKelahiran::class,
            'pages.laporan_surat.cetak-kelahiran'
        );
    }

    public function kematian(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratKematian::class,
            'pages.laporan_surat.kematian',
            'pages.laporan_surat.kematian-table',
            5
        );
    }

    public function cetakKematian(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratKematian::class,
            'pages.laporan_surat.cetak-kematian'
        );
    }

    public function perwalian(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratPerwalian::class,
            'pages.laporan_surat.perwalian',
            'pages.laporan_surat.perwalian-table',
            5
        );
    }

    public function cetakPerwalian(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratPerwalian::class,
            'pages.laporan_surat.cetak-perwalian'
        );
    }

    public function pindah(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratPindah::class,
            'pages.laporan_surat.pindah',
            'pages.laporan_surat.pindah-table',
            5
        );
    }

    public function cetakPindah(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratPindah::class,
            'pages.laporan_surat.cetak-pindah'
        );
    }

    public function tanah(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratTanah::class,
            'pages.laporan_surat.tanah',
            'pages.laporan_surat.tanah-table',
            5
        );
    }

    public function cetakTanah(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratTanah::class,
            'pages.laporan_surat.cetak-tanah'
        );
    }

    public function ahliWaris(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratAhliWaris::class,
            'pages.laporan_surat.ahli-waris',
            'pages.laporan_surat.ahli-waris-table',
            5
        );
    }

    public function cetakAhliWaris(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratAhliWaris::class,
            'pages.laporan_surat.cetak-ahli-waris'
        );
    }

    public function hilang(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratHilang::class,
            'pages.laporan_surat.hilang',
            'pages.laporan_surat.hilang-table',
            5
        );
    }

    public function cetakHilang(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratHilang::class,
            'pages.laporan_surat.cetak-hilang'
        );
    }

    public function rekomendasi(Request $request)
    {
        return $this->renderIndex(
            $request,
            SuratRekomendasi::class,
            'pages.laporan_surat.rekomendasi',
            'pages.laporan_surat.rekomendasi-table',
            5
        );
    }

    public function cetakRekomendasi(Request $request)
    {
        return $this->renderCetak(
            $request,
            SuratRekomendasi::class,
            'pages.laporan_surat.cetak-rekomendasi'
        );
    }
}
