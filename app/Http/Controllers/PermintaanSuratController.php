<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SuratDuda;
use App\Models\SuratCerai;
use App\Models\SuratJanda;
use App\Models\SuratPisah;
use App\Models\SuratTanah;
use App\Models\SuratUsaha;
use App\Models\SuratYatim;
use App\Models\SuratHilang;
use App\Models\SuratPindah;
use Illuminate\Http\Request;
use App\Models\SuratBedaNama;
use App\Models\SuratDomisili;
use App\Models\SuratIkutOrtu;
use App\Models\SuratKematian;
use App\Models\SuratAhliWaris;
use App\Models\SuratIzinSuami;
use App\Models\SuratKelahiran;
use App\Models\SuratPerwalian;
use App\Models\PermintaanSurat;
use App\Models\SuratTidakMampu;
use App\Models\SuratRekomendasi;
use App\Models\SuratBelumBekerja;
use App\Models\SuratBelumMenikah;
use App\Models\SuratIzinOrangTua;
use App\Models\SuratPenghasilanOrtu;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PermintaanSuratNotification;
use App\Services\FonnteService;
use Illuminate\Notifications\DatabaseNotification;

class PermintaanSuratController extends Controller
{
    protected $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->fonnte = $fonnte;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Perangkat Desa hanya melihat surat yang diajukan
        if ($user->role_id == 1) {
            $query = PermintaanSurat::where('status', 'diajukan');
        } else {
            // Warga bisa melihat semua permintaannya, termasuk yang ditolak
            $query = PermintaanSurat::where('user_id', $user->id)
                ->whereIn('status', ['diajukan', 'ditolak']);
        }

        if ($request->has('search')) {
            $q = $request->search;
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('nik', 'like', "%$q%")
                    ->orWhere('nama', 'like', "%$q%")
                    ->orWhere('jenis_surat', 'like', "%$q%");
            });
        }

        $data = $query->latest()->paginate(5);

        return view('pages.permintaan-surat.index', compact('data'));
    }

    public function create()
    {
        return view('pages.permintaan-surat.pilih-surat');
    }

    public function createDomisili()
    {
        return view('pages.permintaan-surat.create-domisili');
    }

    public function createTidakMampu()
    {
        return view('pages.permintaan-surat.create-tidak-mampu');
    }

    public function createUsaha()
    {
        return view('pages.permintaan-surat.create-usaha');
    }

    public function createPenghasilanOrtu()
    {
        return view('pages.permintaan-surat.create-penghasilan-ortu');
    }

    public function createBelumBekerja()
    {
        return view('pages.permintaan-surat.create-belum-bekerja');
    }

    public function createBelumMenikah()
    {
        return view('pages.permintaan-surat.create-belum-menikah');
    }

    public function createCerai()
    {
        return view('pages.permintaan-surat.create-cerai');
    }

    public function createJanda()
    {
        return view('pages.permintaan-surat.create-janda');
    }

    public function createDuda()
    {
        return view('pages.permintaan-surat.create-duda');
    }

    public function createPisah()
    {
        return view('pages.permintaan-surat.create-pisah');
    }

    public function createYatim()
    {
        return view('pages.permintaan-surat.create-yatim');
    }

    public function createIkutOrtu()
    {
        return view('pages.permintaan-surat.create-ikut-ortu');
    }

    public function createIzinOrangTua()
    {
        return view('pages.permintaan-surat.create-izin-orang-tua');
    }

    public function createIzinSuami()
    {
        return view('pages.permintaan-surat.create-izin-suami');
    }

    public function createBedaNama()
    {
        return view('pages.permintaan-surat.create-beda-nama');
    }

    public function createKelahiran()
    {
        return view('pages.permintaan-surat.create-kelahiran');
    }

    public function createKematian()
    {
        return view('pages.permintaan-surat.create-kematian');
    }

    public function createPerwalian()
    {
        return view('pages.permintaan-surat.create-perwalian');
    }

    public function createPindah()
    {
        return view('pages.permintaan-surat.create-pindah');
    }

    public function createTanah()
    {
        return view('pages.permintaan-surat.create-tanah');
    }

    public function createAhliWaris()
    {
        return view('pages.permintaan-surat.create-ahli-waris');
    }

    public function createHilang()
    {
        return view('pages.permintaan-surat.create-hilang');
    }

    public function createRekomendasi()
    {
        return view('pages.permintaan-surat.create-rekomendasi');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|max:16',
            'nama' => 'required',
            'jenis_surat' => 'required|in:' . implode(',', [
                'Surat Keterangan Domisili',
                'Surat Keterangan Tidak Mampu',
                'Surat Keterangan Usaha',
                'Surat Keterangan Penghasilan Orang Tua',
                'Surat Keterangan Belum Bekerja',
                'Surat Keterangan Belum Menikah',
                'Surat Keterangan Cerai',
                'Surat Keterangan Janda',
                'Surat Keterangan Duda',
                'Surat Keterangan Pisah',
                'Surat Keterangan Yatim',
                'Surat Keterangan Ikut Orang Tua',
                'Surat Keterangan Izin Orang Tua',
                'Surat Keterangan Izin Suami',
                'Surat Keterangan Beda Nama',
                'Surat Keterangan Kelahiran',
                'Surat Keterangan Kematian',
                'Surat Keterangan Perwalian',
                'Surat Keterangan Pindah',
                'Surat Keterangan Tanah',
                'Surat Keterangan Ahli Waris',
                'Surat Keterangan Hilang',
                'Surat Keterangan Rekomendasi',
            ]),
        ]);

        $permintaan = PermintaanSurat::create([
            'user_id' => Auth::id(),
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jenis_surat' => $request->jenis_surat,
            'tanggal_pengajuan' => now(),
            'status' => 'diajukan',
        ]);

        // Pemetaan jenis surat ke model
        $models = [
            'Surat Keterangan Domisili' => SuratDomisili::class,
            'Surat Keterangan Tidak Mampu' => SuratTidakMampu::class,
            'Surat Keterangan Usaha' => SuratUsaha::class,
            'Surat Keterangan Penghasilan Orang Tua' => SuratPenghasilanOrtu::class,
            'Surat Keterangan Belum Bekerja' => SuratBelumBekerja::class,
            'Surat Keterangan Belum Menikah' => SuratBelumMenikah::class,
            'Surat Keterangan Cerai' => SuratCerai::class,
            'Surat Keterangan Janda' => SuratJanda::class,
            'Surat Keterangan Duda' => SuratDuda::class,
            'Surat Keterangan Pisah' => SuratPisah::class,
            'Surat Keterangan Yatim' => SuratYatim::class,
            'Surat Keterangan Ikut Orang Tua' => SuratIkutOrtu::class,
            'Surat Keterangan Izin Orang Tua' => SuratIzinOrangTua::class,
            'Surat Keterangan Izin Suami' => SuratIzinSuami::class,
            'Surat Keterangan Beda Nama' => SuratBedaNama::class,
            'Surat Keterangan Kelahiran' => SuratKelahiran::class,
            'Surat Keterangan Kematian' => SuratKematian::class,
            'Surat Keterangan Perwalian' => SuratPerwalian::class,
            'Surat Keterangan Pindah' => SuratPindah::class,
            'Surat Keterangan Tanah' => SuratTanah::class,
            'Surat Keterangan Ahli Waris' => SuratAhliWaris::class,
            'Surat Keterangan Hilang' => SuratHilang::class,
            'Surat Keterangan Rekomendasi' => SuratRekomendasi::class,
        ];

        // Ambil semua data input yang valid, kecuali file
        $data = $request->except(['lampiran_ktp', 'lampiran_kk', 'lampiran_pengantar']);

        // Tangani file upload
        if ($request->hasFile('lampiran_ktp')) {
            $data['lampiran_ktp'] = $request->file('lampiran_ktp')->store('lampiran/ktp', 'public');
        }

        if ($request->hasFile('lampiran_kk')) {
            $data['lampiran_kk'] = $request->file('lampiran_kk')->store('lampiran/kk', 'public');
        }

        if ($request->hasFile('lampiran_pengantar')) {
            $data['lampiran_pengantar'] = $request->file('lampiran_pengantar')->store('lampiran/pengantar', 'public');
        }

        // Tambahkan ID permintaan surat
        $data['permintaan_surat_id'] = $permintaan->id;

        // Ambil class model berdasarkan jenis_surat
        $modelClass = $models[$request->jenis_surat];

        // Buat surat spesifik
        $modelClass::create($data);

        // Kirim notifikasi ke semua admin
        $adminUsers = User::whereHas('role', fn($q) => $q->where('name', 'admin'))->get();

        foreach ($adminUsers as $admin) {
            $alreadyNotified = $admin->unreadNotifications()
                ->where('type', PermintaanSuratNotification::class)
                ->where('data->permintaan_surat_id', $permintaan->id)
                ->where('data->mode', 'baru')
                ->exists();

            if (!$alreadyNotified) {
                $admin->notify(new PermintaanSuratNotification($permintaan, 'baru'));
            }
        }

        // Kirim notifikasi WA
        $user = Auth::user();
        $message = "Halo, Bapak/Ibu {$user->name} 👋
        Permintaan Anda untuk surat {$request->jenis_surat} sedang kami proses. ⏳
        Terima kasih telah menggunakan layanan surat online desa kami. 🙏";
        // $this->fonnte->sendMessage($user->no_hp, $message);
        $this->fonnte->sendMessage('082152788329', $message);

        return redirect()->route('permintaan-surat.index')->with('success', 'Permintaan surat berhasil dikirim.');
    }

    public function edit($id)
    {
        $item = PermintaanSurat::with(['suratDomisili', 'suratTidakMampu', 'suratUsaha', 'suratPenghasilanOrtu', 'suratBelumBekerja', 'suratBelumMenikah', 'suratCerai', 'suratJanda', 'suratDuda', 'suratPisah', 'suratYatim', 'suratIkutOrtu', 'suratIzinOrangTua', 'suratIzinSuami', 'suratBedaNama', 'suratKelahiran', 'suratKematian', 'suratPerwalian', 'suratPindah', 'suratTanah', 'suratAhliWaris', 'suratHilang', 'suratRekomendasi'])->findOrFail($id);

        if (Auth::id() !== $item->user_id && Auth::user()->role_id != 1) {
            abort(403);
        }

        if ($item->jenis_surat == 'Surat Keterangan Domisili') {
            return view('pages.permintaan-surat.edit-domisili', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Tidak Mampu') {
            return view('pages.permintaan-surat.edit-tidak-mampu', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Usaha') {
            return view('pages.permintaan-surat.edit-usaha', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Penghasilan Orang Tua') {
            return view('pages.permintaan-surat.edit-penghasilan-ortu', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Belum Bekerja') {
            return view('pages.permintaan-surat.edit-belum-bekerja', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Belum Menikah') {
            return view('pages.permintaan-surat.edit-belum-menikah', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Cerai') {
            return view('pages.permintaan-surat.edit-cerai', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Janda') {
            return view('pages.permintaan-surat.edit-janda', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Duda') {
            return view('pages.permintaan-surat.edit-duda', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Pisah') {
            return view('pages.permintaan-surat.edit-pisah', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Yatim') {
            return view('pages.permintaan-surat.edit-yatim', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Ikut Orang Tua') {
            return view('pages.permintaan-surat.edit-ikut-ortu', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Izin Orang Tua') {
            return view('pages.permintaan-surat.edit-izin-orang-tua', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Izin Suami') {
            return view('pages.permintaan-surat.edit-izin-suami', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Beda Nama') {
            return view('pages.permintaan-surat.edit-beda-nama', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Kelahiran') {
            return view('pages.permintaan-surat.edit-kelahiran', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Kematian') {
            return view('pages.permintaan-surat.edit-kematian', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Perwalian') {
            return view('pages.permintaan-surat.edit-perwalian', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Pindah') {
            return view('pages.permintaan-surat.edit-pindah', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Tanah') {
            return view('pages.permintaan-surat.edit-tanah', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Ahli Waris') {
            return view('pages.permintaan-surat.edit-ahli-waris', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Hilang') {
            return view('pages.permintaan-surat.edit-hilang', compact('item'));
        } elseif ($item->jenis_surat == 'Surat Keterangan Rekomendasi') {
            return view('pages.permintaan-surat.edit-rekomendasi', compact('item'));
        }
        abort(404);
    }

    public function update(Request $request, $id)
    {
        $item = PermintaanSurat::with([
            'suratDomisili',
            'suratTidakMampu',
            'suratUsaha',
            'suratPenghasilanOrtu',
            'suratBelumBekerja',
            'suratBelumMenikah',
            'suratCerai',
            'suratJanda',
            'suratDuda',
            'suratPisah',
            'suratYatim',
            'suratIkutOrtu',
            'suratIzinOrangTua',
            'suratIzinSuami',
            'suratBedaNama',
            'suratKelahiran',
            'suratKematian',
            'suratPerwalian',
            'suratPindah',
            'suratTanah',
            'suratAhliWaris',
            'suratHilang',
            'suratRekomendasi'
        ])->findOrFail($id);

        if (Auth::id() !== $item->user_id && Auth::user()->role_id != 1) {
            abort(403);
        }

        if (!in_array($item->status, ['diajukan', 'ditolak'])) {
            return back()->with('error', 'Tidak bisa diubah karena sudah diproses.');
        }

        $request->validate([
            'nik' => 'required|max:16',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        $item->update($request->only(['nik', 'nama']));

        if ($item->status === 'ditolak') {
            $item->status = 'diajukan';
            $item->save();
        }

        $formData = $request->except(['_token', '_method']);

        // ✅ Tangani file upload dan hapus file lama jika diganti
        $lampiranFields = ['lampiran_ktp', 'lampiran_kk', 'lampiran_pengantar'];
        foreach ($lampiranFields as $field) {
            if ($request->hasFile($field)) {
                $relationName = $this->mapSuratRelation($item->jenis_surat);
                $oldFile = optional($item->{$relationName})->{$field};
                if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                    Storage::disk('public')->delete($oldFile);
                }

                $formData[$field] = $request->file($field)->store("lampiran/$field", 'public');
            }
        }

        // ✅ Update atau buat surat detail berdasarkan jenis surat
        $relation = $this->mapSuratRelation($item->jenis_surat);
        if ($relation && method_exists($item, $relation)) {
            $item->{$relation}()->updateOrCreate(
                ['permintaan_surat_id' => $item->id],
                $formData
            );
        }

        // ✅ Notifikasi admin
        $admins = User::where('role_id', 1)->get();
        foreach ($admins as $admin) {
            $existing = $admin->unreadNotifications()
                ->where('type', PermintaanSuratNotification::class)
                ->where('data->permintaan_surat_id', $item->id)
                ->first();

            $dataNotif = [
                'message' => 'Permintaan surat dari ' . $item->nama . ' telah diperbarui.',
                'url' => route('permintaan-surat.index', $item->id),
                'permintaan_surat_id' => $item->id,
                'mode' => 'update',
            ];

            if ($existing) {
                $existing->update([
                    'data' => $dataNotif,
                    'created_at' => now(),
                ]);
            } else {
                $admin->notify(new PermintaanSuratNotification($item, 'update'));
            }
        }

        return redirect()->route('permintaan-surat.index')
            ->with('success', 'Permintaan surat berhasil diperbarui.');
    }

    private function mapSuratRelation($jenisSurat)
    {
        return [
            'Surat Keterangan Domisili' => 'suratDomisili',
            'Surat Keterangan Tidak Mampu' => 'suratTidakMampu',
            'Surat Keterangan Usaha' => 'suratUsaha',
            'Surat Keterangan Penghasilan Orang Tua' => 'suratPenghasilanOrtu',
            'Surat Keterangan Belum Bekerja' => 'suratBelumBekerja',
            'Surat Keterangan Belum Menikah' => 'suratBelumMenikah',
            'Surat Keterangan Cerai' => 'suratCerai',
            'Surat Keterangan Janda' => 'suratJanda',
            'Surat Keterangan Duda' => 'suratDuda',
            'Surat Keterangan Pisah' => 'suratPisah',
            'Surat Keterangan Yatim' => 'suratYatim',
            'Surat Keterangan Ikut Orang Tua' => 'suratIkutOrtu',
            'Surat Keterangan Izin Orang Tua' => 'suratIzinOrangTua',
            'Surat Keterangan Izin Suami' => 'suratIzinSuami',
            'Surat Keterangan Beda Nama' => 'suratBedaNama',
            'Surat Keterangan Kelahiran' => 'suratKelahiran',
            'Surat Keterangan Kematian' => 'suratKematian',
            'Surat Keterangan Perwalian' => 'suratPerwalian',
            'Surat Keterangan Pindah' => 'suratPindah',
            'Surat Keterangan Tanah' => 'suratTanah',
            'Surat Keterangan Ahli Waris' => 'suratAhliWaris',
            'Surat Keterangan Hilang' => 'suratHilang',
            'Surat Keterangan Rekomendasi' => 'suratRekomendasi',
        ][$jenisSurat] ?? null;
    }

    public function destroy($id)
    {
        $item = PermintaanSurat::with(['suratDomisili', 'suratTidakMampu', 'suratUsaha', 'suratPenghasilanOrtu', 'suratBelumBekerja', 'suratBelumMenikah', 'suratCerai', 'suratJanda', 'suratDuda', 'suratPisah', 'suratYatim', 'suratIkutOrtu', 'suratIzinOrangTua', 'suratIzinSuami', 'suratBedaNama', 'suratKelahiran', 'suratKematian', 'suratPerwalian', 'suratPindah', 'suratTanah', 'suratAhliWaris', 'suratHilang', 'suratRekomendasi'])->findOrFail($id);

        if (Auth::id() !== $item->user_id && Auth::user()->role_id != 1) {
            abort(403);
        }

        if ($item->status !== 'diajukan') {
            return back()->with('error', 'Tidak bisa dihapus karena sudah diproses.');
        }

        if ($item->jenis_surat == 'Surat Keterangan Domisili' && $item->suratDomisili) {
            $item->suratDomisili->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Tidak Mampu' && $item->suratTidakMampu) {
            $item->suratTidakMampu->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Usaha' && $item->suratUsaha) {
            $item->suratUsaha->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Penghasilan Orang Tua' && $item->suratPengahasilanOrtu) {
            $item->suratPengahasilanOrtu->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Belum Bekerja' && $item->suratBelumBekerja) {
            $item->suratBelumBekerja->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Belum Menikah' && $item->suratBelumMenikah) {
            $item->suratBelumMenikah->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Cerai' && $item->suratCerai) {
            $item->suratCerai->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Janda' && $item->suratJanda) {
            $item->suratJanda->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Duda' && $item->suratDuda) {
            $item->suratDuda->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Pisah' && $item->suratPisah) {
            $item->suratPisah->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Yatim' && $item->suratYatim) {
            $item->suratYatim->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Ikut Orang Tua' && $item->suratIkutOrtu) {
            $item->suratIkutOrtu->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Izin Orang Tua' && $item->suratIzinOrangTua) {
            $item->suratIzinOrangTua->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Izin Suami' && $item->suratIzinSuami) {
            $item->suratIzinSuami->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Beda Nama' && $item->suratBedaNama) {
            $item->suratBedaNama->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Kelahiran' && $item->suratKelahiran) {
            $item->suratKelahiran->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Kematian' && $item->suratKematian) {
            $item->suratKematian->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Perwalian' && $item->suratPerwalian) {
            $item->suratPerwalian->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Pindah' && $item->suratPindah) {
            $item->suratPindah->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Tanah' && $item->suratTanah) {
            $item->suratTanah->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Ahli Waris' && $item->suratAhliWaris) {
            $item->suratAhliWaris->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Hilang' && $item->suratHilang) {
            $item->suratHilang->delete();
        } elseif ($item->jenis_surat == 'Surat Keterangan Rekomendasi' && $item->suratRekomendasi) {
            $item->suratRekomendasi->delete();
        }

        DatabaseNotification::where('data->permintaan_surat_id', $item->id)->delete();

        $item->delete();

        return redirect()->route('permintaan-surat.index')->with('success', 'Permintaan surat berhasil dihapus.');
    }
}
