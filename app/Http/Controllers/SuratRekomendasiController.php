<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratRekomendasiRequest;
use App\Models\SuratRekomendasi;

class SuratRekomendasiController extends Controller
{
    public function store(StoreSuratRekomendasiRequest $request)
    {
        $data = $request->validated();

        $surat = SuratRekomendasi::create($data);

        return response()->json([
            'message' => 'Surat keterangan rekomendasi berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratRekomendasi::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
