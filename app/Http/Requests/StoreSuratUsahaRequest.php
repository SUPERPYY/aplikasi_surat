<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratUsahaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ubah jika menggunakan policy
    }

    public function rules(): array
    {
        return [
            'permintaan_surat_id' => 'required|exists:permintaan_surat,id',
            'nik' => 'required|string|max:16',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'pekerjaan' => 'required|string|max:100',
            'agama' => 'required|string|max:50',
            'warga_negara' => 'required|string|max:50',
            'alamat' => 'required|string',

            // Validasi Lampiran
            'lampiran_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_pengantar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
