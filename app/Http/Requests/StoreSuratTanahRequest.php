<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratTanahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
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
            'alamat' => 'required|string',

            'luas_tanah' => 'required|string',
            'alamat_tanah' => 'required|string',
            'jenis_penggunaan' => 'required|string',

            // Validasi Lampiran
            'lampiran_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_tanah' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_pengantar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
