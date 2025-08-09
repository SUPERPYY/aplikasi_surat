<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratDomisiliRequest extends FormRequest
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
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'pekerjaan' => 'required|string',
            'status_perkawinan' => 'required|string',
            'alamat' => 'required|string',

            // Validasi Lampiran
            'lampiran_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_kk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_pengantar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
