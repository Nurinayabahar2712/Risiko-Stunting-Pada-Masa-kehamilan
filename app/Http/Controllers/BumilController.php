<?php

namespace App\Http\Controllers;

use App\Models\Bumil;
use App\Helpers\BumilHelper; // Ini boleh dibiarkan atau dihapus jika tidak dipakai
use App\Models\Penduduk;
use App\Models\KunjunganBumil;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // <--- WAJIB: Tambahkan ini untuk komunikasi ke Python

class BumilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Bumil::with('penduduk')->orderBy('created_at', 'desc');

        if (!$user->hasRole(['admin','superadmin'])) {
            $query->where('niktpk', $user->NIK);
        }

        $bumils = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'tgl_kunjungan' => $item->tgl_kunjungan,
                'mendapatkan_tablet_tambah_darah' => $item->mendapatkan_tablet_tambah_darah,
                'meminum_table_tambah_darah' => $item->meminum_table_tambah_darah,
                'meerokok_terpapar' => $item->meerokok_terpapar,
                'menggunakan_alat_kontrasepsi' => $item->menggunakan_alat_kontrasepsi,
                'usia_kehamilan' => $item->usia_kehamilan,
                'tinggi_badan' => $item->tinggi_badan,
                'berat_badan_saat_ini' => $item->berat_badan_saat_ini,
                'kadar_hemoglobin' => $item->kadar_hemoglobin,
                'LILA' => $item->LILA,
                'taksiran_berat_janin' => $item->taksiran_berat_janin,
                'riwayat_penyakit' => $item->riwayat_penyakit,
                'niktpk' => $item->niktpk,
                'nik' => $item->penduduk->nik,
                'nama' => $item->penduduk->nama,
                'kecamatan' => $item->penduduk->kecamatan,
                'kelurahan' => $item->penduduk->kelurahan,
                'stunting' => $item->stunting, // Pastikan ini terkirim ke frontend
            ];
        });

        return Inertia::render('Bumil/Index', [
            'bumils' => $bumils,
        ]);
    }

    public function create(Request $request)
    {
        $penduduks = Penduduk::all();
        return Inertia::render('Bumil/Create', [
            'penduduks' => $penduduks,
            'penduduk_nik' => $request->nik,
        ]);
    }

    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        $data = $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'tgl_kunjungan' => 'required|date',
            'usia_kehamilan' => 'required|integer',
            'TUF' => 'nullable|integer',
            'jumlah_anak_kandung' => 'required|integer',
            'tgl_lahir_ank_terakhir' => 'required|date',
            'tinggi_badan' => 'required|integer',
            'berat_badan_sebelum_hamil' => 'required|numeric',
            'berat_badan_saat_ini' => 'required|numeric',
            'indeks_massa_tubuh' => 'required|numeric',
            'kadar_hemoglobin' => 'required|numeric',
            'LILA' => 'required|numeric',
            'riwayat_penyakit' => 'nullable|string',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'meerokok_terpapar' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_table_tambah_darah' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
            'taksiran_berat_janin' => 'nullable|numeric',
            'taksiran_berat_janin_diukur' => 'nullable|string',
        ]);

        if (isset($data['metode_kontrasepsi_dipilih']) && is_array($data['metode_kontrasepsi_dipilih'])) {
            $data['metode_kontrasepsi_dipilih'] = json_encode($data['metode_kontrasepsi_dipilih']);
        }

        $data['niktpk'] = auth()->user()->NIK;
        $penduduk = Penduduk::where('nik', $data['penduduk_nik'])->first();

        // --- 2. LOGIKA AI (SKRINING AWAL) ---
        // Kita hitung dan kirim ke Python SEKARANG JUGA
        
        // A. Hitung Usia Ibu & Anak Terakhir
        $usiaIbu = Carbon::parse($penduduk->tanggal_lahir)->age;
        
        $usiaAnakTerakhirBulan = 12; // Default
        if ($request->tgl_lahir_ank_terakhir) {
            $usiaAnakTerakhirBulan = Carbon::parse($request->tgl_lahir_ank_terakhir)->diffInMonths(now());
        }

        // B. Konversi Data ke Angka (0 atau 1)
        // Rokok
        $rokokAngka = ($request->meerokok_terpapar == 'Ya') ? 1 : 0;
        
        // Tablet Darah
        $tabletAngka = ($request->meminum_table_tambah_darah == 'Ya') ? 1 : 0;
        
        // Penyakit (Jika ada isi teks selain 'Tidak'/'Kosong' dianggap ada penyakit)
        $penyakitAngka = (!empty($request->riwayat_penyakit) && $request->riwayat_penyakit != 'Tidak') ? 1 : 0;

        // Sumber Air Layak
        $airLayak = [
            "Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", 
            "Sumur terlindungi", "Mata air terlindungi", "Air hujan"
        ];
        $sumberAirAngka = in_array($request->sumber_air_minum, $airLayak) ? 1 : 0;

        // Jamban
        $jambanAngka = ($request->fasilitas_BAB == 'Tidak ada') ? 0 : 1;

        // C. Susun Paket Data untuk Python
        $payload = [
            'usia_ibu' => $usiaIbu,
            'jumlah_anak' => (int) $request->jumlah_anak_kandung,
            'usia_anak_terakhir' => $usiaAnakTerakhirBulan,
            'usia_kehamilan' => (int) $request->usia_kehamilan,
            'tfu' => (int) $request->TUF, // Pastikan input TUF ada, atau 0
            'tb_ibu' => (float) $request->tinggi_badan,
            'bb_sebelum' => (float) $request->berat_badan_sebelum_hamil,
            'bb_sekarang' => (float) $request->berat_badan_saat_ini,
            'imt' => (float) $request->indeks_massa_tubuh,
            'hb' => (float) $request->kadar_hemoglobin,
            'lila' => (float) $request->LILA,
            'sumber_air' => $sumberAirAngka,
            'jamban' => $jambanAngka,
            'tablet_darah' => $tabletAngka,
            'rokok' => $rokokAngka,
            'penyakit' => $penyakitAngka
        ];

        // D. Tembak ke API Python
        $hasilPrediksi = 'Tidak Beresiko'; // Default aman

        try {
            $response = Http::timeout(10)->post('https://inaya2712-prediksi-stunting-skripsi.hf.space/predict', $payload);
            
            if ($response->successful()) {
                $dataRespon = $response->json();
                if (isset($dataRespon['prediksi'])) {
                    $hasilPrediksi = ($dataRespon['prediksi'] == 1) ? 'Beresiko' : 'Tidak Beresiko';
                }
            }
        } catch (\Exception $e) {
            // Jika Python mati, biarkan tersimpan tapi status default
            // Anda bisa log errornya jika perlu
            \Log::error("Gagal koneksi ke Python saat Data Bumil Baru: " . $e->getMessage());
        }

        // --- 3. SIMPAN KE DATABASE ---
        // Masukkan hasil prediksi ke dalam array data yang akan disimpan
        $data['stunting'] = $hasilPrediksi;

        // Simpan Data Bumil
        Bumil::create($data);

        return redirect()->route('penduduk.index')->with('success', 'Data Bumil berhasil disimpan. Status Awal: ' . $hasilPrediksi);
    }

    public function update(Request $request, $nik)
    {
        // 1. Validasi Input
        $data = $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'usia_kehamilan' => 'required|integer',
            'TUF' => 'nullable|integer',
            'jumlah_anak_kandung' => 'required|integer',
            'tgl_lahir_ank_terakhir' => 'required|date',
            'tinggi_badan' => 'required|integer',
            'berat_badan_sebelum_hamil' => 'required|numeric',
            'berat_badan_saat_ini' => 'required|numeric',
            'indeks_massa_tubuh' => 'required|numeric',
            'kadar_hemoglobin' => 'required|numeric',
            'LILA' => 'required|numeric',
            'riwayat_penyakit' => 'nullable|string',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'meerokok_terpapar' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_table_tambah_darah' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
            'taksiran_berat_janin' => 'nullable|numeric',
            'taksiran_berat_janin_diukur' => 'nullable|string',
            // Kita hapus validasi 'stunting' karena stunting akan dihitung ulang
        ]);

        $data['niktpk'] = auth()->user()->NIK;

        if (isset($data['metode_kontrasepsi_dipilih']) && is_array($data['metode_kontrasepsi_dipilih'])) {
            $data['metode_kontrasepsi_dipilih'] = json_encode($data['metode_kontrasepsi_dipilih']);
        }

        $bumil = Bumil::where('penduduk_nik', $nik)->firstOrFail();
        $penduduk = Penduduk::where('nik', $data['penduduk_nik'])->first();

        // --- TAMBAHAN LOGIKA UPDATE: HITUNG ULANG STUNTING ---
        // Jika data diupdate, status resiko mungkin berubah, jadi kita hitung ulang

        $usiaIbu = Carbon::parse($penduduk->tanggal_lahir)->age;
        $usiaAnakTerakhirBulan = 12;
        if ($request->tgl_lahir_ank_terakhir) {
            $usiaAnakTerakhirBulan = Carbon::parse($request->tgl_lahir_ank_terakhir)->diffInMonths(now());
        }

        $rokokAngka = ($request->meerokok_terpapar == 'Ya') ? 1 : 0;
        $tabletAngka = ($request->meminum_table_tambah_darah == 'Ya') ? 1 : 0;
        $penyakitAngka = (!empty($request->riwayat_penyakit) && $request->riwayat_penyakit != 'Tidak') ? 1 : 0;
        
        $airLayak = ["Air kemasan/Isi ulang", "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi", "Mata air terlindungi", "Air hujan"];
        $sumberAirAngka = in_array($request->sumber_air_minum, $airLayak) ? 1 : 0;
        $jambanAngka = ($request->fasilitas_BAB == 'Tidak ada') ? 0 : 1;

        $payload = [
            'usia_ibu' => $usiaIbu,
            'jumlah_anak' => (int) $request->jumlah_anak_kandung,
            'usia_anak_terakhir' => $usiaAnakTerakhirBulan,
            'usia_kehamilan' => (int) $request->usia_kehamilan,
            'tfu' => (int) $request->TUF,
            'tb_ibu' => (float) $request->tinggi_badan,
            'bb_sebelum' => (float) $request->berat_badan_sebelum_hamil,
            'bb_sekarang' => (float) $request->berat_badan_saat_ini,
            'imt' => (float) $request->indeks_massa_tubuh,
            'hb' => (float) $request->kadar_hemoglobin,
            'lila' => (float) $request->LILA,
            'sumber_air' => $sumberAirAngka,
            'jamban' => $jambanAngka,
            'tablet_darah' => $tabletAngka,
            'rokok' => $rokokAngka,
            'penyakit' => $penyakitAngka
        ];

        try {
            $response = Http::timeout(10)->post('https://inaya2712-prediksi-stunting-skripsi.hf.space/predict', $payload);
            if ($response->successful()) {
                $dataRespon = $response->json();
                if (isset($dataRespon['prediksi'])) {
                    $data['stunting'] = ($dataRespon['prediksi'] == 1) ? 'Beresiko' : 'Tidak Beresiko';
                }
            }
        } catch (\Exception $e) {
            // Jika error, gunakan status lama agar tidak hilang/error
             \Log::error("Gagal update prediksi Python: " . $e->getMessage());
        }

        $bumil->update($data);

        return redirect()->route('penduduk.index')->with('success', 'Data Bumil berhasil diperbarui.');
    }

    public function show($nik)
    {
        $bumil = Bumil::with('penduduk', 'kunjungan')->where('penduduk_nik', $nik)->firstOrFail();
        $penduduk = $bumil->penduduk;

        $metodeKontrasepsiDipilih = json_decode($bumil->metode_kontrasepsi_dipilih, true) ?: [];
        if (!is_array($metodeKontrasepsiDipilih)) {
            $metodeKontrasepsiDipilih = [];
        }

        return Inertia::render('Bumil/Show', [
            'bumil' => [
                'nama' => $penduduk->nama,
                'nik' => $penduduk->nik,
                'no_hp' => $penduduk->no_hp,
                'tanggal_lahir' => $penduduk->tanggal_lahir,
                'usia' => Carbon::parse($penduduk->tanggal_lahir)->age,
                'jenis_kelamin' => $penduduk->jenis_kelamin,
                'usia_kehamilan' => $bumil->usia_kehamilan,
                'jumlah_anak_kandung' => $bumil->jumlah_anak_kandung,
                'tgl_lahir_ank_terakhir' => $bumil->tgl_lahir_ank_terakhir,
                'berat_badan_saat_ini' => $bumil->berat_badan_saat_ini,
                'tinggi_badan' => $bumil->tinggi_badan,
                'indeks_massa_tubuh' => $bumil->indeks_massa_tubuh,
                'LILA' => $bumil->LILA,
                'kadar_hemoglobin' => $bumil->kadar_hemoglobin,
                'sudah_dapat_info_kontrasepsi' => $bumil->sudah_dapat_info_kontrasepsi,
                'metode_kontrasepsi_dipilih' => $metodeKontrasepsiDipilih,
                'menggunakan_alat_kontrasepsi' => $bumil->menggunakan_alat_kontrasepsi,
                'riwayat_penyakit' => $bumil->riwayat_penyakit,
                'sumber_air_minum' => $bumil->sumber_air_minum,
                'fasilitas_BAB' => $bumil->fasilitas_BAB,
                'merokok_terpapar' => $bumil->meerokok_terpapar,
                'mendapatkan_tablet_tambah_darah' => $bumil->mendapatkan_tablet_tambah_darah,
                'meminum_table_tambah_darah' => $bumil->meminum_table_tambah_darah,
                'penyuluhan_KIE' => $bumil->penyuluhan_KIE,
                'fasilitas_layanan_rujukan' => $bumil->fasilitas_layanan_rujukan,
                'fasilitas_bantuan_sosial' => $bumil->fasilitas_bantuan_sosial,
                'stunting' => $bumil->stunting,
                'kunjungan' => $bumil->kunjungan ?? [],
            ],
            'kunjungan' => $bumil->kunjungan->map(function ($k) {
                return [
                    'id' => $k->id,
                    'tanggal_kunjungan' => $k->tanggal_kunjungan,
                    'usia_kehamilan' => $k->usia_kehamilan,
                    'berat_badan_saat_ini' => $k->berat_badan_saat_ini,
                    'indeks_massa_tubuh' => $k->indeks_massa_tubuh,
                    'kadar_hemoglobin' => $k->kadar_hemoglobin,
                    'LILA' => $k->LILA,
                ];
            }),
            'user' => Auth::user(),
        ]);
    }

    public function edit($nik)
    {
        $bumil = Bumil::where('penduduk_nik', $nik)->firstOrFail();
        $penduduk = Penduduk::where('nik', $nik)->firstOrFail();
        $bumil->metode_kontrasepsi_dipilih = json_decode($bumil->metode_kontrasepsi_dipilih, true) ?: [];

        return Inertia::render('Bumil/Edit', [
            'bumil' => $bumil,
            'penduduk' => $penduduk,
        ]);
    }

    public function destroy($id)
    {
        $bumil = Bumil::findOrFail($id);
        $bumil->delete();

        return redirect()->route('bumil.index')->with('success', 'Data bumil berhasil dihapus.');
    }
}