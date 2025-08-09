<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratIzinOrangTua;
use App\Http\Requests\StoreSuratIzinOrangTuaRequest;

class SuratIzinOrangTuaController extends Controller
{
    public function store(StoreSuratIzinOrangTuaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratIzinOrangTua::create($data);

        return response()->json([
            'message' => 'Surat keterangan izin orang tua berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratIzinOrangTua::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
