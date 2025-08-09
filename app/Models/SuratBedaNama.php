<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratBedaNama extends Model
{
    use HasFactory;

    protected $table = 'surat_beda_nama';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'dokumen_1_nama',
        'dokumen_1_jenis',
        'dokumen_2_nama',
        'dokumen_2_jenis',

        'lampiran_ktp',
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
