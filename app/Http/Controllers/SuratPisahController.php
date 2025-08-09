<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratPisahRequest;
use App\Models\SuratPisah;

class SuratPisahController extends Controller
{
    public function store(StoreSuratPisahRequest $request)
    {
        $data = $request->validated();

        $surat = SuratPisah::create($data);

        return response()->json([
            'message' => 'Surat keterangan pisah berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratPisah::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
