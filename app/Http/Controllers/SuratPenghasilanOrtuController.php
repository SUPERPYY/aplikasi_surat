<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreSuratPenghasilanOrtuRequest;
use App\Models\SuratPenghasilanOrtu;

class SuratPenghasilanOrtuController extends Controller
{
    public function store(StoreSuratPenghasilanOrtuRequest $request)
    {
        $data = $request->validated();

        $surat = SuratPenghasilanOrtu::create($data);

        return response()->json([
            'message' => 'Surat keterangan penghasilan orang tua berhasil dibuat.',
            'data' => $surat,
        ]);
    }

    public function show($id)
    {
        $surat = SuratPenghasilanOrtu::with('permintaanSurat')->findOrFail($id);
        return response()->json($surat);
    }
}
