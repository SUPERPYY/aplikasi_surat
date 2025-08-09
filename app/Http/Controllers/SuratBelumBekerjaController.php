<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratBelumBekerja;
use App\Http\Requests\StoreSuratBelumBekerjaRequest;

class SuratBelumBekerjaController extends Controller
{
    public function store(StoreSuratBelumBekerjaRequest $request)
    {
        $data = $request->validated();

        $surat = SuratBelumBekerja::create($data);

        return response()->json([
            'message' => 'Surat keterangan belum bekerja berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratBelumBekerja::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
