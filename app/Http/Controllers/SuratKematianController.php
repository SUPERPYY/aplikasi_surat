<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratKematianRequest;
use App\Models\SuratKematian;

class SuratKematianController extends Controller
{
    public function store(StoreSuratKematianRequest $request)
    {
        $data = $request->validated();

        $surat = SuratKematian::create($data);

        return response()->json([
            'message' => 'Surat keterangan kematian berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratKematian::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
