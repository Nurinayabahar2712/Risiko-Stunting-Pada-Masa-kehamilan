<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Baduta;
use App\Models\Bumil;
use App\Models\PanduGenre;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\News;
class DashboardController extends Controller
{
public function index()
{
    $user = Auth::user();
    $tpkNik = $user->NIK;
    

    // === ADMIN View ===
    $totalPenduduk = Penduduk::count();

    $totalBaduta = Baduta::count();
    $totalBumil = Bumil::count();

    $badutaStunting = Baduta::where('stunting', 'Ya')->count();
    $bumilStunting = Bumil::where('stunting', 'Beresiko')->count();
    $totalStunting = $badutaStunting + $bumilStunting;

    // Perkembangan Baduta Beresikong stunting dan tertangani oleh Pandu Genre
    $badutaStuntingNIKs = Baduta::where('stunting', 'Ya')->pluck('penduduk_nik');
    $jumlahTertangani = PanduGenre::count();

    // Hitung persentase perkembangan
    $persentasePerkembangan = $badutaStunting > 0
        ? round(($jumlahTertangani / $badutaStunting))
        : 0;

    // Persentase stunting per kategori
    $persentaseBaduta = $totalBaduta > 0 ? round(($badutaStunting / $totalBaduta) * 100, 2) : 0;
    $persentaseBumil = $totalBumil > 0 ? round(($bumilStunting / $totalBumil) * 100, 2) : 0;

    // Gender count untuk admin
    $adminGenderCount = Penduduk::select('jenis_kelamin', DB::raw('count(*) as jumlah'))
        ->groupBy('jenis_kelamin')
        ->pluck('jumlah', 'jenis_kelamin');

    // === TPK View ===
    $pendudukCount = Penduduk::where('niktpk', $tpkNik)->count();
    $badutaCount = Penduduk::where('niktpk', $tpkNik)->where('kategori', 'BADUTA')->count();
    $bumilCount = Penduduk::where('niktpk', $tpkNik)->where('kategori', 'BUMIL')->count();
    $catinCount = Penduduk::where('niktpk', $tpkNik)->where('kategori', 'CATIN')->count();
    $pasperCount = Penduduk::where('niktpk', $tpkNik)->where('kategori', 'Pasca Persalinan')->count();

    $badutaStuntingtpk = Baduta::where('niktpk', $tpkNik)->where('stunting', 'Ya')->count();
    $bumilStuntingtpk = Bumil::where('niktpk', $tpkNik)->where('stunting', 'Beresiko')->count();
    $totalStuntingtpk = $badutaStuntingtpk + $bumilStuntingtpk;

    $genderCount = Penduduk::where('niktpk', $tpkNik)
        ->select('jenis_kelamin', DB::raw('count(*) as jumlah'))
        ->groupBy('jenis_kelamin')
        ->pluck('jumlah', 'jenis_kelamin');

    return Inertia::render('Dashboard', [
        'totalPerKategori' => $totalPenduduk,
        'totalStunting' => $totalStunting,
        'totalPerkembangan' => $jumlahTertangani,
        'persentasebaduta' => $badutaStunting ,
        'persentasebumil' => $bumilStunting,
        'adminGenderCount' => [
            'Laki' => $adminGenderCount['Laki-laki'] ?? 0,
            'Perempuan' => $adminGenderCount['Perempuan'] ?? 0,
        ],
        'tpkData' => [
            'penduduk' => $pendudukCount,
            'baduta' => $badutaStuntingtpk,
            'bumil' => $bumilStuntingtpk,
            'stuntingTotalTPK' => $totalStuntingtpk,
            'genderCount' => [
                'Laki' => $genderCount['Laki-laki'] ?? 0,
                'Perempuan' => $genderCount['Perempuan'] ?? 0,
            ],
        ],
    ]);
}



    public function grafikStunting()
    {
        // Gabungkan data dari tabel baduta dan bumil
        $baduta = DB::table('baduta')
            ->select(DB::raw("'Baduta' as kategori"), 'stunting', DB::raw('COUNT(*) as total'))
            ->groupBy('stunting');

        $bumil = DB::table('bumil')
            ->select(DB::raw("'Bumil' as kategori"), 'stunting', DB::raw('COUNT(*) as total'))
            ->groupBy('stunting');

        // Union kedua tabel
        $data = $baduta->unionAll($bumil)->get();

        return response()->json($data);
    }

    public function locations()
    {
        // Ambil lokasi Baduta
        $baduta = Baduta::with('anak:nik,nama')
            ->select('penduduk_nik', 'latitude', 'longitude')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama' => $item->anak->nama ?? 'Tidak diketahui',
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'penduduk_nik' => $item->penduduk_nik,
                    'kategori' => 'BADUTA',
                ];
            });

        // Ambil lokasi BUMIL dengan join ke tabel penduduk
        $bumil = DB::table('bumil')
            ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kategori', 'BUMIL')
            ->select('bumil.id', 'penduduk.nama', 'bumil.latitude', 'bumil.longitude', 'bumil.penduduk_nik')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama' => $item->nama ?? 'Tidak diketahui',
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'penduduk_nik' => $item->penduduk_nik,
                    'kategori' => 'BUMIL',
                ];
            });

        // Gabungkan hasil BADUTA dan BUMIL
        $locations = $baduta->merge($bumil);

        return response()->json($locations);
    }

public function grafikStuntingPerBulan()
{
    $baduta = DB::table('baduta')
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H') as waktu, 'Baduta' as kategori, COUNT(*) as total")
        ->where('stunting', 'Ya')
        ->groupBy('waktu')
        ->orderBy('waktu')
        ->get();

    $bumil = DB::table('bumil')
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H') as waktu, 'Bumil' as kategori, COUNT(*) as total")
        ->where('stunting', 'Beresiko')
        ->groupBy('waktu')
        ->orderBy('waktu')
        ->get();

    $data = $baduta->merge($bumil)->sortBy('waktu')->values();

    return response()->json($data);
}


    public function kategoriPerKecamatan()
    {

        $data = DB::table('penduduk')
            ->select('kecamatan', 'kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kecamatan', 'kategori')
            ->get();

        $result = [];
        $categories = ['BADUTA', 'BUMIL', 'CATIN', 'Pasca Persalinan', 'Penduduk'];

        foreach ($data as $item) {

            if (!isset($result[$item->kecamatan])) {
                $result[$item->kecamatan] = [
                    'kecamatan' => $item->kecamatan,
                    'BADUTA' => 0,
                    'BUMIL' => 0,
                    'CATIN' => 0,
                    'Pasca Persalinan' => 0,
                    'Penduduk' => 0,
                ];
            }


            $result[$item->kecamatan][$item->kategori] = $item->total;
        }
        $formattedData = array_values($result);
        return response()->json($formattedData);
    }

    public function kategoriOlehTPK()
{
        $nikTPK = Auth::user()->NIK;

    $data = DB::table('penduduk')
        ->select('kecamatan', 'kategori', DB::raw('COUNT(*) as total'))
        ->where('niktpk', $nikTPK)
        ->groupBy('kecamatan', 'kategori')
        ->get();

    $result = [];
    $categories = ['BADUTA', 'BUMIL', 'CATIN', 'Pasca Persalinan', 'Penduduk'];

    foreach ($data as $item) {
        if (!isset($result[$item->kecamatan])) {
            $result[$item->kecamatan] = array_merge(['kecamatan' => $item->kecamatan], array_fill_keys($categories, 0));
        }

        $result[$item->kecamatan][$item->kategori] = $item->total;
    }

    return response()->json(array_values($result));
}

public function grafikStuntingOlehTPK()
{
    $nikTPK = Auth::user()->NIK;

    $baduta = DB::table('baduta')
        ->select(DB::raw("'Baduta' as kategori"), 'stunting', DB::raw('COUNT(*) as total'))
        ->where('niktpk', $nikTPK)
        ->groupBy('stunting')
        ->get();

    $bumil = DB::table('bumil')
        ->select(DB::raw("'Bumil' as kategori"), 'stunting', DB::raw('COUNT(*) as total'))
        ->where('niktpk', $nikTPK)
        ->groupBy('stunting')
        ->get();

    return response()->json($baduta->merge($bumil));
}

public function grafikStuntingPerBulanOlehTPK()
{
    $niktpk = Auth::user()->NIK; // Sesuaikan jika kolomnya bukan 'NIK'

    $baduta = DB::table('baduta')
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as waktu, 'Baduta' as kategori, COUNT(*) as total")
        ->where('stunting', 'Ya')
        ->where('niktpk', $niktpk)
        ->groupBy('waktu')
        ->orderBy('waktu')
        ->get();

    $bumil = DB::table('bumil')
        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as waktu, 'Bumil' as kategori, COUNT(*) as total")
        ->where('stunting', 'Ya')
        ->where('niktpk', $niktpk)
        ->groupBy('waktu')
        ->orderBy('waktu')
        ->get();

    $data = $baduta->merge($bumil)->sortBy('waktu')->values();

    return response()->json($data);
}

public function angka()
    {
        // Ambil total semua penduduk
        $totalPenduduk = Penduduk::count();

        // Hitung total stunting dari Baduta dan Bumil
        $badutaStunting = Baduta::where('stunting', 'Ya')->count();
        $bumilStunting = Bumil::where('stunting', 'Beresiko')->count();
        $totalStunting = $badutaStunting + $bumilStunting;

        // Hitung jumlah terapi Pandu Genre yang berasal dari Baduta stunting
        $badutaStuntingNIKs = Baduta::where('stunting', 'Ya')->pluck('penduduk_nik')->toArray();

        $jumlahTertangani = PanduGenre::count();

        // Persentase perkembangan = yang ditangani / total baduta stunting
        $totalPerkembangan = $badutaStunting > 0
            ? round($jumlahTertangani)
            : 0;
        
        //persentase badutas stunting
        $total = DB::table('baduta')->count();
        $stunting = DB::table('baduta')->where('stunting', 'Ya')->count();

        $persentasebaduta = $total > 0 ? round($stunting ) : 0;
        
        //persentase bumils stunting
        $total = DB::table('bumil')->count();
        $stunting = DB::table('bumil')->where('stunting', 'Beresiko')->count();

        $persentasebumil = $total > 0 ? round($stunting ) : 0;

        $news = News::orderBy('created_at', 'desc')->get();

        return Inertia::render('Welcome', [
            'totalPerKategori' => $totalPenduduk,
            'totalPerkembangan' => $totalPerkembangan,
            'persentasebaduta' => $persentasebaduta,
            'persentasebumil' => $persentasebumil,
            'news' =>$news,
            // 'grafikStunting' => $grafikStunting,
        ]);
    }

    public function persentaseStuntingPerWilayah()
{
    $stunting = DB::table('baduta')
        ->join('penduduk', 'penduduk_nik', '=', 'penduduk.nik')
        ->where('baduta.stunting', 'Ya')
        ->select('penduduk.kecamatan', DB::raw('COUNT(*) as total_stunting'))
        ->groupBy('penduduk.kecamatan');

    $total = DB::table('baduta')
        ->join('penduduk', 'penduduk_nik', '=', 'penduduk.nik')
        ->select('penduduk.kecamatan', DB::raw('COUNT(*) as total_anak'))
        ->groupBy('penduduk.kecamatan');

    $data = DB::table(DB::raw("({$stunting->toSql()}) as s"))
        ->mergeBindings($stunting)
        ->joinSub($total, 't', 's.kecamatan', '=', 't.kecamatan')
        ->select('s.kecamatan', 's.total_stunting', 't.total_anak',
            DB::raw('ROUND((s.total_stunting / t.total_anak) * 100, 2) as persentase'))
        ->get();

    return response()->json($data);
}

}