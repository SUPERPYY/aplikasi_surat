<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratAhliWarisRequest;
use App\Models\SuratAhliWaris;

class SuratAhliWarisController extends Controller
{
    public function store(StoreSuratAhliWarisRequest $request)
    {
        $data = $request->validated();

        $surat = SuratAhliWaris::create($data);

        return response()->json([
            'message' => 'Surat keterangan ahli waris berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratAhliWaris::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
