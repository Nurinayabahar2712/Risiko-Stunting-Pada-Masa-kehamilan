<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catin extends Model
{
    use HasFactory;

    protected $table = 'catin';

    protected $fillable = [
        'nik_catin1',
        'nik_catin2',
        'tanggal_kunjungan',         // baru
        'tanggal_pernikahan',
        'tanggal_pemeriksaan',       // baru
        'tempat_pemeriksaan',        // baru
        'tinggi_badan',
        'berat_badan',
        'indeks_massa_tubuh',
        'pemeriksaan_hb',            // baru
        'kadar_hemoglobin',
        'LILA',
        'menggunakan_alat_kontrasepsi',
        'catin_wanita_merokok_terpapar',
        'catin_pria_merokok_terpapar',
        'sumber_air_minum',
        'fasilitas_BAB',
        'longitude',
        'latitude',
        'mendapatkan_tablet_tambah_darah',
        'meminum_tablet_tambah_darah',
        'suplemen_makanan',          // baru
        'penyuluhan_KIE',
        'fasilitas_layanan_rujukan',
        'fasilitas_bantuan_sosial',
        'niktpk',
    ];

    public function catin1()
    {
        return $this->belongsTo(Penduduk::class, 'nik_catin1', 'nik');
    }

    public function catin2()
    {
        return $this->belongsTo(Penduduk::class, 'nik_catin2', 'nik');
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_nik', 'nik');
    }
}
