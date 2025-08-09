<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratBelumMenikah extends Model
{
    use HasFactory;

    protected $table = 'surat_belum_menikah';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'status_perkawinan',
        'alamat',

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
