<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DppkbApiController;

// Penduduk
Route::get('/penduduk', [DppkbApiController::class, 'pendudukIndex']);
Route::get('/penduduk/{nik}', [DppkbApiController::class, 'pendudukShow']);

// Baduta
Route::get('/baduta', [DppkbApiController::class, 'badutaIndex']);
Route::get('/baduta/{nik}', [DppkbApiController::class, 'badutaShow']);

// Bumil
Route::get('/bumil', [DppkbApiController::class, 'bumilIndex']);
Route::get('/bumil/{nik}', [DppkbApiController::class, 'bumilShow']);

// Catin
Route::get('/catin', [DppkbApiController::class, 'catinIndex']);
Route::get('/catin/{nik}', [DppkbApiController::class, 'catinShow']);

// Pasper
Route::get('/pasper', [DppkbApiController::class, 'pasperIndex']);
Route::get('/pasper/{nik}', [DppkbApiController::class, 'pasperShow']);

// News
Route::get('/news', [DppkbApiController::class, 'newsIndex']);
Route::get('/news/{id}', [DppkbApiController::class, 'newsShow']);

// User TPK
Route::get('/user-tpk', [DppkbApiController::class, 'userTPKIndex']);
Route::get('/user-tpk/{nik}', [DppkbApiController::class, 'userTPKShow']);

Route::get('/pandu-genre', [DppkbApiController::class, 'pandugenreIndex']);

// Grafik
Route::get('/grafik/stunting', [DppkbApiController::class, 'grafikStunting']);
Route::get('/grafik/stunting-per-bulan', [DppkbApiController::class, 'grafikStuntingPerBulan']);
Route::get('/grafik/kategori-oleh-tpk', [DppkbApiController::class, 'kategoriOlehTPK']);
Route::get('/grafik/stunting-oleh-tpk', [DppkbApiController::class, 'grafikStuntingOlehTPK']);
Route::get('/persentase-stunting-per-wilayah', [DppkbApiController::class, 'persentaseStuntingPerWilayah']);
Route::get('/grafik/stunting-bulanan-tpk', [DppkbApiController::class, 'grafikStuntingPerBulanOlehTPK']);
Route::get('/grafik/stunting-per-bulan-oleh-tpk', [DppkbApiController::class, 'grafikStuntingPerBulanOlehTPK']);

// Peta
Route::get('/sebaran/{kecamatan}', [DppkbApiController::class, 'getSebaran']);
Route::get('/statistik/umur/{kecamatan}', [DppkbApiController::class, 'getUmurStatistik']);
Route::get('/statistik/stunting-kelurahan/{kecamatan}', [DppkbApiController::class, 'getStuntingPerKelurahan']);
Route::get('/statistik/ttd/{kecamatan}', [DppkbApiController::class, 'getTTDStatistik']);
Route::get('/ibu-anak-lebih-dari-2/{kecamatan}', [DppkbApiController::class, 'getIbuAnakLebihDari2']);
Route::get('/statistik/air-minum/{kecamatan}', [DppkbApiController::class, 'getAksesAirMinumLayak']);
Route::get('/statistik/prematur/{kecamatan}', [DppkbApiController::class, 'getPrematur']);
Route::get('/statistik/kontrasepsi/{kecamatan}', [DppkbApiController::class, 'getPenggunaanKontrasepsi']);
Route::get('/statistik/perokok-terpapar/{kecamatan}', [DppkbApiController::class, 'getPerokokTerpapar']);
Route::get('/statistik/tablet-darah/{kecamatan}', [DppkbApiController::class, 'getTabletTambahDarah']);

