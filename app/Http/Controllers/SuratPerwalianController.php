<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratPerwalianRequest;
use App\Models\SuratPerwalian;

class SuratPerwalianController extends Controller
{
    public function store(StoreSuratPerwalianRequest $request)
    {
        $data = $request->validated();

        $surat = SuratPerwalian::create($data);

        return response()->json([
            'message' => 'Surat keterangan perwalian berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratPerwalian::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
