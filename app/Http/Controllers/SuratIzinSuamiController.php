<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratIzinSuami;
use App\Http\Requests\StoreSuratIzinSuamiRequest;

class SuratIzinSuamiController extends Controller
{
    public function store(StoreSuratIzinSuamiRequest $request)
    {
        $data = $request->validated();

        $surat = SuratIzinSuami::create($data);

        return response()->json([
            'message' => 'Surat keterangan izin suami berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratIzinSuami::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
