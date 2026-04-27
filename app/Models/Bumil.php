<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bumil extends Model
{
    use HasFactory;

    protected $table = 'bumil';

    protected $fillable = [
        'penduduk_nik',
        'tgl_kunjungan',
        'usia_kehamilan',
        'TUF',
        'jumlah_anak_kandung',
        'tgl_lahir_ank_terakhir',
        'tinggi_badan',
        'berat_badan_sebelum_hamil',
        'berat_badan_saat_ini',
        'indeks_massa_tubuh',
        'kadar_hemoglobin',
        'LILA',
        'riwayat_penyakit',
        'menggunakan_alat_kontrasepsi',
        'sudah_dapat_info_kontrasepsi',
        'metode_kontrasepsi_dipilih',
        'meerokok_terpapar',
        'sumber_air_minum',
        'fasilitas_BAB',
        'longitude',
        'latitude',
        'mendapatkan_tablet_tambah_darah',
        'meminum_table_tambah_darah',
        'penyuluhan_KIE',
        'fasilitas_layanan_rujukan',
        'fasilitas_bantuan_sosial',
        'stunting',
        'niktpk',
        'taksiran_berat_janin',
        'taksiran_berat_janin_diukur',
        'stunting',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_nik', 'nik');
    }

    public function kunjungan()
    {
        return $this->hasMany(KunjunganBumil::class, 'penduduk_nik', 'penduduk_nik');
    }
        public function kunjungans()
{
    return $this->hasMany(Kunjungan::class);
}
        public function kunjungann()
{
    return $this->hasMany(Kunjungan::class);
}
}