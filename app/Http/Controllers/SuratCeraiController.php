<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratCeraiRequest;
use App\Models\SuratCerai;

class SuratCeraiController extends Controller
{
    public function store(StoreSuratCeraiRequest $request)
    {
        $data = $request->validated();

        $surat = SuratCerai::create($data);

        return response()->json([
            'message' => 'Surat keterangan cerai berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratCerai::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
