<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanduGenre extends Model
{
    use HasFactory;

    protected $table = 'pandu_genres';

    protected $fillable = [
        'nik',
        'tinggi_badan',
        'berat_badan',
        'panjang_badan',
        'lingkar_kepala',
        'lingkar_lengan',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'nik', 'nik');
    }

    public function kunjungan()
    {
        return $this->hasMany(Pandugenrekunjungan::class, 'nik', 'nik');
    }
    
}
