<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Bumil;
use App\Models\Baduta;
use Inertia\Inertia;
use Illuminate\Http\Request;

class StuntingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Cek apakah user punya role admin atau superadmin
        $isAdminOrSuperadmin = $user->hasRole(['admin', 'superadmin']);

        // Query data Baduta yang stunting = 'Ya'
        $badutaQuery = Baduta::with('penduduk')
            ->where('stunting', 'Ya');

        // Jika bukan admin/superadmin, batasi data sesuai NIK user
        if (!$isAdminOrSuperadmin) {
            $badutaQuery->where('niktpk', $user->NIK);
        }

        $baduta = $badutaQuery->get();

        // Mapping data Baduta ke format yang diinginkan
        $badutaData = $baduta->map(fn ($item) => [
            'id'        => $item->id,
            'nik'       => $item->penduduk?->nik ?? '-',
            'nama'      => $item->penduduk?->nama ?? 'Tidak Ditemukan',
            'kecamatan' => $item->penduduk?->kecamatan ?? 'Tidak Ditemukan',
            'kelurahan' => $item->penduduk?->kelurahan ?? 'Tidak Ditemukan',
            'statusStunting' => 'Baduta',
            'niktpk'    => $item->niktpk ?? null,
        ]);

        // Query data Bumil yang stunting = 'Beresiko'
        $bumilQuery = Bumil::with('penduduk')
            ->where('stunting', 'Beresiko');

        if (!$isAdminOrSuperadmin) {
            $bumilQuery->where('niktpk', $user->NIK);
        }

        $bumil = $bumilQuery->get();

        // Mapping data Bumil ke format yang diinginkan
        $bumilData = $bumil->map(fn ($item) => [
            'id'        => $item->id,
            'nik'       => $item->penduduk?->nik ?? '-',
            'nama'      => $item->penduduk?->nama ?? 'Tidak Ditemukan',
            'kecamatan' => $item->penduduk?->kecamatan ?? 'Tidak Ditemukan',
            'kelurahan' => $item->penduduk?->kelurahan ?? 'Tidak Ditemukan',
            'statusStunting' => 'Bumil',
            'niktpk'    => $item->niktpk ?? null,
        ]);

        // Gabungkan kedua data
        $stuntingData = $badutaData->concat($bumilData)->values()->all();

        // Render halaman dengan Inertia dan kirim data
        return Inertia::render('Stunting/Index', [
            'stuntingData' => $stuntingData,
            'isAdmin' => $isAdminOrSuperadmin,
        ]);
    }
}
