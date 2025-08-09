<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratBelumMenikah;
use App\Http\Requests\StoreSuratBelumMenikahRequest;

class SuratBelumMenikahController extends Controller
{
    public function store(StoreSuratBelumMenikahRequest $request)
    {
        $data = $request->validated();

        $surat = SuratBelumMenikah::create($data);

        return response()->json([
            'message' => 'Surat keterangan belum menikah berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratBelumMenikah::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
