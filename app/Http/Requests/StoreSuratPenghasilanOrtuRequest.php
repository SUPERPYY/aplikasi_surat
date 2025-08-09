<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratPenghasilanOrtuRequest extends FormRequest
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

            'nik_ortu' => 'required|string|max:16',
            'nama_ortu' => 'required|string|max:255',
            'jenis_kelamin_ortu' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir_ortu' => 'required|string|max:100',
            'tanggal_lahir_ortu' => 'required|date',
            'pekerjaan_ortu' => 'required|string|max:50',

            'penghasilan' => 'required|numeric|min:0',
            'alamat' => 'required|string',

            // Validasi Lampiran
            'lampiran_kk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampiran_pengantar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
