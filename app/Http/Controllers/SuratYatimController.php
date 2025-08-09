<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratYatimRequest;
use App\Models\SuratYatim;

class SuratYatimController extends Controller
{
    public function store(StoreSuratYatimRequest $request)
    {
        $data = $request->validated();

        $surat = SuratYatim::create($data);

        return response()->json([
            'message' => 'Surat keterangan yatim berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratYatim::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
