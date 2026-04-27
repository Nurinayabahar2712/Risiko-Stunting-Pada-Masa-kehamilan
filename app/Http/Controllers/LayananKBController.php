<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananKB;
use App\Models\Penduduk;

class LayananKBController extends Controller
{
    // Simulasi pencarian data penduduk berdasarkan NIK
    public function cariNik(Request $request)
    {
        $nik = $request->nik;
        $penduduk = Penduduk::where('nik', $nik)->first();

        if (!$penduduk) {
            return response()->json(['message' => 'NIK tidak ditemukan'], 404);
        }

        return response()->json([
            'nama' => $penduduk->nama,
            'alamat' => $penduduk->alamat,
            'jenis_kelamin' => $penduduk->jenis_kelamin,
            'no_hp' => $penduduk->no_hp,
        ]);
    }

    // Simpan data layanan KB
    public function simpanLayanan(Request $request)
    {
        $request->validate([
            'nik' => 'required|string',
            'metode_kb' => 'required|string',
            'metode' => 'required|string',
        ]);

        // Optional: ambil data penduduk jika ada
        $penduduk = Penduduk::where('nik', $request->nik)->first();

        $layanan = LayananKB::create([
            'nik' => $request->nik,
            'nama' => $penduduk->nama ?? null,
            'alamat' => $penduduk->alamat ?? null,
            'jenis_kelamin' => $penduduk->jenis_kelamin ?? null,
            'no_hp' => $penduduk->no_hp ?? null,
            'metode_kb' => $request->metode_kb,
            'metode' => $request->metode,
        ]);

        return response()->json(['message' => 'Data layanan KB berhasil disimpan']);
    }
}
