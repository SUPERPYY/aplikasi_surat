<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratBedaNamaRequest;
use App\Models\SuratBedaNama;

class SuratBedaNamaController extends Controller
{
    public function store(StoreSuratBedaNamaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratBedaNama::create($data);

        return response()->json([
            'message' => 'Surat keterangan beda nama berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratBedaNama::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
