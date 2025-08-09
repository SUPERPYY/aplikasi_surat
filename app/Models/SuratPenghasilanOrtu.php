<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratPenghasilanOrtu extends Model
{
    use HasFactory;

    protected $table = 'surat_penghasilan_ortu';

    protected $fillable = [
        'permintaan_surat_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',

        'nik_ortu',
        'nama_ortu',
        'jenis_kelamin_ortu',
        'tempat_lahir_ortu',
        'tanggal_lahir_ortu',
        'pekerjaan_ortu',

        'penghasilan',
        'alamat',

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
