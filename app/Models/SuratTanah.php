<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratTanah extends Model
{
    use HasFactory;

    protected $table = 'surat_tanah';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'pekerjaan',
        'alamat',

        'luas_tanah',
        'alamat_tanah',
        'jenis_penggunaan',

        'lampiran_ktp',
        'lampiran_tanah',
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
