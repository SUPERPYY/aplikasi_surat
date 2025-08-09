<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratHilangRequest extends FormRequest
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
            'agama' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:50',
            'tanggal_hilang' => 'required|date',
            'jenis_hilang' => 'required|string|max:150',
            'alamat' => 'required|string',

            // Validasi Lampiran
            'lampiran_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_pengantar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
