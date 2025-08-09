<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratSelesai extends Model
{
    use HasFactory;

    protected $table = 'surat_selesai'; // Nama tabel sesuai database

    protected $fillable = [
        'permintaan_id',
        'tanda_tangan',
        'no_surat',
        'nik',
        'nama',
        'jenis_surat',
        'tanggal_selesai',
    ];

    // Relasi ke PermintaanSurat
    public function permintaanSurat()
    {
        return $this->belongsTo(PermintaanSurat::class, 'permintaan_id');
    }
}