<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\PanduGenre;
use App\Models\PanduGenreKunjungan;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PandugenreController extends Controller
{
    public function index()
    {
        $data = DB::table('pandu_genres')
            ->join('penduduk', 'pandu_genres.nik', '=', 'penduduk.nik')
            ->select(
                'pandu_genres.id',
                'penduduk.nik',
                'penduduk.nama',
                'penduduk.kecamatan',
                'penduduk.kelurahan',
            )
            ->orderBy('pandu_genres.created_at', 'desc')
            ->get();

        return Inertia::render('Pandugenre/Index', [
            'pandugenres' => $data
        ]);
    }

    public function create()
    {
        return Inertia::render('Pandugenre/Create');
        
    }

    public function checkBaduta($nik)
    {
        $penduduk = Penduduk::where('nik', $nik)->first();

        if (!$penduduk) {
            return response()->json([
                'exists' => false,
                'message' => 'NIK tidak ditemukan dalam data penduduk.'
            ], 404);
        }

        if ($penduduk->kategori !== 'BADUTA') {
            return response()->json([
                'exists' => false,
                'message' => 'Penduduk ditemukan, tetapi bukan kategori baduta.'
            ], 400);
        }

        $baduta = $penduduk->baduta;

        if (!$baduta) {
            return response()->json([
                'exists' => false,
                'message' => 'Data baduta tidak ditemukan untuk penduduk ini.'
            ], 404);
        }

        return response()->json([
            'exists' => true,
            'message' => 'Data ditemukan.',
            'baduta' => [
                'nik' => $penduduk->nik,
                'stunting' => (bool) $baduta->stunting,
            ]
        ]);
        
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|exists:penduduk,nik',
            'berat_badan' => 'required|numeric|min:0',
            // 'tinggi_badan' => 'nullable|numeric',
            'panjang_badan' => 'required|numeric|min:0',
            'lingkar_kepala' => 'required|numeric|min:0',
            'lingkar_lengan' => 'required|numeric|min:0',
        ]);

        PanduGenre::create([
            'nik' => $request->nik,
            'berat_badan' => $request->berat_badan,
            // 'tinggi_badan' => $request->tinggi_badan,
            'panjang_badan' => $request->panjang_badan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'lingkar_lengan' => $request->lingkar_lengan,
        ]);

        return redirect()->route('pandu-genre.index')->with('success', 'Data Pandu Genre berhasil ditambahkan.');
    }

    public function show($nik)
    {
        $pandugenre = PanduGenre::with(['penduduk', 'kunjungan'])->where('nik', $nik)->firstOrFail();
        $penduduk = $pandugenre->penduduk;

        $lahir_anak = Carbon::parse($penduduk->tanggal_lahir);
        $now = Carbon::now();
        $diff = $lahir_anak->diff($now);

        $tahun = $diff->y;
        $bulan = $diff->m;
        $hari = $diff->d;

        $usia_anak = '';
        if ($tahun > 0) $usia_anak .= "{$tahun} tahun ";
        if ($bulan > 0) $usia_anak .= "{$bulan} bulan ";
        if ($tahun === 0 && $bulan === 0) {
            $usia_anak .= "{$hari} hari";
        } elseif ($hari > 0) {
            $usia_anak .= "{$hari} hari";
        }

        return Inertia::render('Pandugenre/Show', [
            'pandugenre' => [
                'nama' => $penduduk->nama,
                'nik' => $penduduk->nik,
                'tempat_lahir' => $penduduk->tempat_lahir,
                'tanggal_lahir' => $penduduk->tanggal_lahir,
                'jenis_kelamin' => $penduduk->jenis_kelamin,
                'alamat' => $penduduk->alamat,
                'no_hp' => $penduduk->no_hp,
                'usia' => $usia_anak,
                'berat_badan' => $pandugenre->berat_badan,   
                // 'tinggi_badan' => $pandugenre->tinggi_badan,                                    
                'panjang_badan' => $pandugenre->panjang_badan,
                'lingkar_kepala' => $pandugenre->lingkar_kepala,
                'lingkar_lengan' => $pandugenre->lingkar_lengan,



                
                
                
            ],
            'kunjungan' => $pandugenre->kunjungan->map(function ($k) {
                return [
                    'id' => $k->id,
                    'tanggal_kunjungan' => $k->tanggal_kunjungan,
                    'berat_badan' => $k->berat_badan,
                    // 'tinggi_badan' => $k->tinggi_badan,
                    'panjang_badan' => $k->panjang_badan,       // Tambahan field
                    'lingkar_kepala' => $k->lingkar_kepala,     // Tambahan field
                    'lingkar_lengan' => $k->lingkar_lengan,     // Tambahan field
                ];
                
            }),
            
            
        ]);

    }

    public function destroy($nik)
    {
        DB::table('pandu_genres')->where('nik', $nik)->delete();

        return redirect()->route('pandugenre.index')->with('success', 'Data berhasil dihapus.');
    }

    public function createKunjungan($nik)
    {
        return Inertia::render('Pandugenre/KunjunganCreate', [
            'nik' => $nik,
        ]);
    }

    public function storeKunjungan(Request $request)
    {
        $request->validate([
            'nik' => 'required|exists:penduduk,nik',
            'tanggal_kunjungan' => 'required|date',
            'berat_badan' => 'required|numeric|min:0',

            'panjang_badan' => 'required|numeric|min:0',
            'lingkar_kepala' => 'required|numeric|min:0',
            'lingkar_lengan' => 'required|numeric|min:0',
            // hilangkan terapi_gizi, terapi_psikososial, kunjungan_rumah di sini
        ]);

        PanduGenreKunjungan::create($request->only([
            'nik',
            'tanggal_kunjungan',
            'berat_badan',

            'panjang_badan',
            'lingkar_kepala',
            'lingkar_lengan',
        ]));

        return redirect()->back()->with('success', 'Data kunjungan berhasil disimpan.');
    }

    public function showKunjungan($nik, $id)
    {
        $kunjungan = PanduGenreKunjungan::findOrFail($id);
        return Inertia::render('Pandugenre/KunjunganShow', [
            'kunjungan' => $kunjungan,
        ]);
    }
}
