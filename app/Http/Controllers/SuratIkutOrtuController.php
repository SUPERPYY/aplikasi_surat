<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratIkutOrtu;
use App\Http\Requests\StoreSuratIkutOrtuRequest;

class SuratIkutOrtuController extends Controller
{
    public function store(StoreSuratIkutOrtuRequest $request)
    {
        $data = $request->validated();

        $surat = SuratIkutOrtu::create($data);

        return response()->json([
            'message' => 'Surat keterangan ikut orang tua berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratIkutOrtu::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
