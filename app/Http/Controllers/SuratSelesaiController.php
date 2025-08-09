<?php

namespace App\Http\Controllers;

use App\Models\SuratSelesai;
use Illuminate\Http\Request;
use App\Models\PermintaanSurat;
use Illuminate\Support\Facades\Auth;

use App\Notifications\SuratStatusNotification;
use App\Services\FonnteService;

// use App\Notifications\SuratSelesaiNotification;

class SuratSelesaiController extends Controller
{
    protected $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->fonnte = $fonnte;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = PermintaanSurat::with('suratSelesai')
            ->where('status', 'selesai');

        if ($user->role !== 'Perangkat Desa' && $user->role_id != 1) {
            $query->where('user_id', $user->id);
        }

        if ($request->has('search')) {
            $q = $request->search;
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('nik', 'like', "%$q%")
                    ->orWhere('nama', 'like', "%$q%")
                    ->orWhere('jenis_surat', 'like', "%$q%");
            });
        }

        if ($request->has('year') && $request->year != '') {
            $query->whereYear('created_at', $request->year);
        }

        $data = $query->latest()->paginate(5);

        if ($request->ajax()) {
            return view('pages.surat-selesai.index-table', compact('data'))->render();
        }

        return view('pages.surat-selesai.index', compact('data'));
    }

    public function formKonfirmasi($id, $jenis)
    {
        $slugToJenisMap = [
            'domisili' => 'Surat Keterangan Domisili',
            'tidak-mampu' => 'Surat Keterangan Tidak Mampu',
            'usaha' => 'Surat Keterangan Usaha',
            'penghasilan-ortu' => 'Surat Keterangan Penghasilan Orang Tua',
            'belum-bekerja' => 'Surat Keterangan Belum Bekerja',
            'belum-menikah' => 'Surat Keterangan Belum Menikah',
            'cerai' => 'Surat Keterangan Cerai',
            'janda' => 'Surat Keterangan Janda',
            'duda' => 'Surat Keterangan Duda',
            'pisah' => 'Surat Keterangan Pisah',
            'yatim' => 'Surat Keterangan Yatim',
            'ikut-ortu' => 'Surat Keterangan Ikut Orang Tua',
            'izin-orang-tua' => 'Surat Keterangan Izin Orang Tua',
            'izin-suami' => 'Surat Keterangan Izin Suami',
            'beda-nama' => 'Surat Keterangan Beda Nama',
            'kelahiran' => 'Surat Keterangan Kelahiran',
            'kematian' => 'Surat Keterangan Kematian',
            'perwalian' => 'Surat Keterangan Perwalian',
            'pindah' => 'Surat Keterangan Pindah',
            'tanah' => 'Surat Keterangan Tanah',
            'ahli-waris' => 'Surat Keterangan Ahli Waris',
            'hilang' => 'Surat Keterangan Hilang',
            'rekomendasi' => 'Surat Keterangan Rekomendasi',
        ];

        $fullJenis = $slugToJenisMap[$jenis] ?? abort(404);

        $permintaan = PermintaanSurat::where('id', $id)
            ->where('jenis_surat', $fullJenis)
            ->firstOrFail();

        return view("pages.permintaan-surat.konfirmasi-{$jenis}", compact('permintaan'));
    }


    public function konfirmasiSurat(Request $request, $id)
    {
        $permintaan = PermintaanSurat::findOrFail($id);
        $action = $request->input('action');

        if ($action === 'reject') {
            $permintaan->update(['status' => 'ditolak']);

            // Kirim notifikasi WA ditolak
            $permintaan->user->notify(new SuratStatusNotification($permintaan->jenis_surat, 'ditolak'));

            // Kirim notifikasi WA
            $user = $permintaan->user;
            $message = "Halo, Bapak/Ibu {$user->name} 👋
            Mohon maaf, permintaan Anda untuk surat {$permintaan->jenis_surat} telah ❌ DITOLAK oleh perangkat desa.
            Silakan periksa kembali data atau hubungi petugas untuk informasi lebih lanjut.
            Terima kasih telah menggunakan layanan surat online desa kami. 🙏";
            // $this->fonnte->sendMessage($user->no_hp, $message);
            $this->fonnte->sendMessage('082152788329', $message); // testing

            return redirect()
                ->route('permintaan-surat.index')
                ->with('success', 'Permintaan ' . strtolower($permintaan->jenis_surat) . ' berhasil ditolak.');
        }

        if ($action === 'confirm') {
            $this->validateKonfirmasi($request);
            $this->cekStatusDanDuplikat($permintaan);

            SuratSelesai::create([
                'permintaan_id' => $permintaan->id,
                'tanda_tangan' => $request->tanda_tangan,
                'no_surat' => $request->no_surat,
                'nik' => $permintaan->nik,
                'nama' => $permintaan->nama,
                'jenis_surat' => $permintaan->jenis_surat,
                'tanggal_selesai' => now(),
                'status' => 'selesai',
            ]);

            $permintaan->update(['status' => 'selesai']);

            // Kirim notifikasi WA disetujui
            $permintaan->user->notify(new SuratStatusNotification($permintaan->jenis_surat, 'disetujui'));

            // Kirim notifikasi WA
            $user = $permintaan->user;
            $message = "Halo, Bapak/Ibu {$user->name} 👋
            Permintaan Anda untuk surat {$permintaan->jenis_surat} telah ✅ DISETUJUI oleh perangkat desa.
            Silakan datang ke kantor desa untuk pengambilan atau ikuti petunjuk selanjutnya di aplikasi.
            Terima kasih telah menggunakan layanan surat online desa kami. 🙏";
            // $this->fonnte->sendMessage($user->no_hp, $message);
            $this->fonnte->sendMessage('082152788329', $message); // testing

            return redirect()
                ->route('surat-selesai.index')
                ->with('success', 'Surat keterangan ' . strtolower($permintaan->jenis_surat) . ' berhasil dikonfirmasi.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }


    public function cetakDomisili($id)
    {
        $item = PermintaanSurat::with(['suratDomisili', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-domisili', compact('item'));
    }

    public function cetakTidakMampu($id)
    {
        $item = PermintaanSurat::with(['suratTidakMampu', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-tidak-mampu', compact('item'));
    }

    public function cetakUsaha($id)
    {
        $item = PermintaanSurat::with(['suratUsaha', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-usaha', compact('item'));
    }

    public function cetakPenghasilanOrtu($id)
    {
        $item = PermintaanSurat::with(['suratPenghasilanOrtu', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-penghasilan-ortu', compact('item'));
    }

    public function cetakBelumBekerja($id)
    {
        $item = PermintaanSurat::with(['suratBelumBekerja', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-belum-bekerja', compact('item'));
    }

    public function cetakBelumMenikah($id)
    {
        $item = PermintaanSurat::with(['suratBelumMenikah', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-belum-menikah', compact('item'));
    }

    public function cetakCerai($id)
    {
        $item = PermintaanSurat::with(['suratCerai', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-cerai', compact('item'));
    }

    public function cetakJanda($id)
    {
        $item = PermintaanSurat::with(['suratJanda', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-janda', compact('item'));
    }

    public function cetakDuda($id)
    {
        $item = PermintaanSurat::with(['suratDuda', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-duda', compact('item'));
    }

    public function cetakPisah($id)
    {
        $item = PermintaanSurat::with(['suratPisah', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-pisah', compact('item'));
    }

    public function cetakYatim($id)
    {
        $item = PermintaanSurat::with(['suratYatim', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-yatim', compact('item'));
    }

    public function cetakIkutOrtu($id)
    {
        $item = PermintaanSurat::with(['suratIkutOrtu', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-ikut-ortu', compact('item'));
    }

    public function cetakIzinOrangTua($id)
    {
        $item = PermintaanSurat::with(['suratIzinOrangTua', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-izin-orang-tua', compact('item'));
    }

    public function cetakIzinSuami($id)
    {
        $item = PermintaanSurat::with(['suratIzinSuami', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-izin-suami', compact('item'));
    }

    public function cetakBedaNama($id)
    {
        $item = PermintaanSurat::with(['suratBedaNama', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-beda-nama', compact('item'));
    }

    public function cetakKelahiran($id)
    {
        $item = PermintaanSurat::with(['suratKelahiran', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-kelahiran', compact('item'));
    }

    public function cetakKematian($id)
    {
        $item = PermintaanSurat::with(['suratKematian', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-kematian', compact('item'));
    }

    public function cetakPerwalian($id)
    {
        $item = PermintaanSurat::with(['suratPerwalian', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-perwalian', compact('item'));
    }

    public function cetakPindah($id)
    {
        $item = PermintaanSurat::with(['suratPindah', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-pindah', compact('item'));
    }

    public function cetakTanah($id)
    {
        $item = PermintaanSurat::with(['suratTanah', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-tanah', compact('item'));
    }

    public function cetakAhliWaris($id)
    {
        $item = PermintaanSurat::with(['suratAhliWaris', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-ahli-waris', compact('item'));
    }

    public function cetakHilang($id)
    {
        $item = PermintaanSurat::with(['suratHilang', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-hilang', compact('item'));
    }

    public function cetakRekomendasi($id)
    {
        $item = PermintaanSurat::with(['suratRekomendasi', 'suratSelesai'])->findOrFail($id);
        return view('pages.surat-selesai.cetak-rekomendasi', compact('item'));
    }

    protected function validateKonfirmasi(Request $request)
    {
        $request->validate([
            'tanda_tangan' => 'required|string',
            'no_surat' => 'required|string',
        ], [
            'tanda_tangan.required' => 'Tanda tangan wajib diisi.',
            'no_surat.required' => 'Nomor surat wajib diisi.',
        ]);
    }

    // --- Helper method untuk cek status dan duplikat ---
    protected function cekStatusDanDuplikat(PermintaanSurat $permintaan)
    {
        if ($permintaan->status !== 'diajukan') {
            abort(400, 'Surat sudah dikonfirmasi sebelumnya.');
        }

        if ($permintaan->suratSelesai) {
            abort(400, 'Data surat selesai sudah ada.');
        }
    }
}