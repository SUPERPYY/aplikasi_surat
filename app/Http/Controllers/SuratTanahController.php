<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratTanahRequest;
use App\Models\SuratTanah;

class SuratTanahController extends Controller
{
    public function store(StoreSuratTanahRequest $request)
    {
        $data = $request->validated();

        $surat = SuratTanah::create($data);

        return response()->json([
            'message' => 'Surat keterangan tanah berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratTanah::with('permintaan')->findOrFail($id);
        return response()->json($surat);
    }
}
