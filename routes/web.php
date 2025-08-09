<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanSuratController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SuratSelesaiController;
use App\Http\Controllers\PermintaanSuratController;

/*
|--------------------------------------------------------------------------
| AUTHENTIKASI
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('role:Perangkat Desa,Warga');

/*
|--------------------------------------------------------------------------
| MANAJEMEN PENDUDUK (Admin Saja)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Perangkat Desa'])->group(function () {
    Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
    Route::get('/penduduk/create', [PendudukController::class, 'create']);
    Route::get('/penduduk/cetak', [PendudukController::class, 'cetak'])->name('penduduk.cetak');
    Route::get('/penduduk/{id}', [PendudukController::class, 'edit']);
    Route::post('/penduduk', [PendudukController::class, 'store']);
    Route::put('/penduduk/{id}', [PendudukController::class, 'update']);
    Route::delete('/penduduk/{id}', [PendudukController::class, 'destroy']);

    Route::get('/account-list', [UserController::class, 'account_list_view']);
    Route::get('/account-request', [UserController::class, 'account_request_view']);
    Route::post('/account-request/approval/{id}', [UserController::class, 'account_approval']);
});

/*
|--------------------------------------------------------------------------
| PROFIL & PASSWORD (Admin & User)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Perangkat Desa,Warga'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile_view']);
    Route::post('/profile/{id}', [UserController::class, 'update_profile']);

    Route::get('/change-password', [UserController::class, 'change_password_view']);
    Route::post('/change-password/{id}', [UserController::class, 'change_password']);
});

/*
|--------------------------------------------------------------------------
| PERMINTAAN SURAT (Semua Role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('permintaan-surat')->name('permintaan-surat.')->group(function () {
    Route::get('/', [PermintaanSuratController::class, 'index'])->name('index');
    Route::get('/create', [PermintaanSuratController::class, 'create'])->name('create');
    Route::post('/', [PermintaanSuratController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [PermintaanSuratController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PermintaanSuratController::class, 'update'])->name('update');
    Route::delete('/{id}', [PermintaanSuratController::class, 'destroy'])->name('destroy');

    // Halaman pemilihan jenis surat oleh warga
    Route::get('/pilih', function () {
        return view('pages.dashboard.user');
    })->name('pilih');

    Route::get('/domisili/create', [PermintaanSuratController::class, 'createDomisili'])->name('domisili.create');
    Route::get('/tidak-mampu/create', [PermintaanSuratController::class, 'createTidakMampu'])->name('tidak-mampu.create');
    Route::get('/usaha/create', [PermintaanSuratController::class, 'createUsaha'])->name('usaha.create');
    Route::get('/penghasilan-ortu/create', [PermintaanSuratController::class, 'createPenghasilanOrtu'])->name('penghasilan-ortu.create');
    Route::get('/belum-bekerja/create', [PermintaanSuratController::class, 'createBelumBekerja'])->name('belum-bekerja.create');
    Route::get('/belum-menikah/create', [PermintaanSuratController::class, 'createBelumMenikah'])->name('belum-menikah.create');
    Route::get('/cerai/create', [PermintaanSuratController::class, 'createCerai'])->name('cerai.create');
    Route::get('/janda/create', [PermintaanSuratController::class, 'createJanda'])->name('janda.create');
    Route::get('/duda/create', [PermintaanSuratController::class, 'createDuda'])->name('duda.create');
    Route::get('/pisah/create', [PermintaanSuratController::class, 'createPisah'])->name('pisah.create');
    Route::get('/yatim/create', [PermintaanSuratController::class, 'createYatim'])->name('yatim.create');
    Route::get('/ikut-ortu/create', [PermintaanSuratController::class, 'createIkutOrtu'])->name('ikut-ortu.create');
    Route::get('/izin-orang-tua/create', [PermintaanSuratController::class, 'createIzinOrangTua'])->name('izin-orang-tua.create');
    Route::get('/izin-suami/create', [PermintaanSuratController::class, 'createIzinSuami'])->name('izin-suami.create');
    Route::get('/beda-nama/create', [PermintaanSuratController::class, 'createBedaNama'])->name('beda-nama.create');
    Route::get('/kelahiran/create', [PermintaanSuratController::class, 'createKelahiran'])->name('kelahiran.create');
    Route::get('/kematian/create', [PermintaanSuratController::class, 'createKematian'])->name('kematian.create');
    Route::get('/perwalian/create', [PermintaanSuratController::class, 'createPerwalian'])->name('perwalian.create');
    Route::get('/pindah/create', [PermintaanSuratController::class, 'createPindah'])->name('pindah.create');
    Route::get('/tanah/create', [PermintaanSuratController::class, 'createTanah'])->name('tanah.create');
    Route::get('/ahli-waris/create', [PermintaanSuratController::class, 'createAhliWaris'])->name('ahli-waris.create');
    Route::get('/hilang/create', [PermintaanSuratController::class, 'createHilang'])->name('hilang.create');
    Route::get('/rekomendasi/create', [PermintaanSuratController::class, 'createRekomendasi'])->name('rekomendasi.create');
});

/*
|--------------------------------------------------------------------------
| SURAT SELESAI (Admin & User)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('surat-selesai')->name('surat-selesai.')->group(function () {
    Route::get('/', [SuratSelesaiController::class, 'index'])->middleware('role:Perangkat Desa,Warga')->name('index');
    Route::get('/{id}/cetak-domisili', [SuratSelesaiController::class, 'cetakDomisili'])->name('cetak.domisili');
    Route::get('/{id}/cetak-tidak-mampu', [SuratSelesaiController::class, 'cetakTidakMampu'])->name('cetak.tidak-mampu');
    Route::get('/{id}/cetak-usaha', [SuratSelesaiController::class, 'cetakUsaha'])->name('cetak.usaha');
    Route::get('/{id}/cetak-penghasilan-ortu', [SuratSelesaiController::class, 'cetakPenghasilanOrtu'])->name('cetak.penghasilan-ortu');
    Route::get('/{id}/cetak-belum-bekerja', [SuratSelesaiController::class, 'cetakBelumBekerja'])->name('cetak.belum-bekerja');
    Route::get('/{id}/cetak-belum-menikah', [SuratSelesaiController::class, 'cetakBelumMenikah'])->name('cetak.belum-menikah');
    Route::get('/{id}/cetak-cerai', [SuratSelesaiController::class, 'cetakCerai'])->name('cetak.cerai');
    Route::get('/{id}/cetak-janda', [SuratSelesaiController::class, 'cetakJanda'])->name('cetak.janda');
    Route::get('/{id}/cetak-duda', [SuratSelesaiController::class, 'cetakDuda'])->name('cetak.duda');
    Route::get('/{id}/cetak-pisah', [SuratSelesaiController::class, 'cetakPisah'])->name('cetak.pisah');
    Route::get('/{id}/cetak-yatim', [SuratSelesaiController::class, 'cetakYatim'])->name('cetak.yatim');
    Route::get('/{id}/cetak-ikut-ortu', [SuratSelesaiController::class, 'cetakIkutOrtu'])->name('cetak.ikut-ortu');
    Route::get('/{id}/cetak-izin-orang-tua', [SuratSelesaiController::class, 'cetakIzinOrangTua'])->name('cetak.izin-orang-tua');
    Route::get('/{id}/cetak-izin-suami', [SuratSelesaiController::class, 'cetakIzinSuami'])->name('cetak.izin-suami');
    Route::get('/{id}/cetak-beda-nama', [SuratSelesaiController::class, 'cetakBedaNama'])->name('cetak.beda-nama');
    Route::get('/{id}/cetak-kelahiran', [SuratSelesaiController::class, 'cetakKelahiran'])->name('cetak.kelahiran');
    Route::get('/{id}/cetak-kematian', [SuratSelesaiController::class, 'cetakKematian'])->name('cetak.kematian');
    Route::get('/{id}/cetak-perwalian', [SuratSelesaiController::class, 'cetakPerwalian'])->name('cetak.perwalian');
    Route::get('/{id}/cetak-pindah', [SuratSelesaiController::class, 'cetakPindah'])->name('cetak.pindah');
    Route::get('/{id}/cetak-tanah', [SuratSelesaiController::class, 'cetakTanah'])->name('cetak.tanah');
    Route::get('/{id}/cetak-ahli-waris', [SuratSelesaiController::class, 'cetakAhliWaris'])->name('cetak.ahli-waris');
    Route::get('/{id}/cetak-hilang', [SuratSelesaiController::class, 'cetakHilang'])->name('cetak.hilang');
    Route::get('/{id}/cetak-rekomendasi', [SuratSelesaiController::class, 'cetakRekomendasi'])->name('cetak.rekomendasi');
});

/*
|--------------------------------------------------------------------------
| KONFIRMASI SURAT (Admin Saja)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Perangkat Desa'])->prefix('permintaan-surat')->name('permintaan-surat.')->group(function () {

    // GET: Tetap satu-satu karena bisa punya form berbeda tiap jenis surat
    Route::get('/{id}/konfirmasi/{jenis}', [SuratSelesaiController::class, 'formKonfirmasi'])->name('konfirmasi.form');

    // POST: SATU ROUTE untuk semua jenis surat
    Route::post('/{id}/konfirmasi', [SuratSelesaiController::class, 'konfirmasiSurat'])->name('konfirmasi');
});


/*
|--------------------------------------------------------------------------
| LAPORAN SURAT (Admin Saja)
|--------------------------------------------------------------------------
*/
Route::prefix('laporan-surat')->name('laporan-surat.')->group(function () {
    Route::get('/domisili', [LaporanSuratController::class, 'domisili'])->name('domisili');
    Route::get('/tidak-mampu', [LaporanSuratController::class, 'tidakMampu'])->name('tidak-mampu');
    Route::get('/usaha', [LaporanSuratController::class, 'usaha'])->name('usaha');
    Route::get('/penghasilan-ortu', [LaporanSuratController::class, 'penghasilanOrtu'])->name('penghasilan-ortu');
    Route::get('/belum-bekerja', [LaporanSuratController::class, 'belumBekerja'])->name('belum-bekerja');
    Route::get('/belum-menikah', [LaporanSuratController::class, 'belumMenikah'])->name('belum-menikah');
    Route::get('/cerai', [LaporanSuratController::class, 'cerai'])->name('cerai');
    Route::get('/janda', [LaporanSuratController::class, 'janda'])->name('janda');
    Route::get('/duda', [LaporanSuratController::class, 'duda'])->name('duda');
    Route::get('/pisah', [LaporanSuratController::class, 'pisah'])->name('pisah');
    Route::get('/yatim', [LaporanSuratController::class, 'yatim'])->name('yatim');
    Route::get('/ikut-ortu', [LaporanSuratController::class, 'ikutOrtu'])->name('ikut-ortu');
    Route::get('/izin-orang-tua', [LaporanSuratController::class, 'izinOrangTua'])->name('izin-orang-tua');
    Route::get('/izin-suami', [LaporanSuratController::class, 'izinSuami'])->name('izin-suami');
    Route::get('/beda-nama', [LaporanSuratController::class, 'bedaNama'])->name('beda-nama');
    Route::get('/kelahiran', [LaporanSuratController::class, 'kelahiran'])->name('kelahiran');
    Route::get('/kematian', [LaporanSuratController::class, 'kematian'])->name('kematian');
    Route::get('/perwalian', [LaporanSuratController::class, 'perwalian'])->name('perwalian');
    Route::get('/pindah', [LaporanSuratController::class, 'pindah'])->name('pindah');
    Route::get('/tanah', [LaporanSuratController::class, 'tanah'])->name('tanah');
    Route::get('/ahli-waris', [LaporanSuratController::class, 'ahliWaris'])->name('ahli-waris');
    Route::get('/hilang', [LaporanSuratController::class, 'hilang'])->name('hilang');
    Route::get('/rekomendasi', [LaporanSuratController::class, 'rekomendasi'])->name('rekomendasi');

    Route::get('/domisili/cetak', [LaporanSuratController::class, 'cetakDomisili'])->name('domisili.cetak');
    Route::get('/tidak-mampu/cetak', [LaporanSuratController::class, 'cetakTidakMampu'])->name('tidak-mampu.cetak');
    Route::get('/usaha/cetak', [LaporanSuratController::class, 'cetakUsaha'])->name('usaha.cetak');
    Route::get('/penghasilan-ortu/cetak', [LaporanSuratController::class, 'cetakPenghasilanOrtu'])->name('penghasilan-ortu.cetak');
    Route::get('/belum-bekerja/cetak', [LaporanSuratController::class, 'cetakBelumBekerja'])->name('belum-bekerja.cetak');
    Route::get('/belum-menikah/cetak', [LaporanSuratController::class, 'cetakBelumMenikah'])->name('belum-menikah.cetak');
    Route::get('/cerai/cetak', [LaporanSuratController::class, 'cetakCerai'])->name('cerai.cetak');
    Route::get('/janda/cetak', [LaporanSuratController::class, 'cetakJanda'])->name('janda.cetak');
    Route::get('/duda/cetak', [LaporanSuratController::class, 'cetakDuda'])->name('duda.cetak');
    Route::get('/pisah/cetak', [LaporanSuratController::class, 'cetakPisah'])->name('pisah.cetak');
    Route::get('/yatim/cetak', [LaporanSuratController::class, 'cetakYatim'])->name('yatim.cetak');
    Route::get('/ikut-ortu/cetak', [LaporanSuratController::class, 'cetakIkutOrtu'])->name('ikut-ortu.cetak');
    Route::get('/izin-orang-tua/cetak', [LaporanSuratController::class, 'cetakIzinOrangTua'])->name('izin-orang-tua.cetak');
    Route::get('/izin-suami/cetak', [LaporanSuratController::class, 'cetakIzinSuami'])->name('izin-suami.cetak');
    Route::get('/beda-nama/cetak', [LaporanSuratController::class, 'cetakBedaNama'])->name('beda-nama.cetak');
    Route::get('/kelahiran/cetak', [LaporanSuratController::class, 'cetakKelahiran'])->name('kelahiran.cetak');
    Route::get('/kematian/cetak', [LaporanSuratController::class, 'cetakKematian'])->name('kematian.cetak');
    Route::get('/perwalian/cetak', [LaporanSuratController::class, 'cetakPerwalian'])->name('perwalian.cetak');
    Route::get('/pindah/cetak', [LaporanSuratController::class, 'cetakPindah'])->name('pindah.cetak');
    Route::get('/tanah/cetak', [LaporanSuratController::class, 'cetakTanah'])->name('tanah.cetak');
    Route::get('/ahli-waris/cetak', [LaporanSuratController::class, 'cetakAhliWaris'])->name('ahli-waris.cetak');
    Route::get('/hilang/cetak', [LaporanSuratController::class, 'cetakHilang'])->name('hilang.cetak');
    Route::get('/rekomendasi/cetak', [LaporanSuratController::class, 'cetakRekomendasi'])->name('rekomendasi.cetak');
});

/*
|--------------------------------------------------------------------------
| NOTIFIKASI
|--------------------------------------------------------------------------
*/
Route::get('/notifikasi/baca/{id}', [NotificationController::class, 'markAsRead'])->name('notifikasi.baca');
