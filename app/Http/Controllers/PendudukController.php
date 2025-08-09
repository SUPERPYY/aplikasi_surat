<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendudukController extends Controller
{
    public function index()
    {
        $penduduk = Penduduk::with('user')->get();
        
        return view('pages.penduduk.index', [
            'penduduk' => $penduduk,
        ]);
    }

    public function create()
    {
        return view('pages.penduduk.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nik' => ['required', 'min:16', 'max:16'],
            'nama' => ['required', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['Pria', 'Wanita'])],
            'tempat_lahir' => ['required', 'max:100'],
            'tanggal_lahir' => ['required', 'string'],
            'alamat' => ['required', 'max:700'],
            'agama' => ['nullable', 'max:50'],
            'pekerjaan' => ['nullable', 'max:100'],
            'no_hp' => ['nullable', 'max:15'],
            'status_perkawinan' => ['required', Rule::in(['Belum Kawin', 'Kawin', 'Cerai', 'Janda/Duda'])],
            'status_tinggal' => ['required', Rule::in(['Tetap', 'Sementara', 'Pindah'])],
        ]);

        Penduduk::create($validatedData);

        return redirect('/penduduk')->with('succes', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);

        return view('pages.penduduk.edit', [
            'penduduk' => $penduduk,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nik' => ['required', 'min:16', 'max:16'],
            'nama' => ['required', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['Pria', 'Wanita'])],
            'tempat_lahir' => ['required', 'max:100'],
            'tanggal_lahir' => ['required', 'string'],
            'alamat' => ['required', 'max:700'],
            'agama' => ['nullable', 'max:50'],
            'pekerjaan' => ['nullable', 'max:100'],
            'no_hp' => ['nullable', 'max:15'],
            'status_perkawinan' => ['required', Rule::in(['Belum Kawin', 'Kawin', 'Cerai', 'Janda/Duda'])],
            'status_tinggal' => ['required', Rule::in(['Tetap', 'Sementara', 'Pindah'])],
        ]);

        Penduduk::findOrFail($id)->update($validatedData);

        return redirect('/penduduk')->with('succes', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->delete();

        return redirect('/penduduk')->with('succes', 'Berhasil menghapus data');
    }

    public function cetak()
    {
        $penduduk = Penduduk::all(); // atau paginate, tergantung kebutuhan cetak
        return view('pages.penduduk.cetak', compact('penduduk'));
    }
}
