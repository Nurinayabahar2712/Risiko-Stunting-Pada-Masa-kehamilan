<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use App\Models\Bumil;
use App\Models\Baduta;
use App\Models\Catin;
use App\Models\Pasper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class PendudukController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $penduduks = $user->hasRole('admin') || $user->hasRole('superadmin')
            ? Penduduk::orderBy('created_at', 'desc')->get()
            : Penduduk::where('niktpk', $user->NIK)
                ->orderBy('created_at', 'desc')
                ->get();

        return Inertia::render('Penduduk/Index', [
            'penduduks' => $penduduks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Penduduk/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|unique:penduduk,nik',
            'nama' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu,Kepercayaan Lainnya',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kecamatan' => 'required|in:Ujung,Bacukiki,Bacukiki Barat,Soreang',
            'kelurahan' => 'required',
            'RT' => 'required',
            'RW' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'kategori' => 'required|in:CATIN,BUMIL,BADUTA,Pasca Persalinan,Penduduk,penduduk, catin',
        ]);

        $penduduk = Penduduk::create([
            'nik' => $request->nik,
            'nik_encrypted' => Crypt::encryptString($request->nik),
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'RT' => $request->RT,
            'RW' => $request->RW,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'kategori' => $request->kategori,
            'niktpk' => auth()->user()->NIK,
        ]);

        // Redirect berdasarkan kategori
        return match ($penduduk->kategori) {
            'BADUTA' => Inertia::location(route('baduta.create', ['nik' => $penduduk->nik])),
            'CATIN' => Inertia::location(route('catin.create', ['nik' => $penduduk->nik])),
            'BUMIL' => Inertia::location(route('bumil.create', ['nik' => $penduduk->nik])),
            'Pasca Persalinan' => Inertia::location(route('pasper.create', ['nik' => $penduduk->nik])),
            'penduduk' => redirect()->route('baduta.create', ['penduduk_nik' => $penduduk->nik]),
            'catin' => redirect()->route('catin.create', ['penduduk_nik' => $penduduk->nik]),
            'Penduduk' => Inertia::location(route('penduduk.index')),
            default => redirect()->route('penduduk.index')->with('success', 'Data Penduduk berhasil disimpan'),
        };
    }

    public function edit($nik)
    {
        $penduduk = Penduduk::where('nik', $nik)->firstOrFail();
        return Inertia::render('Penduduk/Edit', [
            'penduduk' => $penduduk,
        ]);
    }   

    public function update(Request $request, $nik)
{
    $request->validate([
        'nik' => 'required|digits:16|unique:penduduk,nik,' . $nik . ',nik',
        'nama' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu,Kepercayaan Lainnya',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'kecamatan' => 'required|in:Ujung,Bacukiki,Bacukiki Barat,Soreang',
        'kelurahan' => 'required',
        'RT' => 'required',
        'RW' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required',
        'kategori' => 'required|in:CATIN,BUMIL,BADUTA,Pasca Persalinan,Penduduk,penduduk, catin',
    ]);

    $penduduk = Penduduk::where('nik', $nik)->firstOrFail();
    $kategoriLama = $penduduk->kategori;
    $kategoriBaru = $request->kategori;

    // Jika kategori berubah, hapus data lama dari kategori sebelumnya
    if ($kategoriLama !== $kategoriBaru) {
        match ($kategoriLama) {
            'BUMIL' => \App\Models\Bumil::where('penduduk_nik', $nik)->delete(),
            'BADUTA' => \App\Models\Baduta::where('penduduk_nik', $nik)->delete(),
            'CATIN' => \App\Models\Catin::where('nik_catin1', $nik)->delete(),
            'Pasca Persalinan' => \App\Models\Pasper::where('penduduk_nik', $nik)->delete(),
            default => null,
        };
    }

    // Update data penduduk
    // $penduduk->update($request->all());
    $data = $request->all();
    $data['nik_encrypted'] = Crypt::encryptString($request->nik);

$penduduk->update($data);


    // Arahkan sesuai kondisi perubahan kategori
    if ($kategoriLama !== $kategoriBaru) {
        // Jika kategori berubah, arahkan ke form CREATE kategori baru
        return match ($kategoriBaru) {
            'CATIN' => Inertia::location(route('catin.create', ['nik' => $penduduk->nik])),
            'BUMIL' => Inertia::location(route('bumil.create', ['nik' => $penduduk->nik])),
            'BADUTA' => Inertia::location(route('baduta.create', ['nik' => $penduduk->nik])),
            'Pasca Persalinan' => Inertia::location(route('pasper.create', ['nik' => $penduduk->nik])),
            'Penduduk', 'penduduk' => Inertia::location(route('penduduk.index')),
            default => redirect()->route('penduduk.index')->with('success', 'Data Penduduk berhasil diperbarui'),
        };
    } else {
        // Jika kategori tetap sama, arahkan ke halaman EDIT data kategori terkait
        return match ($kategoriBaru) {
            'CATIN', 'catin' => Inertia::location(route('catin.edit', ['nik' => $penduduk->nik])),
            'BUMIL' => Inertia::location(route('bumil.edit', ['nik' => $penduduk->nik])),
            'BADUTA' => Inertia::location(route('baduta.edit', ['nik' => $penduduk->nik])),
            'Pasca Persalinan' => Inertia::location(route('pasper.edit', ['nik' => $penduduk->nik])),
            'Penduduk', 'penduduk' => Inertia::location(route('penduduk.index')),
            default => redirect()->route('penduduk.index')->with('success', 'Data Penduduk berhasil diperbarui'),
        };
    }
}


   public function destroy($nik)
{
    $penduduk = Penduduk::where('nik', $nik)->firstOrFail();

    if (!$penduduk) {
        return back()->withErrors(['error' => 'Data penduduk tidak ditemukan.']);
    }

    $kategori = $penduduk->kategori;

    if ($kategori === 'CATIN') {
        // Cari catin yang mengandung NIK ini
        $catin = Catin::where('nik_catin1', $nik)->orWhere('nik_catin2', $nik)->first();

        if ($catin) {
            $nik_catin1 = $catin->nik_catin1;
            $nik_catin2 = $catin->nik_catin2;

            // Hapus data catin (pasangan)
            $catin->delete();

            // Hapus kedua data penduduk pasangan catin sekaligus
            Penduduk::whereIn('nik', [$nik_catin1, $nik_catin2])->delete();

            return redirect()->back()->with('success', 'Data catin dan pasangan penduduk berhasil dihapus.');
        } else {
            // Jika data catin tidak ditemukan, hapus penduduk yang ada saja
            $penduduk->delete();
            return redirect()->back()->with('success', 'Data penduduk berhasil dihapus.');
        }
    } else {
        // Untuk kategori selain CATIN, hapus data kategori terkait dulu
        match ($kategori) {
            'BUMIL' => Bumil::where('penduduk_nik', $nik)->delete(),
            'BADUTA' => Baduta::where('penduduk_nik', $nik)->delete(),
            'Pasca Persalinan' => Pasper::where('penduduk_nik', $nik)->delete(),
            default => null,
        };

        // Hapus data penduduk
        $penduduk->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}


    public function searchIbu(Request $request, $nik)
    {
        $penduduk = Penduduk::where('nik', $nik)->first();

        if ($penduduk) {
            return response()->json([
                'status' => 'success',
                'nama' => $penduduk->nama,
            ]);
        } else {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Data tidak ditemukan.',
            ]);
        }
    }

    public function cekNIK(Request $request)
    {
        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if ($penduduk) {
            return response()->json([
                'status' => 'data ada',
                'nama' => $penduduk->nama
            ]);
        } else {
            return response()->json([
                'status' => 'data tidak ada'
            ]);
        }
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
         public function data($nik)
    {
        $penduduk = Penduduk::select('nik', 'nama', 'tanggal_lahir')->where('nik', $nik)->first();

        if (!$penduduk) {
            return response()->json(['message' => 'Penduduk tidak ditemukan'], 404);
        }

        return response()->json($penduduk);
    }

}