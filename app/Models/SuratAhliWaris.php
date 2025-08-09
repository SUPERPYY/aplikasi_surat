<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratAhliWaris extends Model
{
    use HasFactory;

    protected $table = 'surat_ahli_waris';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',

        'nik_alm',
        'nama_alm',
        'jenis_kelamin_alm',
        'tempat_lahir_alm',
        'tanggal_lahir_alm',
        'agama_alm',
        'alamat_alm',

        'lampiran_ktp',
        'lampiran_kk',
        'lampiran_pengantar',
    ];

    // Relasi ke permintaan_surat
    public function permintaanSurat()
    {
        return $this->belongsTo(PermintaanSurat::class);
    }

    public function suratSelesai()
    {
        return $this->hasOne(SuratSelesai::class, 'permintaan_id', 'permintaan_surat_id');
    }
}
