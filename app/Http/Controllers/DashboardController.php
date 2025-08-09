<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Penduduk;
use App\Models\SuratSelesai;
use Illuminate\Http\Request;
use App\Models\PermintaanSurat;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role->name;

        if ($role === 'Perangkat Desa') {
            $jumlahSuratSelesai = SuratSelesai::count();
            $jumlahPermintaanSurat = PermintaanSurat::where('status', '!=', 'selesai')->count(); 
            $jumlahPermintaanAkun = User::where('status', 'submitted')->count();
            $jumlahPenduduk = Penduduk::count();

            return view('pages.dashboard.admin', compact(
                'jumlahSuratSelesai',
                'jumlahPermintaanSurat',
                'jumlahPermintaanAkun',
                'jumlahPenduduk'
            ));
        }

        if ($role === 'Warga') {
            return view('pages.dashboard.user');
        }
    }
}