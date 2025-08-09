<?php

namespace App\Http\Controllers;

use App\Models\SuratDomisili;
use App\Models\PermintaanSurat;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratDomisiliRequest;

class SuratDomisiliController extends Controller
{
    public function store(StoreSuratDomisiliRequest $request)
    {
        // Validasi sudah ditangani oleh StoreSuratDomisiliRequest
        $data = $request->validated();

        $surat = SuratDomisili::create($data);

        return response()->json([
            'message' => 'Surat domisili berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratDomisili::with('permintaan')->findOrFail($id);
        return response()->json($surat);
    }
}