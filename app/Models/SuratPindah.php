<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratPindah extends Model
{
    use HasFactory;

    protected $table = 'surat_pindah';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pekerjaan',
        'status_perkawinan',
        'kewarganegaraan',
        'alamat_asal',
        'alamat_tujuan',
        'tanggal_pindah',
        'alasan_pindah',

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
