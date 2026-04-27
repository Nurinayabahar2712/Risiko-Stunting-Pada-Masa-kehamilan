<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Penduduk, Baduta, Bumil, Catin, Pasper, News, PanduGenre, User};
use Illuminate\Support\Facades\DB;

class DppkbApiController extends ApiController
{
    public function pendudukIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(Penduduk::all());
    }

    public function pandugenreIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(PanduGenre::all());
    }

    public function pendudukShow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(Penduduk::where('nik', $nik)->first());
    }

    public function badutaIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(Baduta::all());
    }

    public function badutahow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(Baduta::where('penduduk_nik', $nik)->first());
    }

    public function bumilIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(Bumil::all());
    }

    public function bumilShow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(Bumil::where('nik', $nik)->first());
    }

    public function catinIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(Catin::all());
    }

    public function catinShow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(Catin::where('nik', $nik)->first());
    }

    public function pasperIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(Pasper::all());
    }

    public function pasperShow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(Pasper::where('nik', $nik)->first());
    }

    public function newsIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(News::latest()->get());
    }

    public function newsShow(Request $request, $id) {
        $this->validateAppKey($request);
        return response()->json(News::find($id));
    }

    public function userTPKIndex(Request $request) {
        $this->validateAppKey($request);
        return response()->json(User::whereHas('roles', fn($q) => $q->where('name', 'TPK'))->get());
    }

    public function userTPKShow(Request $request, $nik) {
        $this->validateAppKey($request);
        return response()->json(User::where('nik', $nik)->first());
    }

    // ================= GRAFIK =================

    public function grafikStunting(Request $request) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->select(DB::raw('MONTH(created_at) as bulan, COUNT(*) as jumlah'))
            ->where('stunting', 'Ya')
            ->groupBy('bulan')
            ->get());
    }

    public function grafikStuntingPerBulan(Request $request) {
        $this->validateAppKey($request);
        $data = DB::table('baduta')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d %H') as waktu, COUNT(*) as total")
            ->where('stunting', 'Ya')
            ->groupBy('waktu')
            ->orderBy('waktu')
            ->get();
        return response()->json($data);
    }

    public function kategoriOlehTPK(Request $request) {
        $this->validateAppKey($request);
        return response()->json(DB::table('users')
            ->join('baduta', 'users.nik', '=', 'baduta.niktpk')
            ->select('users.name', DB::raw('COUNT(baduta.id) as total'))
            ->groupBy('users.name')
            ->get());
    }

    public function grafikStuntingOlehTPK(Request $request) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->select('niktpk', DB::raw('COUNT(*) as jumlah'))
            ->where('stunting', 'Ya')
            ->groupBy('niktpk')
            ->get());
    }

    public function persentaseStuntingPerWilayah(Request $request) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->select(
                'penduduk.kecamatan',
                DB::raw("COUNT(*) as total"),
                DB::raw("SUM(CASE WHEN baduta.stunting = 'Ya' THEN 1 ELSE 0 END) as stunting")
            )
            ->groupBy('penduduk.kecamatan')
            ->get());
    }

    public function grafikStuntingPerBulanOlehTPK(Request $request) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as bulan, niktpk, COUNT(*) as jumlah'))
            ->where('stunting', 'Ya')
            ->groupBy('bulan', 'niktpk')
            ->get());
    }

    // ================= PETA =================

    public function getSebaran(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->select('nama', 'lat', 'lng')
            ->where('kecamatan', $kecamatan)
            ->get());
    }

    public function getUmurStatistik(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        try {
            $data = DB::table('baduta')
                ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
                ->where('penduduk.kecamatan', $kecamatan)
                ->select('baduta.tanggal_lahir_anak_terakhir')
                ->get();

            $hasil = [];
            foreach ($data as $row) {
                $umurBulan = \Carbon\Carbon::parse($row->tanggal_lahir_anak_terakhir)->diffInMonths(now());
                $hasil[$umurBulan] = ($hasil[$umurBulan] ?? 0) + 1;
            }

            $respon = [];
            foreach ($hasil as $umur => $jumlah) {
                $respon[] = ['umur_bulan' => $umur, 'jumlah' => $jumlah];
            }

            return response()->json($respon);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getStuntingPerKelurahan(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->select('kelurahan', DB::raw('COUNT(*) as jumlah'))
            ->where('kecamatan', $kecamatan)
            ->where('status_gizi', 'Stunting')
            ->groupBy('kelurahan')
            ->get());
    }

    public function getTTDStatistik(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        try {
            return response()->json(DB::table('bumil')
                ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
                ->select(DB::raw('bumil.mendapatkan_tablet_tambah_darah, COUNT(*) as jumlah'))
                ->where('penduduk.kecamatan', $kecamatan)
                ->groupBy('bumil.mendapatkan_tablet_tambah_darah')
                ->get());
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getIbuAnakLebihDari2(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        $bumilData = DB::table('bumil')
            ->join('penduduk', 'bumil.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kecamatan', $kecamatan)
            ->select('bumil.jumlah_anak_kandung')
            ->get();

        $badutaData = DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kecamatan', $kecamatan)
            ->select('baduta.jumlah_anak_kandung')
            ->get();

        $allData = $bumilData->merge($badutaData);
        $totalIbu = $allData->count();
        $lebihDari2 = $allData->filter(fn($item) => (int)$item->jumlah_anak_kandung > 2)->count();

        return response()->json([
            'total' => $totalIbu,
            'lebih_dari_2' => $lebihDari2,
        ]);
    }

    public function getAksesAirMinumLayak(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        $layak = [
            "Air kemasan", 'Isi ulang', "Ledeng/PAM", "Sumur bor/Pompa", "Sumur terlindungi"
        ];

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

        $badutaData = DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->where('penduduk.kecamatan', $kecamatan)
            ->select('baduta.sumber_air_minum')
            ->get();

        $all = $catinData->merge($bumilData)->merge($badutaData);
        $total = $all->count();
        $layakCount = $all->filter(fn($d) => in_array($d->sumber_air_minum, $layak))->count();

        return response()->json([
            'total' => $total,
            'layak' => $layakCount,
            'tidak_layak' => $total - $layakCount
        ]);
    }

    public function getPrematur(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        return response()->json(DB::table('baduta')
            ->join('penduduk', 'baduta.penduduk_nik', '=', 'penduduk.nik')
            ->select(
                DB::raw("CASE WHEN umur_kehamilan_saat_lahir < 37 THEN 'Prematur' ELSE 'Normal' END as status"),
                DB::raw('COUNT(*) as jumlah')
            )
            ->where('penduduk.kecamatan', $kecamatan)
            ->groupBy('status')
            ->get());
    }

    public function getPenggunaanKontrasepsi(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        return response()->json(DB::table('catin')
            ->join('penduduk', 'catin.nik_catin1', '=', 'penduduk.nik')
            ->select(DB::raw('catin.menggunakan_alat_kontrasepsi, COUNT(*) as jumlah'))
            ->where('penduduk.kecamatan', $kecamatan)
            ->groupBy('catin.menggunakan_alat_kontrasepsi')
            ->get());
    }

    public function getPerokokTerpapar(Request $request, $kecamatan) {
        $this->validateAppKey($request);
        return response()->json(DB::table('rumah_tanggals')
            ->select(DB::raw('perokok_terpapar, COUNT(*) as jumlah'))
            ->where('kecamatan', $kecamatan)
            ->groupBy('perokok_terpapar')
            ->get());
    }

    // public function getTabletTambahDarah(Request $request, $kecamatan) {
    //     $this->validateAppKey($request);
    //     return response()->json(DB::table('bumils')
    //         ->select(DB::raw('jumlah_ttd, COUNT(*) as jumlah'))
    //         ->where('kecamatan', $kecamatan)
    //         ->groupBy('jumlah_ttd')
    //         ->get());
    // }
}
