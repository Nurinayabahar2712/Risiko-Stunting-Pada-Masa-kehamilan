<?php

namespace App\Http\Controllers;

use App\Models\Baduta;
use App\Models\Bumil;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Helpers\WHOStandar;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class BadutaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = DB::table('baduta')
            ->join('penduduk as anak', 'baduta.penduduk_nik', '=', 'anak.nik')
            ->join('penduduk as ibu', 'baduta.penduduk_ibu_nik', '=', 'ibu.nik')
            ->select(
                'baduta.id',
                'baduta.jumlah_anak_kandung',
                'baduta.stunting',
                'baduta.urutan_anak',
                'baduta.asi_eksklusif',
                'baduta.sumber_air_minum',
                'baduta.fasilitas_BAB',
                'baduta.menggunakan_alat_kontrasepsi',
                'baduta.meerokok_terpapar',
                'baduta.kehadiran_posyandu',
                'baduta.mengisi_KKA_status',
                'anak.nik',
                'anak.nama',
                'anak.kecamatan',
                'anak.kelurahan',
                'ibu.nama as nama_ibu',
                'baduta.niktpk'
            )
            ->orderBy('baduta.created_at', 'desc');

if (!$user->hasRole(['admin', 'superadmin'])) {
    $query->where('baduta.niktpk', $user->NIK);
}
        $badutas = $query->get();

        return inertia('Baduta/Index', [
            'badutas' => $badutas,
        ]);
    }

    public function create(Request $request)
    {
        $penduduks = Penduduk::all();
        return inertia('Baduta/Create', [
            'penduduks' => $penduduks,
            'penduduk_nik' => $request->nik,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'penduduk_ibu_nik' => 'required|exists:penduduk,nik',
            'jumlah_anak_kandung' => 'required|integer',
            'tanggal_lahir_anak_terakhir' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'urutan_anak' => 'required|integer',
            'umur_kehamilan_saat_lahir' => 'required|integer',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'asi_eksklusif' => 'nullable|string',
            'imunisasi_hepatitis_B' => 'nullable|string',

            'imunisasi_bcg' => 'nullable|string',
            'imunisasi_polio_tetes_1' => 'nullable|string',
            'imunisasi_dpt_hb_hib_1' => 'nullable|string',
            'imunisasi_polio_tetes_2' => 'nullable|string',
            'imunisasi_rota_virus_1' => 'nullable|string',
            'imunisasi_pcv_1' => 'nullable|string',
            'imunisasi_dpt_hb_hib_2' => 'nullable|string',
            'imunisasi_polio_tetes_3' => 'nullable|string',
            'imunisasi_rota_virus_2' => 'nullable|string',
            'imunisasi_pcv_2' => 'nullable|string',
            'imunisasi_dpt_hb_hib_3' => 'nullable|string',
            'imunisasi_polio_tetes_4' => 'nullable|string',
            'imunisasi_rota_virus_3' => 'nullable|string',
            'imunisasi_polio_suntik_ipv_1' => 'nullable|string',
            'imunisasi_campak_rubella_mr' => 'nullable|string',
            'imunisasi_polio_suntik_ipv_2' => 'nullable|string',
            'imunisasi_pcv_3' => 'nullable|string',

            'metode_kb' => 'nullable|string',

            'meerokok_terpapar' => 'nullable|string',

            'mengisi_KKA_status' => 'nullable|string',
            'mengisi_KKA_detail' => 'nullable|string',

            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'kehadiran_posyandu' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
            'stunting' => 'nullable|string',
            'noasuh' => 'nullable|string',
        ]);

        $penduduk = Penduduk::where('nik', $request->penduduk_nik)->firstOrFail();

        $tanggal_lahir = new Carbon($penduduk->tanggal_lahir);
        $umur_bulan = $tanggal_lahir->diffInMonths(now());

        $jenis_kelamin = $penduduk->jenis_kelamin;
        $stuntingStatus = WHOStandar::klasifikasiStunting($jenis_kelamin, $umur_bulan, $request->tinggi_badan);

        Baduta::create([
            'penduduk_nik' => $request->penduduk_nik,
            'penduduk_ibu_nik' => $request->penduduk_ibu_nik,
            'jumlah_anak_kandung' => $request->jumlah_anak_kandung,
            'tanggal_lahir_anak_terakhir' => $request->tanggal_lahir_anak_terakhir,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'urutan_anak' => $request->urutan_anak,
            'umur_kehamilan_saat_lahir' => $request->umur_kehamilan_saat_lahir,
            'menggunakan_alat_kontrasepsi' => $request->menggunakan_alat_kontrasepsi,
            'sumber_air_minum' => $request->sumber_air_minum,
            'fasilitas_BAB' => $request->fasilitas_BAB,
            'asi_eksklusif' => $request->asi_eksklusif,
            'imunisasi_hepatitis_B' => $request->imunisasi_hepatitis_B,
            'imunisasi_bcg' => $request->imunisasi_bcg,
            'imunisasi_polio_tetes_1' => $request->imunisasi_polio_tetes_1,
            'imunisasi_dpt_hb_hib_1' => $request->imunisasi_dpt_hb_hib_1,
            'imunisasi_polio_tetes_2' => $request->imunisasi_polio_tetes_2,
            'imunisasi_rota_virus_1' => $request->imunisasi_rota_virus_1,
            'imunisasi_pcv_1' => $request->imunisasi_pcv_1,
            'imunisasi_dpt_hb_hib_2' => $request->imunisasi_dpt_hb_hib_2,
            'imunisasi_polio_tetes_3' => $request->imunisasi_polio_tetes_3,
            'imunisasi_rota_virus_2' => $request->imunisasi_rota_virus_2,
            'imunisasi_pcv_2' => $request->imunisasi_pcv_2,
            'imunisasi_dpt_hb_hib_3' => $request->imunisasi_dpt_hb_hib_3,
            'imunisasi_polio_tetes_4' => $request->imunisasi_polio_tetes_4,
            'imunisasi_rota_virus_3' => $request->imunisasi_rota_virus_3,
            'imunisasi_polio_suntik_ipv_1' => $request->imunisasi_polio_suntik_ipv_1,
            'imunisasi_campak_rubella_mr' => $request->imunisasi_campak_rubella_mr,
            'imunisasi_polio_suntik_ipv_2' => $request->imunisasi_polio_suntik_ipv_2,
            'imunisasi_pcv_3' => $request->imunisasi_pcv_3,
            'metode_kb' => $request->metode_kb,
            'meerokok_terpapar' => $request->meerokok_terpapar,
            'mengisi_KKA_status' => $request->mengisi_KKA_status,
            'mengisi_KKA_detail' => $request->mengisi_KKA_status === 'Ya' ? $request->mengisi_KKA_detail : null,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
            'kehadiran_posyandu' => $request->kehadiran_posyandu,
            'penyuluhan_KIE' => $request->penyuluhan_KIE,
            'fasilitas_bantuan_sosial' => $request->fasilitas_bantuan_sosial,
            'stunting' => $stuntingStatus,
            'niktpk' => auth()->user()->NIK,
            'noasuh' => $request->noasuh,
        ]);

        return redirect()->route('penduduk.index')->with('success', 'Data Baduta berhasil disimpan');
    }

    public function show($nik)
    {
        $baduta = Baduta::with(['anak', 'ibu', 'kunjungan'])->where('penduduk_nik', $nik)->firstOrFail();
        Log::info('mengisi_KKA di show:', [$baduta->mengisi_KKA]);


        $lahir_anak = Carbon::parse($baduta->anak->tanggal_lahir);
        $now = Carbon::now();
        $diff = $lahir_anak->diff($now);

        $tahun = $diff->y;
        $bulan = $diff->m;
        $hari = $diff->d;

        $usia_anak = '';
        if ($tahun > 0) {
            $usia_anak .= "{$tahun} tahun ";
        }
        if ($bulan > 0) {
            $usia_anak .= "{$bulan} bulan ";
        }
        if ($tahun === 0 && $bulan === 0) {
            $usia_anak .= "{$hari} hari";
        } elseif ($hari > 0) {
            $usia_anak .= "{$hari} hari";
        }
        $usia_ibu = Carbon::parse($baduta->ibu->tanggal_lahir)->age;

        return inertia('Baduta/Show', [
            'baduta' => [
                'nama' => $baduta->anak->nama,
                'nik' => $baduta->anak->nik,
                'tanggal_lahir' => $baduta->anak->tanggal_lahir,
                'usia' => $usia_anak,
                'jenis_kelamin' => $baduta->anak->jenis_kelamin,
                'alamat' => $baduta->anak->alamat,
                'no_hp' => $baduta->anak->no_hp,

                'berat_badan' => $baduta->berat_badan,
                'tinggi_badan' => $baduta->tinggi_badan,
                'asi_eksklusif' => $baduta->asi_eksklusif,
                'imunisasi_hepatitis_B' => $baduta->imunisasi_hepatitis_B,

                'imunisasi_bcg' => $baduta->imunisasi_bcg,
                'imunisasi_polio_tetes_1' => $baduta->imunisasi_polio_tetes_1,
                'imunisasi_dpt_hb_hib_1' => $baduta->imunisasi_dpt_hb_hib_1,
                'imunisasi_polio_tetes_2' => $baduta->imunisasi_polio_tetes_2,
                'imunisasi_rota_virus_1' => $baduta->imunisasi_rota_virus_1,
                'imunisasi_pcv_1' => $baduta->imunisasi_pcv_1,
                'imunisasi_dpt_hb_hib_2' => $baduta->imunisasi_dpt_hb_hib_2,
                'imunisasi_polio_tetes_3' => $baduta->imunisasi_polio_tetes_3,
                'imunisasi_rota_virus_2' => $baduta->imunisasi_rota_virus_2,
                'imunisasi_pcv_2' => $baduta->imunisasi_pcv_2,
                'imunisasi_dpt_hb_hib_3' => $baduta->imunisasi_dpt_hb_hib_3,
                'imunisasi_polio_tetes_4' => $baduta->imunisasi_polio_tetes_4,
                'imunisasi_rota_virus_3' => $baduta->imunisasi_rota_virus_3,
                'imunisasi_polio_suntik_ipv_1' => $baduta->imunisasi_polio_suntik_ipv_1,
                'imunisasi_campak_rubella_mr' => $baduta->imunisasi_campak_rubella_mr,
                'imunisasi_polio_suntik_ipv_2' => $baduta->imunisasi_polio_suntik_ipv_2,
                'imunisasi_pcv_3' => $baduta->imunisasi_pcv_3,

                'metode_kb' => $baduta->metode_kb ?? null,

                'mengisi_KKA_status' => $baduta->mengisi_KKA_status,
                'mengisi_KKA_detail' => $baduta->mengisi_KKA_detail,

                'meerokok_terpapar' => $baduta->meerokok_terpapar,

                'nama_ibu' => $baduta->ibu->nama,
                'nik_ibu' => $baduta->ibu->nik,
                'tanggal_lahir_ibu' => $baduta->ibu->tanggal_lahir,
                'usia_ibu' => $usia_ibu,
                'no_hp_ibu' => $baduta->ibu->no_hp,
                'alamat_ibu' => $baduta->ibu->alamat,

                'jumlah_anak_kandung' => $baduta->jumlah_anak_kandung,
                'tanggal_lahir_anak_terakhir' => $baduta->tanggal_lahir_anak_terakhir,
                'menggunakan_alat_kontrasepsi' => $baduta->menggunakan_alat_kontrasepsi,
                'sumber_air_minum' => $baduta->sumber_air_minum,
                'fasilitas_BAB' => $baduta->fasilitas_BAB,
                'kehadiran_posyandu' => $baduta->kehadiran_posyandu,
                'penyuluhan_KIE' => $baduta->penyuluhan_KIE,
                'fasilitas_bantuan_sosial' => $baduta->fasilitas_bantuan_sosial,
                'stunting' => $baduta->stunting,
                'longitude' => $baduta->longitude,
                'latitude' => $baduta->latitude,
                'noasuh' => $baduta->noasuh,

                'kunjungan' => $baduta->kunjungan ?? [],
            ],
            'kunjungan' => $baduta->kunjungan->map(function ($kunjungan) {
                return [
                    'id' => $kunjungan->id,
                    'tanggal_kunjungan' => $kunjungan->tanggal_kunjungan,
                    'berat_badan' => $kunjungan->berat_badan,
                    'tinggi_badan' => $kunjungan->tinggi_badan,
                    'menggunakan_alat_kontrasepsi' => $kunjungan->menggunakan_alat_kontrasepsi,
                    'sumber_air_minum' => $kunjungan->sumber_air_minum,
                    'fasilitas_BAB' => $kunjungan->fasilitas_BAB,
                    'asi_eksklusif' => $kunjungan->asi_eksklusif,
                    'imunisasi_hepatitis_B' => $kunjungan->imunisasi_hepatitis_B,
                    'meerokok_terpapar' => $kunjungan->meerokok_terpapar,
                    'mengisi_KKA' => $kunjungan->mengisi_KKA,
                    'longitude' => $kunjungan->longitude,
                    'latitude' => $kunjungan->latitude,
                    'kehadiran_posyandu' => $kunjungan->kehadiran_posyandu,
                    'penyuluhan_KIE' => $kunjungan->penyuluhan_KIE,
                    'fasilitas_bantuan_sosial' => $kunjungan->fasilitas_bantuan_sosial,
                    
                ];
            }),
             'user' => Auth::user(),
        ]);
    }

    public function edit($nik)
    {
        $baduta = Baduta::where('penduduk_nik', $nik)->firstOrFail();
        $penduduk = Penduduk::where('nik', $nik)->firstOrFail();

        return inertia('Baduta/Edit', [
            'baduta' => $baduta,
            'penduduk' => $penduduk,
            'ibu' => Penduduk::where('nik', $baduta->penduduk_ibu_nik)->first(),
        ]);
    }

    public function update(Request $request, $nik)
    {
        $request->validate([
            'penduduk_nik' => 'required|exists:penduduk,nik',
            'penduduk_ibu_nik' => 'required|exists:penduduk,nik',
            'jumlah_anak_kandung' => 'required|integer',
            'tanggal_lahir_anak_terakhir' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'urutan_anak' => 'required|integer',
            'umur_kehamilan_saat_lahir' => 'required|integer',
            'menggunakan_alat_kontrasepsi' => 'nullable|string',
            'sumber_air_minum' => 'nullable|string',
            'fasilitas_BAB' => 'nullable|string',
            'asi_eksklusif' => 'nullable|string',
            'imunisasi_hepatitis_B' => 'nullable|string',

            'imunisasi_bcg' => 'nullable|string',
            'imunisasi_polio_tetes_1' => 'nullable|string',
            'imunisasi_dpt_hb_hib_1' => 'nullable|string',
            'imunisasi_polio_tetes_2' => 'nullable|string',
            'imunisasi_rota_virus_1' => 'nullable|string',
            'imunisasi_pcv_1' => 'nullable|string',
            'imunisasi_dpt_hb_hib_2' => 'nullable|string',
            'imunisasi_polio_tetes_3' => 'nullable|string',
            'imunisasi_rota_virus_2' => 'nullable|string',
            'imunisasi_pcv_2' => 'nullable|string',
            'imunisasi_dpt_hb_hib_3' => 'nullable|string',
            'imunisasi_polio_tetes_4' => 'nullable|string',
            'imunisasi_rota_virus_3' => 'nullable|string',
            'imunisasi_polio_suntik_ipv_1' => 'nullable|string',
            'imunisasi_campak_rubella_mr' => 'nullable|string',
            'imunisasi_polio_suntik_ipv_2' => 'nullable|string',
            'imunisasi_pcv_3' => 'nullable|string',

            'metode_kb' => 'nullable|string',

            'meerokok_terpapar' => 'nullable|string',

            'mengisi_KKA_status' => 'nullable|string',
            'mengisi_KKA_detail' => 'nullable|string',

            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
            'kehadiran_posyandu' => 'nullable|string',
            'penyuluhan_KIE' => 'nullable|string',
            'fasilitas_bantuan_sosial' => 'nullable|string',
            'stunting' => 'required|string',
            'noasuh' => 'nullable|string',        ]);

        $baduta = Baduta::where('penduduk_nik', $nik)->firstOrFail();

        $baduta->update(array_merge(
            $request->all(),
            [
                'niktpk' => auth()->user()->NIK,
                'mengisi_KKA_status' => $request->mengisi_KKA_status,
                'mengisi_KKA_detail' => $request->mengisi_KKA_status === 'Ya' ? $request->mengisi_KKA_detail : null,
            ]
        ));

        return redirect()->route('penduduk.index')->with('success', 'Data baduta berhasil diperbarui');
    }

    public function destroy($nik)
    {
        $baduta = Baduta::where('penduduk_nik', $nik)->firstOrFail();
        $baduta->delete();

        return redirect()->route('baduta.index')->with('success', 'Data Baduta berhasil dihapus.');
    }

    public function locations()
{
    try {
        $user = auth()->user();
        $userNIK = strtolower(trim($user->NIK));

        // === Data BADUTA ===
        $badutaQuery = Baduta::with(['anak' => function ($query) {
                $query->select('nik', 'nama');
            }])
            ->where('stunting', 'Ya')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if (!$user->hasRole(['admin','superadmin'])) {
            $badutaQuery->whereRaw('LOWER(TRIM(niktpk)) = ?', [$userNIK]);
        }

        $badutas = $badutaQuery->get()->map(function ($item) {
            return [
                'nama' => $item->anak->nama ?? 'Tidak diketahui',
                'latitude' => $item->latitude,
                'longitude' => $item->longitude,
                'penduduk_nik' => $item->penduduk_nik,
                'kategori' => 'BADUTA',
            ];
        });

        $bumilQuery = Bumil::with(['penduduk' => function ($query) {
                $query->select('nik', 'nama');
            }])
            ->where('stunting', 'Beresiko')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if (!$user->hasRole('admin')) {
            $bumilQuery->whereRaw('LOWER(TRIM(niktpk)) = ?', [$userNIK]);
        }

        $bumils = $bumilQuery->get()->map(function ($item) {
            return [
                'nama' => $item->penduduk->nama ?? 'Tidak diketahui',
                'latitude' => $item->latitude,
                'longitude' => $item->longitude,
                'penduduk_nik' => $item->penduduk_nik,
                'kategori' => 'BUMIL',
            ];
        });

        $locations = $badutas->merge($bumils);

        return response()->json($locations);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    public function grafikStuntingPerBulan()
    {
        $data = DB::table('baduta')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H') as waktu, COUNT(*) as total")
            ->where('stunting', 'Ya')
            ->groupBy('waktu')
            ->orderBy('waktu')
            ->get();

        return response()->json($data);
    }

    public function grafikStunting()
    {
        $data = DB::table('baduta')
            ->select('stunting', DB::raw('COUNT(*) as total'))
            ->groupBy('stunting')
            ->get();

        return response()->json($data);
    }
}
