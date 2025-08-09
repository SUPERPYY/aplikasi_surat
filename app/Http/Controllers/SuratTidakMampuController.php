<?php

namespace App\Http\Controllers;

use App\Models\SuratTidakMampu;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratTidakMampuRequest;

class SuratTidakMampuController extends Controller
{
    public function store(StoreSuratTidakMampuRequest $request)
    {
        $data = $request->validated();

        $surat = SuratTidakMampu::create($data);

        return response()->json([
            'message' => 'Surat keterangan tidak mampu berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratTidakMampu::with('permintaan')->findOrFail($id);
        return response()->json($surat);
    }
}