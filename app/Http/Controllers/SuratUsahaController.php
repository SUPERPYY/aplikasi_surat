<?php

namespace App\Http\Controllers;

use App\Models\SuratUsaha;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratUsahaRequest;

class SuratUsahaController extends Controller
{
    public function store(StoreSuratUsahaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratUsaha::create($data);

        return response()->json([
            'message' => 'Surat keterangan usaha berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratUsaha::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}