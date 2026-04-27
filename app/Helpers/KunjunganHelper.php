<?php

namespace App\Helpers;

use Carbon\Carbon;

class KunjunganHelper
{
    public static function prediksiRisikoStunting($bumil, $penduduk)
    {
        $skor = 0;

        $umur = Carbon::parse($penduduk->tanggal_lahir)->age;
        if ($umur < 20 || $umur > 35) $skor += 2;

        if ($bumil->tinggi_badan < 145) $skor += 2;

        if ($bumil->indeks_massa_tubuh < 18.5) $skor += 2;

        if ($bumil->kadar_hemoglobin < 11) $skor += 2;

        if ($bumil->LILA < 23.5) $skor += 2;

        if (!$bumil->meminum_table_tambah_darah || $bumil->meminum_table_tambah_darah === 'Tidak') $skor += 2;


        if ($bumil->meerokok_terpapar === 'Ya' || $bumil->meerokok_terpapar === 1) $skor += 1;

        $air_tidak_layak = [
            "Sumur tak terlindungi",
            "Mata air tak terlindungi",
            "Air permukaan (sungai/danau/waduk/kolam/irigasi)",
            "Air hujan",
            "Lainnya"
        ];
        if (in_array($bumil->sumber_air_minum, $air_tidak_layak)) $skor += 1;

        $bab_tidak_layak = ["Lainnya", "Tidak ada"];
        if (in_array($bumil->fasilitas_BAB, $bab_tidak_layak)) $skor += 1;

        if (!$bumil->penyuluhan_KIE || $bumil->penyuluhan_KIE === 'Tidak') $skor += 1;

        if (!$bumil->fasilitas_layanan_rujukan || $bumil->fasilitas_layanan_rujukan === 'Tidak') $skor += 1;

        if (!$bumil->fasilitas_bantuan_sosial || $bumil->fasilitas_bantuan_sosial === 'Tidak') $skor += 1;

        if ($skor >= 10) {
            return 'Beresiko';
        } elseif ($skor >= 5) {
            return 'Beresiko';
        } else {
            return 'Tidak Beresiko';
        }
    }
}