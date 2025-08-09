<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratPindahRequest;
use App\Models\SuratPindah;

class SuratPindahController extends Controller
{
    public function store(StoreSuratPindahRequest $request)
    {
        $data = $request->validated();

        $surat = SuratPindah::create($data);

        return response()->json([
            'message' => 'Surat keterangan pindah berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratPindah::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
