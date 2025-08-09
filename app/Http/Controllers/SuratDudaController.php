<?php

namespace App\Http\Controllers;

use App\Models\SuratDuda;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratDudaRequest;

class SuratDudaController extends Controller
{
    public function store(StoreSuratDudaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratDuda::create($data);

        return response()->json([
            'message' => 'Surat keterangan duda berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratDuda::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
