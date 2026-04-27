<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Baduta; // Pastikan Model Baduta sudah ada

class PredictionController extends Controller
{
    public function hitungPrediksi(Request $request)
    {
        // 1. Ambil data bulan lalu
        $bulanLalu = now(); 
        $bulan = $bulanLalu->month;
        $tahun = $bulanLalu->year;

        $queryBulanLalu = Baduta::whereMonth('created_at', $bulan)
                                ->whereYear('created_at', $tahun);

        $totalBalita = (clone $queryBulanLalu)->count();

        // JIKA DATA KOSONG: Jangan kirim error 400, tapi kirim data nol agar grafik muncul
        if ($totalBalita == 0) {
            return response()->json([
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
                'series' => [
                    'Belum Ada Data Pemeriksaan' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                ]
            ]);
        }

        // 2. Lanjutkan akumulasi data asli
        $inputAsi    = (clone $queryBulanLalu)->where('asi_eksklusif', 'Ya')->count() / $totalBalita;
        $inputRokok  = (clone $queryBulanLalu)->where('meerokok_terpapar', 'Ya')->count() / $totalBalita;
        $inputAir    = (clone $queryBulanLalu)->where('sumber_air_minum', 'Air kemasan/Isi ulang')->count() / $totalBalita;
        $inputJamban = (clone $queryBulanLalu)->where('fasilitas_BAB', 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL')->count() / $totalBalita;

        // 3. Kirim ke Hugging Face
        $url = "https://stevlynn-skripsi-step.hf.space/predict";
        $response = Http::withToken(env('HUGGINGFACE_TOKEN'))
            ->timeout(30)
            ->post($url, [
                'x_asi'    => (float) $inputAsi,
                'x_rokok'  => (float) $inputRokok,
                'x_air'    => (float) $inputAir,
                'x_jamban' => (float) $inputJamban,
            ]);

        if ($response->successful()) {
            $prediction = $response->json()['prediction'];
            
            // Data historis sementara (Nanti bisa diganti query DB asli per bulan)
            $historis = [0, 0, 0, 0, 0]; 

            return response()->json([
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Juni', 'Juli', 'Agst', 'Sep', 'Okt', 'Nov', 'Des'],
                'series' => [
                    'Kasus Stunting' => [...$historis, round($prediction, 2)]
                ]
            ]);
        }

        return response()->json(['message' => 'API Gagal'], 502);
    }

    public function getTrendWilayah(Request $request)
    {
        $level = $request->input('level', 'kota');
        $datasets = [];
        $wilayahs = $this->getWilayahList($level);

        // Filter waktu: Ambil data bulan lalu
        $bulanLalu = now();
        $bulan = $bulanLalu->month;
        $tahun = $bulanLalu->year;

        foreach ($wilayahs as $namaWilayah) {
            // Relasi: Baduta terhubung ke Penduduk melalui penduduk_nik
            $query = Baduta::whereMonth('created_at', $bulan)
                           ->whereYear('created_at', $tahun);

            // Filter berdasarkan Level wilayah menggunakan relasi tabel penduduk
            if ($level == 'kecamatan') {
                $query->whereHas('penduduk', function($q) use ($namaWilayah) {
                    $q->where('kecamatan', $namaWilayah);
                });
            } elseif ($level == 'kelurahan') {
                $query->whereHas('penduduk', function($q) use ($namaWilayah) {
                    $q->where('kelurahan', $namaWilayah);
                });
            }

            $total = (clone $query)->count();

            // Hindari Division by Zero dan panggil API hanya jika data ada
            if ($total > 0) {
                $inputX = [
                    'x_asi'    => (clone $query)->where('asi_eksklusif', 'Ya')->count() / $total,
                    'x_rokok'  => (clone $query)->where('meerokok_terpapar', 'Ya')->count() / $total,
                    'x_air'    => (clone $query)->where('sumber_air_minum', 'Air kemasan/Isi ulang')->count() / $total,
                    'x_jamban' => (clone $query)->where('fasilitas_BAB', 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL')->count() / $total,
                ];

                // Panggil API Hugging Face
                $res = Http::withToken(env('HUGGINGFACE_TOKEN'))
                           ->timeout(30)
                           ->post("https://stevlynn-skripsi-step.hf.space/predict", $inputX);

                $prediction = $res->successful() ? $res->json()['prediction'] : 0;

                $datasets[] = [
                    'label' => $namaWilayah,
                    'data' => [0, 0, 0, 0, 0, round($prediction, 2)], // Jan - Jun
                    'borderColor' => $this->generateColor($namaWilayah),
                    'tension' => 0.4
                ];
            } else {
                // TAMBAHKAN INI: Kirim data nol jika wilayah tidak ada data
                $datasets[] = [
                    'label' => $namaWilayah . ' (Data Kosong)',
                    'data' => [0, 0, 0, 0, 0, 0], // Garis akan lurus di angka 0
                    'borderColor' => '#cccccc', // Warna abu-abu untuk data kosong
                    'borderDash' => [5, 5], // Garis putus-putus
                    'tension' => 0.4
                ];
            }
        }

        return response()->json([
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Prediksi Jun'],
            'datasets' => $datasets
        ]);
    }

    private function getWilayahList($level) {
        if ($level == 'kota') return ['Kota Parepare'];
        if ($level == 'kecamatan') return ['Ujung', 'Soreang', 'Bacukiki', 'Bacukiki Barat'];
        return [
            "Labukkang", "Lapadde", "Mallusetasi", "Ujung Bulu", "Ujung Sabbang",
            "Bukit Harapan", "Bukit Indah", "Kampung Pisang", "Lakessi", "Ujung Baru", 
            "Ujung Lare", "Watang Soreang", "Bumi Harapan", "Cappa Galung", 
            "Kampung Baru", "Lumpue", "Sumpang Minangae", "Tiro Sompe", 
            "Galung Maloang", "Lemoe", "Lompoe", "Watang Bacukiki"
        ];
    }

    private function generateColor($name) {
        $hash = md5($name);
        return '#' . substr($hash, 0, 6);
    }

    public function showTrenPage() {
        // 1. Total Kasus Riil dari database
        $totalKasus = Baduta::where('stunting', 'Ya')->count();

        // 2. Prediksi Kota (Hanya 1 kali panggil ke Hugging Face)
        $bulanLalu = now();
        $queryKota = Baduta::whereMonth('created_at', $bulanLalu->month)
                        ->whereYear('created_at', $bulanLalu->year);
        
        $totalBalita = (clone $queryKota)->count();
        $prediksiKota = 0;

        if ($totalBalita > 0) {
            $inputX = [
                'x_asi'    => (clone $queryKota)->where('asi_eksklusif', 'Ya')->count() / $totalBalita,
                'x_rokok'  => (clone $queryKota)->where('meerokok_terpapar', 'Ya')->count() / $totalBalita,
                'x_air'    => (clone $queryKota)->where('sumber_air_minum', 'Air kemasan/Isi ulang')->count() / $totalBalita,
                'x_jamban' => (clone $queryKota)->where('fasilitas_BAB', 'Jamban milik sendiri dengan leher angsa dan tangki septik/IPAL')->count() / $totalBalita,
            ];

            $res = Http::withToken('hf_...')->post("https://stevlynn-skripsi-step.hf.space/predict", $inputX);
            $prediksiKota = $res->successful() ? round($res->json()['prediction'], 0) : 0;
        }

        // 3. Wilayah Risiko Tinggi (Contoh: Kelurahan dengan > 5 kasus)
        $dataKelurahan = \DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->select('penduduk.kelurahan', \DB::raw('COUNT(baduta.id) as total'))
            ->where('baduta.stunting', 'Ya')
            ->groupBy('penduduk.kelurahan')
            ->get();

        $totalKelurahanDiParepare = 22; // Total kelurahan di Parepare
        $risikoTinggi = 0;
        $risikoSedang = 0;
        $risikoRendah = 0;

        foreach ($dataKelurahan as $kel) {
            if ($kel->total > 5) {
                $risikoTinggi++;
            } elseif ($kel->total >= 3) {
                $risikoSedang++;
            } else {
                $risikoRendah++;
            }
        }
        
        // Kelurahan tanpa kasus dianggap risiko rendah atau tidak berisiko
        $risikoRendah += ($totalKelurahanDiParepare - $dataKelurahan->count());

        // Hitung Persentase
        $persenRendah = round(($risikoRendah / $totalKelurahanDiParepare) * 100, 2);
        $persenSedang = round(($risikoSedang / $totalKelurahanDiParepare) * 100, 2);
        $persenTinggi = round(($risikoTinggi / $totalKelurahanDiParepare) * 100, 2);

        return inertia('TrenStunting', [
            'summary' => [
                'total_kasus' => $totalKasus,
                'prediksi_kota' => $prediksiKota,
                'wilayah_berisiko' => $risikoTinggi // Jumlah kelurahan risiko tinggi
            ],
            'distribusi' => [
                'rendah' => $persenRendah,
                'sedang' => $persenSedang,
                'tinggi' => $persenTinggi
            ]
        ]);
    }

    public function getDistribusiRisiko(){
        // 1. Ambil data agregat jumlah stunting per kelurahan
        $dataKelurahan = \DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->select('penduduk.kelurahan', \DB::raw('COUNT(baduta.id) as total'))
            ->where('baduta.stunting', 'Ya')
            ->groupBy('penduduk.kelurahan')
            ->get();

        $totalKelurahanParepare = 22; 
        $tinggi = 0;
        $sedang = 0;
        $rendah = 0;

        // 2. Klasifikasikan kelurahan ke dalam kategori risiko
        foreach ($dataKelurahan as $kel) {
            if ($kel->total > 5) {
                $tinggi++;
            } elseif ($kel->total >= 3) {
                $sedang++;
            } else {
                $rendah++;
            }
        }

        // Kelurahan tanpa kasus stunting otomatis masuk kategori risiko rendah
        $rendah += ($totalKelurahanParepare - $dataKelurahan->count());

        return response()->json([
            'labels' => ["Rendah", "Sedang", "Tinggi"],
            'counts' => [$rendah, $sedang, $tinggi]
        ]);
    }
}