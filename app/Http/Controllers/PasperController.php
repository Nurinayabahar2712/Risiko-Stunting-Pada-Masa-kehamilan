<?php

namespace App\Http\Controllers;

use App\Models\Pasper;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PasperController extends Controller
{
     public function index()
    {
        $user = auth()->user();
        $query = DB::table('pasca_persalinan')
            ->join('penduduk', 'pasca_persalinan.penduduk_nik', '=', 'penduduk.nik')
            ->select(
                'pasca_persalinan.id',
                'pasca_persalinan.tanggal_persalinan',
                'pasca_persalinan.niktpk',
                'penduduk.nik',
                'penduduk.nama',
                'penduduk.kecamatan',
                'penduduk.kelurahan',
                'pasca_persalinan.sumber_air_minum',
                'pasca_persalinan.fasilitas_BAB',
                'pasca_persalinan.menggunakan_alat_kontrasepsi',
                'pasca_persalinan.meerokok_terpapar',
                'pasca_persalinan.tempat_persalinan',
                'pasca_persalinan.penolong_persalinan',
                'pasca_persalinan.cara_persalinan',
                'pasca_persalinan.keadaan_bayi',
                'pasca_persalinan.komplikasi_nifas',
                'pasca_persalinan.meminum_table_tambah_darah'
            )
            ->orderBy('pasca_persalinan.created_at', 'desc');
            if (!$user->hasRole(['admin','superadmin'])) {
                $query->where('pasca_persalinan.niktpk', $user->NIK);
            }

            $pasca_persalinan = $query->get();
    
        return Inertia::render('Pasper/Index', [
            'paspers' => $pasca_persalinan,
        ]);
    }

    public function create(Request $request)
    {
        // Ambil semua penduduk untuk form input
        $penduduks = Penduduk::all();
        // ambil penduduk_nik dari URL jika ada
        $penduduk_nik = $request->penduduk_nik;

        return Inertia::render('Pasper/Create', compact('penduduks', 'penduduk_nik'));
    }

    public function store(Request $request)
    {
        // Valnikasi input
        $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'tanggal_persalinan' => 'required|date',
            'tempat_persalinan' => 'required|string',
            'penolong_persalinan' => 'required|string',
            'cara_persalinan' => 'required|string',
            'keadaan_bayi' => 'required|string',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'metode_kb' => 'nullable|string',
            'alasan_ber_kb' => 'nullable|string',
            'alasan_tidak_kb' => 'nullable|string',
            'meerokok_terpapar' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_table_tambah_darah' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'komplikasi_nifas' => 'nullable|string',
            'komplikasi_detail' => 'nullable|array',
            'komplikasi_detail.*' => 'string',
            'komplikasi_lainnya' => 'nullable|string',
        ]);

        // Ambil data penduduk berdasarkan penduduk_
        $penduduk = Penduduk::find($request->penduduk_nik);


            // Menyimpan data Pasper ke database
            Pasper::create([
                'penduduk_nik' => $request->penduduk_nik,
                'tanggal_persalinan' => $request->tanggal_persalinan,
                'tempat_persalinan' => $request->tempat_persalinan,
                'penolong_persalinan' => $request->penolong_persalinan,
                'cara_persalinan' => $request->cara_persalinan,
                'keadaan_bayi' => $request->keadaan_bayi,
                'menggunakan_alat_kontrasepsi' => $request->menggunakan_alat_kontrasepsi,
                'metode_kb' => $request->metode_kb,
                'alasan_ber_kb' => $request->alasan_ber_kb,
                'alasan_tidak_kb' => $request->alasan_tidak_kb,
                'meerokok_terpapar' => $request->meerokok_terpapar,
                'sumber_air_minum' => $request->sumber_air_minum,
                'fasilitas_BAB' => $request->fasilitas_BAB,
                'longitude' => $request->longitude,
                'latitude' => $request->latitude,
                'mendapatkan_tablet_tambah_darah' => $request->mendapatkan_tablet_tambah_darah,
                'meminum_table_tambah_darah' => $request->meminum_table_tambah_darah,
                'penyuluhan_KIE' => $request->penyuluhan_KIE,
                'fasilitas_layanan_rujukan' => $request->fasilitas_layanan_rujukan,
                'komplikasi_nifas' => $request->komplikasi_nifas,
                'komplikasi_detail' => json_encode($request->komplikasi_detail ?? []),
                'komplikasi_lainnya' => $request->komplikasi_lainnya,
                'niktpk' => auth()->user()->NIK,
            ]);


        // Redirect ke halaman Pasper
        return redirect()->route('penduduk.index')->with('success', 'Data Pasper berhasil disimpan');
    }

    public function show($nik)
    {
        $pasper = Pasper::with('penduduk')->where('penduduk_nik', $nik)->firstOrFail();
    
        $penduduk = $pasper->penduduk;
        $usia = Carbon::parse($penduduk->tanggal_lahir)->age;
    
        return Inertia::render('Pasper/Show', [
            'pasper' => [
                'nama' => $penduduk->nama,
                'nik' => $penduduk->nik,
                'tempat_lahir' => $penduduk->tempat_lahir,
                'tanggal_lahir' => $penduduk->tanggal_lahir,
                'jenis_kelamin' => $penduduk->jenis_kelamin,
                'alamat' => $penduduk->alamat,
                'no_hp' => $penduduk->no_hp,
                'usia' => $usia,

                'tanggal_persalinan' => $pasper->tanggal_persalinan,
                'tempat_persalinan' => $pasper->tempat_persalinan,
                'penolong_persalinan' => $pasper->penolong_persalinan,
                'cara_persalinan' => $pasper->cara_persalinan,
                'keadaan_bayi' => $pasper->keadaan_bayi,
                'menggunakan_alat_kontrasepsi' => $pasper->menggunakan_alat_kontrasepsi,
                'metode_kb' => $pasper->metode_kb,                       // Tambahan
                'alasan_ber_kb' => $pasper->alasan_ber_kb,               // Tambahan
                'alasan_tidak_kb' => $pasper->alasan_tidak_kb,           // Tambahan
                'meerokok_terpapar' => $pasper->meerokok_terpapar,
                'sumber_air_minum' => $pasper->sumber_air_minum,
                'fasilitas_BAB' => $pasper->fasilitas_BAB,
                'mendapatkan_tablet_tambah_darah' => $pasper->mendapatkan_tablet_tambah_darah,  // Tambahan
                'meminum_table_tambah_darah' => $pasper->meminum_table_tambah_darah,            // Tambahan
                'penyuluhan_KIE' => $pasper->penyuluhan_KIE,                                   // Tambahan
                'fasilitas_layanan_rujukan' => $pasper->fasilitas_layanan_rujukan, 
                'komplikasi_nifas' => $pasper->komplikasi_nifas,
                'komplikasi_detail' => $pasper->komplikasi_detail ? json_decode($pasper->komplikasi_detail, true) : [],
                'komplikasi_lainnya' => $pasper->komplikasi_lainnya,
            ],
        ]);
    }

    public function edit($nik)
    {
        $pasper = Pasper::where('penduduk_nik', $nik)->firstOrFail();
        $penduduk = Penduduk::where('nik', $nik)->firstOrFail();

        return Inertia::render('Pasper/Edit', [
            'pasper' => $pasper,
            'penduduk' => $penduduk,
        ]);
    }

    public function update(Request $request, $nik)
    {
        // Valnikasi input
        $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'tanggal_persalinan' => 'required|date',
            'tempat_persalinan' => 'required|string',
            'penolong_persalinan' => 'required|string',
            'cara_persalinan' => 'required|string',
            'keadaan_bayi' => 'required|string',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'metode_kb' => 'nullable|string',
            'alasan_ber_kb' => 'nullable|string',
            'alasan_tidak_kb' => 'nullable|string',
            'meerokok_terpapar' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_table_tambah_darah' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'komplikasi_detail' => 'nullable|array',
            'komplikasi_detail.*' => 'string',
            'komplikasi_lainnya' => 'nullable|string',
        ]);

        // Mencari data pasper berdasarkan nik
    $pasper = Pasper::where('penduduk_nik', $nik)->firstOrFail();

    $data = $request->all();

        if (isset($data['komplikasi_detail']) && is_array($data['komplikasi_detail'])) {
            $data['komplikasi_detail'] = json_encode($data['komplikasi_detail']);
        } else {
            $data['komplikasi_detail'] = json_encode([]);
        }
    // Melakukan pembaruan data
    $pasper->update(array_merge(
        $request->all(),
        ['niktpk' => auth()->user()->NIK] // Menambahkan NIK dari user yang sedang login
    ));

    // Mengembalikan response berhasil
    return redirect()->route('penduduk.index')->with('success', 'Data pasper berhasil diperbarui');
}

    public function destroy($nik)
    {
        $pasper = Pasper::where('penduduk_nik', $nik)->firstOrFail();
        $pasper->delete();

        return redirect()->route('pasper.index')->with('success', 'Data pasper berhasil dihapus.');
    }
}
