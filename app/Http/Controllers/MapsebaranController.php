<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Penduduk;
use App\Models\Baduta;
use App\Models\Bumil;
use Illuminate\Support\Carbon;

class MapsebaranController extends Controller
{
    public function show($nama)
    {
        try {
            // Ambil jumlah penduduk kategori 'baduta' berdasarkan kecamatan
            $jumlahBaduta = Penduduk::where('kecamatan', $nama)
                ->where('kategori', 'BADUTA')
                ->count();

            // Ambil jumlah penduduk kategori 'catin' berdasarkan kecamatan
            $jumlahCatin = Penduduk::where('kecamatan', $nama)
                ->where('kategori', 'CATIN')
                ->count();

            // Ambil jumlah penduduk kategori 'bumil' berdasarkan kecamatan
            $jumlahBumil = Penduduk::where('kecamatan', $nama)
                ->where('kategori', 'BUMIL')
                ->count();

            // Ambil jumlah penduduk kategori 'pasca persalinan' berdasarkan kecamatan
            $jumlahPascaPersalinan = Penduduk::where('kecamatan', $nama)
                ->where('kategori', 'Pasca Persalinan')
                ->count();

            return response()->json([
                'kecamatan' => $nama,
                'jumlah_baduta' => $jumlahBaduta,
                'jumlah_catin' => $jumlahCatin,
                'jumlah_bumil' => $jumlahBumil,
                'jumlah_pasca_persalinan' => $jumlahPascaPersalinan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

public function getSebaran($kecamatan)
{
    $badutaCount = Penduduk::where('kategori', 'BADUTA')
        ->where('kecamatan', $kecamatan)
        ->count();

    $badutaLaki = Penduduk::where('kategori', 'BADUTA')
        ->where('kecamatan', $kecamatan)
        ->where('jenis_kelamin', 'Laki-laki')
        ->count();

    $badutaPerempuan = Penduduk::where('kategori', 'BADUTA')
        ->where('kecamatan', $kecamatan)
        ->where('jenis_kelamin', 'Perempuan')
        ->count();

    $catinCount = Penduduk::where('kategori', 'CATIN')
        ->where('kecamatan', $kecamatan)
        ->count();

    $bumilCount = Penduduk::where('kategori', 'BUMIL')
        ->where('kecamatan', $kecamatan)
        ->count();

    $pascaPersalinanCount = Penduduk::where('kategori', 'PASCA PERSALINAN')
        ->where('kecamatan', $kecamatan)
        ->count();

    $bumilUsiaRemaja = 0;
    $bumilUsiaIdeal = 0;
    $bumilUsiaRisikoTinggi = 0;

    $bumilPenduduk = Penduduk::with('bumil')
        ->where('kategori', 'BUMIL')
        ->where('kecamatan', $kecamatan)
        ->get();

    foreach ($bumilPenduduk as $ibu) {
        $tglLahir = $ibu->tanggal_lahir;

        // Ambil tanggal awal hamil dari relasi bumil jika ada, jika tidak pakai tanggal hari ini sebagai fallback
        $tglHamil = optional($ibu->bumil)->tanggal_input ?? Carbon::now(); 

        $usiaSaatHamil = Carbon::parse($tglLahir)->diffInYears(Carbon::parse($tglHamil));

        if ($usiaSaatHamil < 20) {
            $bumilUsiaRemaja++;
        } elseif ($usiaSaatHamil <= 35) {
            $bumilUsiaIdeal++;
        } else {
            $bumilUsiaRisikoTinggi++;
        }
    }

    return response()->json([
        'baduta' => $badutaCount,
        'baduta_laki' => $badutaLaki,
        'baduta_perempuan' => $badutaPerempuan,
        'catin' => $catinCount,
        'bumil' => $bumilCount,
        'pasca_persalinan' => $pascaPersalinanCount,
        'bumil_usia_remaja' => $bumilUsiaRemaja,
        'bumil_usia_ideal' => $bumilUsiaIdeal,
        'bumil_usia_risiko' => $bumilUsiaRisikoTinggi,
    ]);
}


public function getUmurStatistik($kecamatan)
{
    // Rentang umur dalam bulan
    $umurGroups = [
        '0-5' => [0, 5],
        '6-11' => [6, 11],
        '12-23' => [12, 23],
        '24-59' => [24, 59],
        '> 59' => [60, 200],
    ];

    $result = [];

    foreach ($umurGroups as $label => [$min, $max]) {
        // Menghitung jumlah Baduta berdasarkan umur dalam bulan
        $result[$label] = Penduduk::where('kategori', 'BADUTA')
            ->where('kecamatan', $kecamatan)
            ->whereNotNull('tanggal_lahir')
            ->whereBetween(
                DB::raw('TIMESTAMPDIFF(MONTH, tanggal_lahir, CURDATE())'),
                [$min, $max]
            )
            ->count();
    }

    return response()->json($result);  // Mengembalikan data dalam format JSON
}
public function getStuntingPerKelurahan($kecamatan)
{
    try {
        // Ambil data Baduta (bayi)
        $baduta = DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kecamatan', $kecamatan)
            ->select(
                'penduduk.kelurahan',
                DB::raw("COUNT(CASE WHEN baduta.stunting = 'Ya' THEN 1 END) as bayi_stunting"),
                DB::raw("COUNT(*) as total_bayi")
            )
            ->groupBy('penduduk.kelurahan')
            ->get()
            ->keyBy('kelurahan');

        // Ambil data Bumil (ibu)
        $bumil = DB::table('bumil')
            ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kecamatan', $kecamatan)
            ->select(
                'penduduk.kelurahan',
                DB::raw("COUNT(CASE WHEN bumil.stunting = 'Beresiko' THEN 1 END) as ibu_stunting"),
                DB::raw("COUNT(*) as total_ibu")
            )
            ->groupBy('penduduk.kelurahan')
            ->get()
            ->keyBy('kelurahan');

        // Gabungkan berdasarkan kelurahan
        $kelurahans = $baduta->keys()->merge($bumil->keys())->unique();

        $data = $kelurahans->map(function ($kel) use ($baduta, $bumil) {
            $b = $baduta->get($kel);
            $i = $bumil->get($kel);

            $bayi_stunting = $b->bayi_stunting ?? 0;
            $total_bayi = $b->total_bayi ?? 0;
            $ibu_stunting = $i->ibu_stunting ?? 0;
            $total_ibu = $i->total_ibu ?? 0;

            return [
                'kelurahan' => $kel,
                'bayi_stunting' => $bayi_stunting,
                'ibu_stunting' => $ibu_stunting,
                'proporsi_bayi' => $total_bayi > 0 ? round(($bayi_stunting / $total_bayi) * 100, 2) . '%' : '0%',
                'proporsi_ibu' => $total_ibu > 0 ? round(($ibu_stunting / $total_ibu) * 100, 2) . '%' : '0%',
            ];
        });

        return response()->json($data->values());
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function getTTDStatistik($kecamatan)
{
    // Data dari tabel bumil
    $bumilTotal = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->count();

    $bumilYa = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->where('bumil.mendapatkan_tablet_tambah_darah', 'Ya')
        ->count();

    // Data dari tabel catin
    $catinTotal = DB::table('catin')
        ->join('penduduk', 'catin.nik_catin1', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->count();

    $catinYa = DB::table('catin')
        ->join('penduduk', 'catin.nik_catin1', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->where('catin.mendapatkan_tablet_tambah_darah', 'Ya')
        ->count();

    // Gabungan total dan jumlah "Ya"
    $total = $bumilTotal + $catinTotal;
    $jumlahYa = $bumilYa + $catinYa;

    return response()->json([
        'total' => $total,
        'jumlah_ya' => $jumlahYa
    ]);
}
public function getIbuAnakLebihDari2($kecamatan)
{
    // Data dari tabel bumil
    $bumilData = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('bumil.jumlah_anak_kandung')
        ->get();

    // Data dari tabel baduta
    $badutaData = DB::table('baduta')
        ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('baduta.jumlah_anak_kandung')
        ->get();

    // Gabungkan dan hitung
    $allData = $bumilData->merge($badutaData);

    $totalIbu = $allData->count();
    $lebihDari2 = $allData->filter(fn($item) => (int) $item->jumlah_anak_kandung > 2)->count();

    return response()->json([
        'total' => $totalIbu,
        'lebih_dari_2' => $lebihDari2,
    ]);
}
public function getAksesAirMinumLayak($kecamatan)
{
    // Daftar sumber air minum yang dianggap layak
    $layak = [
        "Air kemasan",
        'Isi ulang',
        "Ledeng/PAM",
        "Sumur bor/Pompa",
        "Sumur terlindungi"
    ];

    // Ambil data dari tabel catin
    $catinData = DB::table('catin')
        ->join('penduduk', 'catin.nik_catin1', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('catin.sumber_air_minum')
        ->get();
    $bumilData = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('bumil.sumber_air_minum')
        ->get();

    // Ambil data dari tabel baduta
    $badutaData = DB::table('baduta')
        ->join('penduduk', 'penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('baduta.sumber_air_minum')
        ->get();

    // Gabungkan data
    $allData = $catinData->merge($badutaData)->merge($bumilData);

    $total = $allData->count();
    $layakCount = $allData->filter(fn($item) =>
        in_array($item->sumber_air_minum, $layak)
    )->count();

    return response()->json([
        'total' => $total,
        'layak' => $layakCount,
        'tidak_layak' => $total - $layakCount,
    ]);
}

public function getPrematur($kecamatan)
{
    $badutaData = DB::table('baduta')
        ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('umur_kehamilan_saat_lahir')
        ->get();

    $total = $badutaData->count();
    $prematur = $badutaData->filter(fn($item) => $item->umur_kehamilan_saat_lahir < 37)->count();

    return response()->json([
        'total' => $total,
        'prematur' => $prematur,
        'tidak_prematur' => $total - $prematur,
    ]);
}

public function getPenggunaanKontrasepsi($kecamatan)
{
    $ibuData = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('menggunakan_alat_kontrasepsi')
        ->get();

    $bayiData = DB::table('baduta')
        ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('menggunakan_alat_kontrasepsi')
        ->get();

    $all = $ibuData->merge($bayiData);
    $total = $all->count();
    $pakai = $all->filter(fn($i) => $i->menggunakan_alat_kontrasepsi && strtolower($i->menggunakan_alat_kontrasepsi) != 'tidak')->count();

    return response()->json([
        'total' => $total,
        'menggunakan' => $pakai,
        'tidak_menggunakan' => $total - $pakai,
    ]);
}

public function getPerokokTerpapar($kecamatan)
{
    $ibu = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('meerokok_terpapar')
        ->get();

    $bayi = DB::table('baduta')
        ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('meerokok_terpapar')
        ->get();

    $all = $ibu->merge($bayi);
    $total = $all->count();
    $terpapar = $all->filter(fn($i) => $i->meerokok_terpapar && strtolower($i->meerokok_terpapar) != 'tidak')->count();

    return response()->json([
        'total' => $total,
        'terpapar' => $terpapar,
        'tidak_terpapar' => $total - $terpapar,
    ]);
}

public function getTabletTambahDarah($kecamatan)
{
    $data = DB::table('bumil')
        ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
        ->where('penduduk.kecamatan', $kecamatan)
        ->select('meminum_table_tambah_darah')
        ->get();

    $total = $data->count();
    $meminum = $data->filter(fn($i) => $i->meminum_table_tambah_darah && strtolower($i->meminum_table_tambah_darah) != 'tidak')->count();

    return response()->json([
        'total' => $total,
        'meminum' => $meminum,
        'tidak_meminum' => $total - $meminum,
    ]);
}

}