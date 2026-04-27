<?php

namespace App\Http\Controllers;

use App\Models\KunjunganBumil;
use App\Models\Bumil;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class KunjunganBumilController extends Controller
{
    public function store(Request $request)
    {
        // --- 1. VALIDASI INPUT DARI VUE ---
        $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'tanggal' => 'required|date',
            'usia_kehamilan' => 'required|integer',
            'TUF' => 'required|integer', // Di Python diminta 'tfu'
            'tinggi_badan' => 'required|numeric',
            'berat_badan_sebelum_hamil' => 'required|numeric',
            'berat_badan_saat_ini' => 'required|numeric',
            'indeks_massa_tubuh' => 'required|numeric',
            'kadar_hemoglobin' => 'required|numeric',
            'LILA' => 'required|numeric',
            // Field di bawah ini boleh nullable di form, tapi harus diproses
            'sumber_air_minum' => 'nullable',
            'fasilitas_BAB' => 'nullable',
            'meerokok_terpapar' => 'nullable',
            'mendapatkan_tablet_tambah_darah' => 'nullable',
            'meminum_table_tambah_darah' => 'nullable',
            'fasilitas_layanan_rujukan' => 'nullable',
        ]);

        // --- 2. PERSIAPAN DATA UNTUK PYTHON ---
        
        // Ambil data Penduduk & Bumil untuk melengkapi data yang kurang di form
        $penduduk = Penduduk::where('nik', $request->penduduk_nik)->first();
        $dataBumilLama = Bumil::where('penduduk_nik', $request->penduduk_nik)->first();

        // A. Hitung Usia Ibu
        $usiaIbu = Carbon::parse($penduduk->tanggal_lahir)->age;

        // B. Hitung Usia Anak Terakhir (Bulan)
        // Jika tidak ada data di database, kita beri nilai default (misal 12 bulan) agar tidak error
        $usiaAnakTerakhirBulan = 12; 
        if ($dataBumilLama && $dataBumilLama->tgl_lahir_ank_terakhir) {
            $usiaAnakTerakhirBulan = Carbon::parse($dataBumilLama->tgl_lahir_ank_terakhir)->diffInMonths(now());
        }

        // C. Ambil Jumlah Anak
        $jumlahAnak = ($dataBumilLama && $dataBumilLama->jumlah_anak_kandung) ? $dataBumilLama->jumlah_anak_kandung : 1;

        // D. KONVERSI TEKS KE ANGKA (PENTING!)
        // Python butuh angka, Vue kirim teks "Ya"/"Tidak"
        
        // Rokok: Ya = 1, Tidak = 0
        $rokokAngka = ($request->meerokok_terpapar == 'Ya') ? 1 : 0;
        
        // Tablet Darah: Ya = 1, Tidak = 0
        $tabletAngka = ($request->meminum_table_tambah_darah == 'Ya') ? 1 : 0;
        
        // Riwayat Penyakit (Ambil dari Bumil karena di form kunjungan tidak ada)
        $penyakitAngka = ($dataBumilLama && $dataBumilLama->riwayat_penyakit == 'Ya') ? 1 : 0;

        // Sumber Air (Sesuaikan logika ini dengan saat training model!)
        // Asumsi: Air Layak = 1, Tidak Layak = 0
        $airLayak = [
            "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", 
            "Sumur terlindungi", "Mata air terlindungi", "Air hujan"
        ];
        $sumberAirAngka = in_array($request->sumber_air_minum, $airLayak) ? 1 : 0;

        // Jamban
        $jambanAngka = ($request->fasilitas_BAB == 'Tidak ada') ? 0 : 1;

        // --- 3. SUSUN PAYLOAD API ---
        // Kunci array (sebelah kiri) HARUS SAMA dengan `data.get(...)` di app.py
        $payload = [
            'usia_ibu' => $usiaIbu,
            'jumlah_anak' => $jumlahAnak,
            'usia_anak_terakhir' => $usiaAnakTerakhirBulan,
            'usia_kehamilan' => $request->usia_kehamilan,
            'tfu' => $request->TUF,
            'tb_ibu' => $request->tinggi_badan,
            'bb_sebelum' => $request->berat_badan_sebelum_hamil,
            'bb_sekarang' => $request->berat_badan_saat_ini,
            'imt' => $request->indeks_massa_tubuh,
            'hb' => $request->kadar_hemoglobin,
            'lila' => $request->LILA,
            'sumber_air' => $sumberAirAngka,    // Mengirim 1 atau 0
            'jamban' => $jambanAngka,           // Mengirim 1 atau 0
            'tablet_darah' => $tabletAngka,     // Mengirim 1 atau 0
            'rokok' => $rokokAngka,             // Mengirim 1 atau 0
            'penyakit' => $penyakitAngka        // Mengirim 1 atau 0
        ];

        // --- 4. KIRIM KE PYTHON ---
        $hasilPrediksi = 'Tidak Beresiko'; // Default aman
        
        try {
            // Timeout 15 detik buat jaga-jaga kalau laptop lambat load model
            // Pastikan port 5000 sesuai dengan terminal Python Anda
            $response = Http::timeout(15)->post('https://inaya2712-prediksi-stunting-skripsi.hf.space/predict', $payload);
            
            if ($response->successful()) {
                $dataRespon = $response->json();
                // app.py mengembalikan: {'prediksi': 1, ...}
                if (isset($dataRespon['prediksi'])) {
                    $hasilPrediksi = ($dataRespon['prediksi'] == 1) ? 'Beresiko' : 'Tidak Beresiko';
                }
            }
        } catch (\Exception $e) {
            // Jika Python mati, biarkan tersimpan tapi status default/error
            // Anda bisa log errornya: \Log::error($e->getMessage());
            $hasilPrediksi = 'Gagal Prediksi'; 
        }

        // --- 5. SIMPAN KE DATABASE ---

        // A. Simpan Data Kunjungan
        $kunjungan = new KunjunganBumil();
        $kunjungan->fill([
            'penduduk_nik' => $request->penduduk_nik,
            'tanggal_kunjungan' => $request->tanggal,
            'usia_kehamilan' => $request->usia_kehamilan,
            'TUF' => $request->TUF,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan_sebelum_hamil' => $request->berat_badan_sebelum_hamil,
            'berat_badan_saat_ini' => $request->berat_badan_saat_ini,
            'indeks_massa_tubuh' => $request->indeks_massa_tubuh,
            'kadar_hemoglobin' => $request->kadar_hemoglobin,
            'LILA' => $request->LILA,
            'menggunakan_alat_kontrasepsi' => $request->menggunakan_alat_kontrasepsi,
            'sumber_air_minum' => $request->sumber_air_minum,
            'fasilitas_BAB' => $request->fasilitas_BAB,
            'meerokok_terpapar' => $request->meerokok_terpapar,
            'mendapatkan_tablet_tambah_darah' => $request->mendapatkan_tablet_tambah_darah,
            'meminum_table_tambah_darah' => $request->meminum_table_tambah_darah,
            'penyuluhan_KIE' => $request->penyuluhan_KIE,
            'fasilitas_layanan_rujukan' => $request->fasilitas_layanan_rujukan,
            'fasilitas_bantuan_sosial' => $request->fasilitas_bantuan_sosial,
            // PENTING: Simpan hasil prediksi
            'stunting' => $hasilPrediksi, 
        ]);
        $kunjungan->save();

        // B. Update Status di Tabel Induk (Bumil)
        if ($dataBumilLama) {
            // Update status resiko terbaru
            $dataBumilLama->stunting = $hasilPrediksi;
            
            // Update data kesehatan terbaru agar data induk selalu fresh
            $dataBumilLama->usia_kehamilan = $request->usia_kehamilan;
            $dataBumilLama->TUF = $request->TUF;
            $dataBumilLama->tinggi_badan = $request->tinggi_badan;
            $dataBumilLama->berat_badan_saat_ini = $request->berat_badan_saat_ini;
            $dataBumilLama->indeks_massa_tubuh = $request->indeks_massa_tubuh;
            $dataBumilLama->kadar_hemoglobin = $request->kadar_hemoglobin;
            $dataBumilLama->LILA = $request->LILA;
            
            $dataBumilLama->save();
        }

        // --- 6. REDIRECT ---
        return redirect()->route('bumil.show', ['nik' => $request->penduduk_nik])
            ->with('success', 'Data kunjungan disimpan. Status Resiko: ' . $hasilPrediksi);
    }

    // --- FUNGSI LAIN (Show, Create) BIARKAN TETAP SEPERTI ASLINYA ---
    public function showKunjunganBumil($nik, $id)
    {
        $kunjungan = KunjunganBumil::where('penduduk_nik', $nik)->where('id', $id)->firstOrFail();
        $bumil = Bumil::where('penduduk_nik', $nik)->firstOrFail();
        return Inertia::render('Bumil/TambahKunjunganshow', [
            'kunjungan' => $kunjungan,
            'bumil' => $bumil
        ]);
    }

    public function create($nik)
{
    $penduduk = Penduduk::where('nik', $nik)->firstOrFail();
    
    // Ambil Kunjungan Terakhir
    $kunjunganTerakhir = KunjunganBumil::where('penduduk_nik', $nik)
                            ->orderBy('tanggal_kunjungan', 'desc')
                            ->first();

    // TAMBAHAN: Ambil Data Induk Bumil
    $dataBumil = Bumil::where('penduduk_nik', $nik)->first();
    // --- TAMBAHKAN BARIS INI SEMENTARA: ---
    return Inertia::render('Bumil/TambahKunjungan', [
        'penduduk_nik' => $penduduk->nik,
        'nama' => $penduduk->nama,
        'kunjungan_terakhir' => $kunjunganTerakhir,
        // Kirim data bumil ini ke Vue:
        'data_bumil' => $dataBumil 
    ]);
}
}