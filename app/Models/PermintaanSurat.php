<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\SuratDomisili;

class PermintaanSurat extends Model
{
    use HasFactory;

    protected $table = 'permintaan_surat';

    protected $fillable = [
        'user_id',
        'nik',
        'nama',
        'jenis_surat',
        'tanggal_pengajuan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function suratSelesai()
    {
        return $this->hasOne(SuratSelesai::class, 'permintaan_id');
    }

    public function suratDomisili()
    {
        return $this->hasOne(SuratDomisili::class, 'permintaan_surat_id');
    }

    public function suratTidakMampu()
    {
        return $this->hasOne(SuratTidakMampu::class, 'permintaan_surat_id');
    }

    public function suratUsaha()
    {
        return $this->hasOne(SuratUsaha::class, 'permintaan_surat_id');
    }

    public function suratPenghasilanOrtu()
    {
        return $this->hasOne(SuratPenghasilanOrtu::class, 'permintaan_surat_id');
    }
    
    public function suratBelumBekerja()
    {
        return $this->hasOne(SuratBelumBekerja::class, 'permintaan_surat_id');
    }

    public function suratBelumMenikah()
    {
        return $this->hasOne(SuratBelumMenikah::class, 'permintaan_surat_id');
    }

    public function suratCerai()
    {
        return $this->hasOne(SuratCerai::class, 'permintaan_surat_id');
    }

    public function suratJanda()
    {
        return $this->hasOne(SuratJanda::class, 'permintaan_surat_id');
    }
    
    public function suratDuda()
    {
        return $this->hasOne(SuratDuda::class, 'permintaan_surat_id');
    }

    public function suratPisah()
    {
        return $this->hasOne(SuratPisah::class, 'permintaan_surat_id');
    }

    public function suratYatim()
    {
        return $this->hasOne(SuratYatim::class, 'permintaan_surat_id');
    }

    public function suratIkutOrtu()
    {
        return $this->hasOne(SuratIkutOrtu::class, 'permintaan_surat_id');
    }

    public function suratIzinOrangTua()
    {
        return $this->hasOne(SuratIzinOrangTua::class, 'permintaan_surat_id');
    }

    public function suratIzinSuami()
    {
        return $this->hasOne(SuratIzinSuami::class, 'permintaan_surat_id');
    }

    public function suratBedaNama()
    {
        return $this->hasOne(SuratBedaNama::class, 'permintaan_surat_id');
    }

    public function suratKelahiran()
    {
        return $this->hasOne(SuratKelahiran::class, 'permintaan_surat_id');
    }

    public function suratKematian()
    {
        return $this->hasOne(SuratKematian::class, 'permintaan_surat_id');
    }

    public function suratPerwalian()
    {
        return $this->hasOne(SuratPerwalian::class, 'permintaan_surat_id');
    }

    public function suratPindah()
    {
        return $this->hasOne(SuratPindah::class, 'permintaan_surat_id');
    }

    public function suratTanah()
    {
        return $this->hasOne(SuratTanah::class, 'permintaan_surat_id');
    }

    public function suratAhliWaris()
    {
        return $this->hasOne(SuratAhliWaris::class, 'permintaan_surat_id');
    }

    public function suratHilang()
    {
        return $this->hasOne(SuratHilang::class, 'permintaan_surat_id');
    }

    public function suratRekomendasi()
    {
        return $this->hasOne(SuratRekomendasi::class, 'permintaan_surat_id');
    }
}