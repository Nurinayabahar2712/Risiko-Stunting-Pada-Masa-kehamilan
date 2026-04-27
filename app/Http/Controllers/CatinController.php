<?php

namespace App\Http\Controllers;

use App\Models\Catin;
use App\Models\Penduduk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class CatinController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Catin::with(['catin1', 'catin2'])->orderBy('created_at', 'desc');

        if (!$user->hasRole(['admin','superadmin'])) {
            $query->where('catin.niktpk', $user->NIK);
        }

        $catins = $query->get()->map(function ($catin) {
            $pria = null;
            $wanita = null;

            if ($catin->catin1 && $catin->catin1->jenis_kelamin === 'Laki-laki') {
                $pria = $catin->catin1;
            } elseif ($catin->catin1 && $catin->catin1->jenis_kelamin === 'Perempuan') {
                $wanita = $catin->catin1;
            }

            if ($catin->catin2 && $catin->catin2->jenis_kelamin === 'Laki-laki') {
                $pria = $catin->catin2;
            } elseif ($catin->catin2 && $catin->catin2->jenis_kelamin === 'Perempuan') {
                $wanita = $catin->catin2;
            }

            return [
                'id' => $catin->id,
                'nik_catin1' => $wanita?->nik ?? '-',
                'nama_catin1' => $wanita?->nama ?? '-',
                'nik_catin2' => $pria?->nik ?? '-',
                'nama_catin2' => $pria?->nama ?? '-',
                'tanggal_rencana_pernikahan' => $catin->tanggal_pernikahan,
                'tinggi_badan' => $catin->tinggi_badan,
                'berat_badan' => $catin->berat_badan,
                'indeks_massa_tubuh' => $catin->indeks_massa_tubuh,
                'pemeriksaan_hb' => $catin->pemeriksaan_hb,
                'kadar_hemoglobin' => $catin->kadar_hemoglobin,
                'LILA' => $catin->LILA,
                'catin_wanita_merokok_terpapar' => $catin->catin_wanita_merokok_terpapar,
                'catin_pria_merokok_terpapar' => $catin->catin_pria_merokok_terpapar,
                'sumber_air_minum' => $catin->sumber_air_minum,
                'fasilitas_BAB' => $catin->fasilitas_BAB,
                'mendapatkan_tablet_tambah_darah' => $catin->mendapatkan_tablet_tambah_darah,
                'meminum_tablet_tambah_darah' => $catin->meminum_tablet_tambah_darah,
                'suplemen_makanan' => $catin->suplemen_makanan,
                'penyuluhan_KIE' => $catin->penyuluhan_KIE,
                'fasilitas_layanan_rujukan' => $catin->fasilitas_layanan_rujukan,
                'fasilitas_bantuan_sosial' => $catin->fasilitas_bantuan_sosial,
                'niktpk' => $catin->niktpk,
            ];
        });

        return Inertia::render('Catin/Index', [
            'catins' => $catins,
        ]);
    }
    // Menampilkan form create catin
    public function create(Request $request)
    {
        $penduduks = Penduduk::all();

        $catin = null;
        if ($request->nik) {
            $catin = Catin::where('nik_catin1', $request->nik)
                          ->orWhere('nik_catin2', $request->nik)
                          ->first();
        }

        return Inertia::render('Catin/Create', [
            'penduduks' => $penduduks,
            'penduduk_nik' => $request->nik,
            'catin' => $catin,
        ]);
    }

    // Simpan data catin baru
    public function store(Request $request)
    {
        Log::info('Menyimpan data catin:', $request->all());

        $request->validate([
            'nik_catin1' => 'required|exists:penduduk,nik',
            'nik_catin2' => 'required|exists:penduduk,nik',

            // 'tanggal_kunjungan' => 'nullable|date',
            'tanggal_pernikahan' => 'required|date',
            'tanggal_pemeriksaan' => 'nullable|date',
            'tempat_pemeriksaan' => 'nullable|string|max:255',

            'tinggi_badan' => 'required|integer',
            'berat_badan' => 'required|integer',
            'indeks_massa_tubuh' => 'required|numeric',

            'pemeriksaan_hb' => 'nullable|in:Ya,Tidak',
            'kadar_hemoglobin' => 'required|integer',

            'LILA' => 'required|integer',

            'catin_wanita_merokok_terpapar' => 'nullable|string',
            'catin_pria_merokok_terpapar' => 'nullable|string',

            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_tablet_tambah_darah' => 'nullable|string',
            'suplemen_makanan' => 'nullable|string',

            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',

            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',

            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
        ]);

        // Cek apakah pasangan kedua sudah ada
        $pasangan_kedua = Penduduk::where('nik', $request->nik_catin2)->first();

        if (!$pasangan_kedua) {
            // Simpan pasangan baru
            $pasangan_kedua = Penduduk::create([
                'nik' => $request->nik_catin2,
                'nama' => $request->nama_catin2,
                'tanggal_lahir' => $request->tanggal_lahir_catin2,
                'jenis_kelamin' => $request->jenis_kelamin_catin2,
                'kecamatan' => $request->kecamatan_catin2,
                'kelurahan' => $request->kelurahan_catin2,
                'RT' => $request->RT_catin2,
                'RW' => $request->RW_catin2,
                'alamat' => $request->alamat_catin2,
                'agama' => $request->agama,
                'no_hp' => $request->no_hp_catin2,
                'niktpk' => auth()->user()->NIK,
            ]);
        }

        Catin::create([
            'nik_catin1' => $request->nik_catin1,
            'nik_catin2' => $request->nik_catin2,

            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'tanggal_pernikahan' => $request->tanggal_pernikahan,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'tempat_pemeriksaan' => $request->tempat_pemeriksaan,

            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'indeks_massa_tubuh' => $request->indeks_massa_tubuh,

            'pemeriksaan_hb' => $request->pemeriksaan_hb,
            'kadar_hemoglobin' => $request->kadar_hemoglobin,

            'LILA' => $request->LILA,

            'catin_wanita_merokok_terpapar' => $request->catin_wanita_merokok_terpapar,
            'catin_pria_merokok_terpapar' => $request->catin_pria_merokok_terpapar,

            'mendapatkan_tablet_tambah_darah' => $request->mendapatkan_tablet_tambah_darah,
            'meminum_tablet_tambah_darah' => $request->meminum_tablet_tambah_darah,
            'suplemen_makanan' => $request->suplemen_makanan,

            'sumber_air_minum' => $request->sumber_air_minum,
            'fasilitas_BAB' => $request->fasilitas_BAB,

            'longitude' => $request->longitude,
            'latitude' => $request->latitude,

            'penyuluhan_KIE' => $request->penyuluhan_KIE,
            'fasilitas_layanan_rujukan' => $request->fasilitas_layanan_rujukan,
            'fasilitas_bantuan_sosial' => $request->fasilitas_bantuan_sosial,

            'niktpk' => auth()->user()->NIK,
        ]);

        return redirect()->route('penduduk.index')->with('success', 'Data Catin berhasil disimpan');
    }

    // Simpan pasangan baru
    public function storePasanganBaru(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|unique:penduduk,nik',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'kelurahan' => 'required|string|max:255',
            'kecamatan' => 'required|in:Ujung,Bacukiki,Bacukiki Barat,Soreang',
            'RT' => 'required|string|max:3',
            'RW' => 'required|string|max:3',
            'alamat' => 'required|string',
            'agama' => 'required|string',
            'no_hp' => 'required|string|max:16',
        ]);

        $pasangan = Penduduk::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'RT' => $request->RT,
            'RW' => $request->RW,
            'alamat' => $request->alamat,
            'agama' => $request->agama,
            'no_hp' => $request->no_hp,
            'niktpk' => auth()->user()->NIK,
        ]);

        return Inertia::render('Catin/Create', [
            'successMessage' => 'Pasangan berhasil disimpan'
        ]);
    }

    // Detail catin
    public function show($nik)
    {
        $catin = Catin::with(['catin1', 'catin2'])
            ->where('nik_catin1', $nik)
            ->orWhere('nik_catin2', $nik)
            ->firstOrFail();

        $catin1 = $catin->catin1;
        $usia1 = Carbon::parse($catin1->tanggal_lahir)->age;

        $catin2 = $catin->catin2;
        $usia2 = Carbon::parse($catin2->tanggal_lahir)->age;

        return Inertia::render('Catin/Show', [
            'catin' => [
                'catin1' => [
                    'nama' => $catin1->nama,
                    'nik' => $catin1->nik,
                    'tempat_lahir' => $catin1->tempat_lahir,
                    'tanggal_lahir' => $catin1->tanggal_lahir,
                    'jenis_kelamin' => $catin1->jenis_kelamin,
                    'alamat' => $catin1->alamat,
                    'no_hp' => $catin1->no_hp,
                    'usia' => $usia1,
                ],
                'catin2' => [
                    'nama' => $catin2->nama,
                    'nik' => $catin2->nik,
                    'tempat_lahir' => $catin2->tempat_lahir,
                    'tanggal_lahir' => $catin2->tanggal_lahir,
                    'jenis_kelamin' => $catin2->jenis_kelamin,
                    'alamat' => $catin2->alamat,
                    'no_hp' => $catin2->no_hp,
                    'usia' => $usia2,
                ],

                'tanggal_kunjungan' => $catin->tanggal_kunjungan,
                'tanggal_pernikahan' => $catin->tanggal_pernikahan,
                'tanggal_pemeriksaan' => $catin->tanggal_pemeriksaan,
                'tempat_pemeriksaan' => $catin->tempat_pemeriksaan,
                'tinggi_badan' => $catin->tinggi_badan,
                'berat_badan' => $catin->berat_badan,
                'indeks_massa_tubuh' => $catin->indeks_massa_tubuh,
                'pemeriksaan_hb' => $catin->pemeriksaan_hb,
                'kadar_hemoglobin' => $catin->kadar_hemoglobin,
                'LILA' => $catin->LILA,
                'catin_wanita_merokok_terpapar' => $catin->catin_wanita_merokok_terpapar,
                'catin_pria_merokok_terpapar' => $catin->catin_pria_merokok_terpapar,
                'sumber_air_minum' => $catin->sumber_air_minum,
                'fasilitas_BAB' => $catin->fasilitas_BAB,
                'mendapatkan_tablet_tambah_darah' => $catin->mendapatkan_tablet_tambah_darah,
                'meminum_tablet_tambah_darah' => $catin->meminum_tablet_tambah_darah,
                'suplemen_makanan' => $catin->suplemen_makanan,
                'penyuluhan_KIE' => $catin->penyuluhan_KIE,
                'fasilitas_layanan_rujukan' => $catin->fasilitas_layanan_rujukan,
                'fasilitas_bantuan_sosial' => $catin->fasilitas_bantuan_sosial,
                'longitude' => $catin->longitude,
                'latitude' => $catin->latitude,
            ],
        ]);
    }

    // Form edit catin
    public function edit($nik)
    {
        $catin = Catin::where('nik_catin1', $nik)
            ->orWhere('nik_catin2', $nik)
            ->firstOrFail();

        return Inertia::render('Catin/Edit', [
            'catin' => [
                'nik_catin1' => $catin->nik_catin1,
                'nik_catin2' => $catin->nik_catin2,
                'tanggal_kunjungan' => $catin->tanggal_kunjungan,
                'tanggal_pernikahan' => $catin->tanggal_pernikahan,
                'tanggal_pemeriksaan' => $catin->tanggal_pemeriksaan,
                'tempat_pemeriksaan' => $catin->tempat_pemeriksaan,
                'latitude' => $catin->latitude,
                'longitude' => $catin->longitude,
                'tinggi_badan' => $catin->tinggi_badan,
                'berat_badan' => $catin->berat_badan,
                'indeks_massa_tubuh' => $catin->indeks_massa_tubuh,
                'pemeriksaan_hb' => $catin->pemeriksaan_hb,
                'kadar_hemoglobin' => $catin->kadar_hemoglobin,
                'LILA' => $catin->LILA,
                'catin_wanita_merokok_terpapar' => $catin->catin_wanita_merokok_terpapar,
                'catin_pria_merokok_terpapar' => $catin->catin_pria_merokok_terpapar,
                'sumber_air_minum' => $catin->sumber_air_minum,
                'fasilitas_BAB' => $catin->fasilitas_BAB,
                'mendapatkan_tablet_tambah_darah' => $catin->mendapatkan_tablet_tambah_darah,
                'meminum_tablet_tambah_darah' => $catin->meminum_tablet_tambah_darah,
                'suplemen_makanan' => $catin->suplemen_makanan,
                'penyuluhan_KIE' => $catin->penyuluhan_KIE,
                'fasilitas_layanan_rujukan' => $catin->fasilitas_layanan_rujukan,
                'fasilitas_bantuan_sosial' => $catin->fasilitas_bantuan_sosial,
            ],
        ]);
    }

    // Update data catin
    public function update(Request $request, $nik)
    {
        $catin = Catin::where('nik_catin1', $nik)
            ->firstOrFail();

        $validated = $request->validate([
            'nik_catin1' => 'required|string',
            'nik_catin2' => 'required|string',

            'tanggal_kunjungan' => 'nullable|date',
            'tanggal_pernikahan' => 'required|date',
            'tanggal_pemeriksaan' => 'nullable|date',
            'tempat_pemeriksaan' => 'nullable|string|max:255',

            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'indeks_massa_tubuh' => 'required|numeric',

            'pemeriksaan_hb' => 'nullable|in:Ya,Tidak',
            'kadar_hemoglobin' => 'nullable|numeric',

            'LILA' => 'required|numeric',

            'catin_wanita_merokok_terpapar' => 'nullable|string',
            'catin_pria_merokok_terpapar' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',

            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',

            'mendapatkan_tablet_tambah_darah' => 'nullable|string',
            'meminum_tablet_tambah_darah' => 'nullable|string',
            'suplemen_makanan' => 'nullable|string',

            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_layanan_rujukan' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
        ]);

        $catin->update($validated);

        return redirect()->route('penduduk.index')->with('success', 'Data Catin berhasil diperbarui.');
    }

    // Hapus data catin beserta pasangan
    public function destroy($nik)
    {
        $catin = Catin::where('nik_catin1', $nik)
                      ->orWhere('nik_catin2', $nik)
                      ->first();

        if (!$catin) {
            return redirect()->route('catin.index')->with('error', 'Data catin tidak ditemukan.');
        }

        $nik_catin1 = $catin->nik_catin1;
        $nik_catin2 = $catin->nik_catin2;

        $catin->delete();

        // Hapus pasangan penduduk
        Penduduk::whereIn('nik', [$nik_catin1, $nik_catin2])->delete();

        return redirect()->route('catin.index')->with('success', 'Data catin dan pasangan berhasil dihapus.');
    }
}
