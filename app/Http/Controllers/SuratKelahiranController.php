<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratKelahiranRequest;
use App\Models\SuratKelahiran;

class SuratKelahiranController extends Controller
{
    public function store(StoreSuratKelahiranRequest $request)
    {
        $data = $request->validated();

        $surat = SuratKelahiran::create($data);

        return response()->json([
            'message' => 'Surat keterangan kelahiran berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratKelahiran::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
