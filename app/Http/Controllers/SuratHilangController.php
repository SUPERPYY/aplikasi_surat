<?php

namespace App\Http\Controllers;

use App\Models\SuratHilang;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratHilangRequest;

class SuratHilangController extends Controller
{
    public function store(StoreSuratHilangRequest $request)
    {
        $data = $request->validated();

        $surat = SuratHilang::create($data);

        return response()->json([
            'message' => 'Surat keterangan hilang berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratHilang::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
