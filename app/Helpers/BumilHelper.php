<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class BumilHelper
{
    public static function prediksiRisikoStunting($dataBumil, $penduduk)
    {
        // KITA SIAPKAN DATA BIAR PYTHON NGERTI
        
        // 1. Hitung Umur Ibu & Anak
        $usiaIbu = Carbon::parse($penduduk->tanggal_lahir)->age;
        
        $usiaAnakBulan = 0;
        if (!empty($dataBumil->tgl_lahir_ank_terakhir)) {
            $usiaAnakBulan = Carbon::parse($dataBumil->tgl_lahir_ank_terakhir)->diffInMonths(now());
        }

        // 2. Ubah Kata-kata jadi Angka (1 atau 0) buat AI
        // Rokok: Kalau ada kata "Ya" atau angka 1, berarti rokok = 1
        $rokok = ($dataBumil->meerokok_terpapar == 'Ya' || $dataBumil->meerokok_terpapar == 1) ? 1 : 0;

        // Tablet Darah: Kalau ada kata "Ya", berarti 1
        $tablet = (stripos($dataBumil->meminum_table_tambah_darah, 'Ya') !== false) ? 1 : 0;

        // Air & Jamban: Cek apakah layak
        $air_tidak_layak = ["Sumur tak terlindungi", "Mata air tak terlindungi", "Air permukaan", "Air hujan", "Lainnya"];
        $sumber_air = in_array($dataBumil->sumber_air_minum, $air_tidak_layak) ? 0 : 1; // 0=Jelek, 1=Bagus

        $bab_tidak_layak = ["Lainnya", "Tidak ada"];
        $jamban = in_array($dataBumil->fasilitas_BAB, $bab_tidak_layak) ? 0 : 1;

        $penyakit = (!empty($dataBumil->riwayat_penyakit) && $dataBumil->riwayat_penyakit !== 'Tidak') ? 1 : 0;

        // 3. Masukkan ke keranjang data
        $payload = [
            'usia_ibu'           => (float) $usiaIbu,
            'jumlah_anak'        => (int) $dataBumil->jumlah_anak_kandung,
            'usia_anak_terakhir' => (int) $usiaAnakBulan,
            'usia_kehamilan'     => (int) $dataBumil->usia_kehamilan,
            'tfu'                => (float) ($dataBumil->TUF ?? 0), 
            'tb_ibu'             => (float) $dataBumil->tinggi_badan,
            'bb_sebelum'         => (float) $dataBumil->berat_badan_sebelum_hamil,
            'bb_sekarang'        => (float) $dataBumil->berat_badan_saat_ini,
            'imt'                => (float) $dataBumil->indeks_massa_tubuh,
            'hb'                 => (float) $dataBumil->kadar_hemoglobin,
            'lila'               => (float) $dataBumil->LILA,
            'tablet_darah'       => $tablet,
            'rokok'              => $rokok,
            'sumber_air'         => $sumber_air,
            'jamban'             => $jamban,
            'penyakit'           => $penyakit
        ];

        // 4. KIRIM KE PYTHON (Telfon AI-nya)
        try {
            $response = Http::timeout(5)->post('https://inaya-prediksi-stunting-skripsi.hf.space/predict', $payload);

            if ($response->successful()) {
                $hasil = $response->json();
                // Kalau AI bilang 1 (Berisiko), tulis Berisiko. Kalau 0, Tidak.
                return ($hasil['prediksi'] == 1) ? 'Beresiko' : 'Tidak Beresiko';
            } 
        } catch (\Exception $e) {
            // Kalau Python Mati/Error, defaultnya anggap Tidak Beresiko dulu biar gak error
            return 'Tidak Beresiko (AI Offline)';
        }

        return 'Tidak Beresiko';
    }
}