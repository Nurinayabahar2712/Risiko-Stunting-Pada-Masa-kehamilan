<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baduta extends Model
{
    use HasFactory;

    protected $table = 'baduta';

    protected $fillable = [
        'penduduk_nik',             // NIK bayi
        'penduduk_ibu_nik',         // NIK ibu
        'jumlah_anak_kandung',
        'tanggal_lahir_anak_terakhir',
        'berat_badan',
        'tinggi_badan',
        'urutan_anak',
        'umur_kehamilan_saat_lahir',
        'menggunakan_alat_kontrasepsi',
        'sumber_air_minum',
        'metode_kb',
        'fasilitas_BAB',
        'asi_eksklusif',
        'imunisasi_hepatitis_B',
        'imunisasi_bcg',
        'imunisasi_polio_tetes_1',
        'imunisasi_dpt_hb_hib_1',
        'imunisasi_polio_tetes_2',
        'imunisasi_rota_virus_1',
        'imunisasi_pcv_1',
        'imunisasi_dpt_hb_hib_2',
        'imunisasi_polio_tetes_3',
        'imunisasi_rota_virus_2',
        'imunisasi_pcv_2',
        'imunisasi_dpt_hb_hib_3',
        'imunisasi_polio_tetes_4',
        'imunisasi_rota_virus_3',
        'imunisasi_polio_suntik_ipv_1',
        'imunisasi_campak_rubella_mr',
        'imunisasi_polio_suntik_ipv_2',
        'imunisasi_pcv_3',
        'meerokok_terpapar',
        'mengisi_KKA_status',   // ✅ tambahkan
        'mengisi_KKA_detail', 
        'longitude',
        'latitude',
        'kehadiran_posyandu',
        'penyuluhan_KIE',
        'fasilitas_bantuan_sosial',
        'stunting',
        'niktpk',
        'status_stunting',          // jika diperlukan
        'noasuh',          // jika diperlukan
    ];

    protected $casts = [
        'tanggal_lahir_anak_terakhir' => 'date',
        'berat_badan' => 'float',
        'tinggi_badan' => 'float',
        'longitude' => 'float',
        'latitude' => 'float',
        'jumlah_anak_kandung' => 'integer',
        'urutan_anak' => 'integer',
        'umur_kehamilan_saat_lahir' => 'integer',
    ];

    // Relasi ke Penduduk (bayi)
    public function anak()
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_nik', 'nik');
    }

    // Relasi ke Penduduk (ibu)
    public function ibu()
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_ibu_nik', 'nik');
    }

    // Relasi ke Penduduk (alias anak, jika perlu)
    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_nik', 'nik');
    }

    // Relasi ke Kunjungan (banyak)
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'penduduk_nik', 'penduduk_nik');
    }

    // Alias relasi kunjungan (optional)
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }

    // Kunjungan terakhir (latest)
    public function kunjunganTerakhir()
    {
        return $this->hasOne(Kunjungan::class)->latestOfMany();
    }
}
