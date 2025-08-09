<?php

namespace App\Http\Controllers;

use App\Models\SuratJanda;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratJandaRequest;

class SuratJandaController extends Controller
{
    public function store(StoreSuratJandaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratJanda::create($data);

        return response()->json([
            'message' => 'Surat keterangan janda berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratJanda::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
