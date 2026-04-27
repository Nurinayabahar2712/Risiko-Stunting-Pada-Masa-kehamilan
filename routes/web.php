<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BadutaController;
use App\Http\Controllers\PasperController;
use App\Http\Controllers\CatinController;
use App\Http\Controllers\BumilController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\KunjunganBumilController;
use App\Http\Controllers\ManajemenController;
use App\Http\Controllers\PandugenreController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapsebaranController;
use App\Models\Kunjungan;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\LayananKBController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\StuntingController;
use App\Models\News;
use App\Http\Controllers\BantuanRequestController;
use App\Http\Controllers\PredictionController;



// ========== Homepage ==========
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/', [DashboardController::class, 'angka']);


    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');

Route::resource('news', NewsController::class);

// Edit konten
    Route::get('/news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit');




    // Simpan data konten
    // Route::post('/news', [NewsController::class, 'store'])->name('news.store');

    
    // Update konten
    Route::put('/news/{id}', [NewsController::class, 'update'])->name('news.update');

    // Hapus konten
    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->name('news.destroy');


Route::post('/layanan-kb/cari-nik', [LayananKBController::class, 'cariNik']);
Route::post('/layanan-kb/simpan', [LayananKBController::class, 'simpanLayanan']);
Route::get('/layanankb', function () {
    return Inertia::render('layanankb/index');
})->name('layanankb.index');

Route::get('/layanankb/show/{method}', function ($method) {
    return Inertia::render('layanankb/show', ['method' => $method]);
})->name('layanankb.show');

Route::post('/Layanankb/cari-nik', [LayananKBController::class, 'cariNik']);
Route::post('/Layanankb/simpan', [LayananKBController::class, 'simpanLayanan']);


Route::get('/Edukasi/{kategori}', function ($kategori) {
    return Inertia::render('Edukasi/' . ucfirst($kategori));
})->whereIn('kategori', ['Baduta', 'Bumil', 'Catin', 'Pasper']);


// Simpan logo
Route::post('/store-logo', [SettingController::class, 'store'])->name('store.logo');


// Tambahan route
require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';


//Manajemen User TPK
Route::resource('manajemen', ManajemenController::class)
    ->parameters(['manajemen' => 'NIK'])
    ->names([
        'index' => 'manajemen.index',
        'create' => 'manajemen.create',
        'store' => 'manajemen.store',
        'edit' => 'manajemen.edit',
        'update' => 'manajemen.update',
        'destroy' => 'manajemen.destroy',
    ]);
Route::get('/manajemen/{NIK}', [ManajemenController::class, 'show'])->name('manajemen.show');

//Pandu Genre
Route::resource('pandugenre', PandugenreController::class);
Route::get('/pandu-genre', [PandugenreController::class, 'index'])->name('pandugenre.index');
Route::get('/pandu-genre/create', [PandugenreController::class, 'create'])->name('pandugenre.create');
Route::get('/check-baduta/{nik}', [PandugenreController::class, 'checkBaduta']);
Route::post('/pandu-genre', [PandugenreController::class, 'store'])->name('pandugenre.store');
Route::delete('/pandu-genre/{nik}', [PandugenreController::class, 'destroy'])->name('pandu-genre.destroy');
Route::get('/pandu-genre/{nik}', [PandugenreController::class, 'show'])->name('pandu-genre.show');
//kunjungan
Route::get('/pandu-genre/{nik}/kunjungan/tambahkunjungan', [PandugenreController::class, 'TambahKunjungan']);
Route::get('/pandu-genre/{nik}/kunjungan/create', [PandugenreController::class, 'createKunjungan']);
Route::post('/pandu-genre/kunjungan', [PandugenreController::class, 'storeKunjungan']);
Route::get('/pandu-genre/{nik}/kunjungan/{id}', [PandugenreController::class, 'showKunjungan']);
Route::get('/manajemen/{NIK}', [ManajemenController::class, 'show'])->name('manajemen.show');

//Pandu Genre
Route::resource('pandu-genre', PandugenreController::class);
Route::get('/pandu-genre', [PandugenreController::class, 'index'])->name('pandu-genre.index');
Route::get('/pandu-genre/create', [PandugenreController::class, 'create'])->name('pandu-genre.create');
Route::get('/check-baduta/{nik}', [PandugenreController::class, 'checkBaduta']);
Route::post('/pandu-genre', [PandugenreController::class, 'store'])->name('pandu-genre.store');
Route::delete('/pandu-genre/{nik}', [PandugenreController::class, 'destroy'])->name('pandu-genre.destroy');
Route::get('/pandu-genre/{nik}', [PandugenreController::class, 'show'])->name('pandu-genre.show');
//kunjungan
Route::get('/pandu-genre/{nik}/kunjungan/tambahkunjungan', [PandugenreController::class, 'TambahKunjungan']);
Route::get('/pandu-genre/{nik}/kunjungan/create', [PandugenreController::class, 'createKunjungan']);
Route::post('/pandu-genre/kunjungan', [PandugenreController::class, 'storeKunjungan']);
Route::get('/pandu-genre/{nik}/kunjungan/{id}', [PandugenreController::class, 'showKunjungan']);


// ========== TPK Pages ==========
Route::get('/stunting', [StuntingController::class, 'index'])->name('stunting');
Route::get('/baduta/{nik}/kunjungan/{id}', [KunjunganController::class, 'showKunjungan'])->name('baduta.kunjungan.show');
Route::post('/kunjungan', [KunjunganController::class, 'store']);
Route::post('/kunjunganbumil', [KunjunganBumilController::class, 'store']);
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('baduta.kunjungan.store');

// Manajemen Penduduk
Route::resource('penduduk', PendudukController::class);
Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
Route::get('/penduduk/create', [PendudukController::class, 'create'])->name('penduduk.create');
Route::post('/penduduk', [PendudukController::class, 'store'])->name('penduduk.store');
Route::get('/Penduduk/Index', [PendudukController::class, 'index']);
Route::get('/penduduk/{nik}/edit', [PendudukController::class, 'edit'])->name('penduduk.edit');
Route::put('/penduduk/{nik}', [PendudukController::class, 'update'])->name('penduduk.update');
Route::delete('/penduduk/{nik}', [PendudukController::class, 'destroy'])->name('penduduk.destroy');

// BADUTA CRUD
Route::resource('baduta', BadutaController::class);
Route::get('/baduta', [BadutaController::class, 'index'])->name('baduta.index');
Route::get('/baduta/create', [BadutaController::class, 'create'])->name('baduta.create');
Route::post('/baduta', [BadutaController::class, 'store'])->name('baduta.store');
Route::get('/Baduta/Index', [BadutaController::class, 'index']);
Route::delete('/baduta/{nik}', [BadutaController::class, 'destroy'])->name('baduta.destroy');
Route::get('/baduta/{nik}', [BadutaController::class, 'show'])->name('baduta.show');
Route::get('/baduta/{nik}/edit', [BadutaController::class, 'edit'])->name('baduta.edit');
Route::put('/baduta/{nik}', [BadutaController::class, 'update'])->name('baduta.update');
Route::get('/penduduk/{nik}/data', [PendudukController::class, 'data'])->name('penduduk.data');


// PASPER CRUD
Route::resource('pasper', PasperController::class);
Route::get('/pasper', [PasperController::class, 'index'])->name('pasper.index');
Route::get('/pasper/create', [PasperController::class, 'create'])->name('pasper.create');
Route::post('/pasper', [PasperController::class, 'store'])->name('pasper.store');
Route::get('/Pasper/Index', [PasperController::class, 'index']);
Route::get('/pasper/{nik}', [PasperController::class, 'show'])->name('pasper.show');
Route::delete('/pasper/{nik}', [PasperController::class, 'destroy'])->name('pasper.destroy');
Route::get('/pasper/{nik}/edit', [PasperController::class, 'edit'])->name('pasper.edit');
Route::put('/pasper/{nik}', [PasperController::class, 'update'])->name('pasper.update');

// CATIN CRUD
Route::resource('catin', CatinController::class);
Route::resource('catin', CatinController::class);
Route::get('/catin', [CatinController::class, 'index'])->name('catin.index');
Route::get('/catin/create', [CatinController::class, 'create'])->name('catin.create');
Route::post('/catin/create', [CatinController::class, 'store'])->name('catin.store');
Route::post('/catin/storePasanganBaru', [CatinController::class, 'storePasanganBaru'])->name('catin.storePasanganBaru');
Route::get('/Catin/Index', [CatinController::class, 'index']);
Route::post('/catin/create', [CatinController::class, 'store'])->name('catin.store');
Route::post('/catin/storePasanganBaru', [CatinController::class, 'storePasanganBaru'])->name('catin.storePasanganBaru');
Route::get('/Catin/Index', [CatinController::class, 'index']);
Route::get('/catin/{nik}', [CatinController::class, 'show'])->name('catin.show');
Route::delete('/catin/{nik}', [CatinController::class, 'destroy'])->name('catin.destroy');
Route::get('/catin/{nik}/edit', [CatinController::class, 'edit'])->name('catin.edit');
Route::put('/catin/{nik}', [CatinController::class, 'update'])->name('catin.update');
Route::delete('/catin/{nik}', [CatinController::class, 'destroy'])->name('catin.destroy');
Route::get('/catin/{nik}/edit', [CatinController::class, 'edit'])->name('catin.edit');
Route::put('/catin/{nik}', [CatinController::class, 'update'])->name('catin.update');

//BUMIL CRUD
Route::resource('bumil', BumilController::class);
Route::get('/bumil/{nik}/tambah-kunjungan', [KunjunganBumilController::class, 'create'])
    ->name('bumil.kunjungan.create');
Route::get('/bumil', [BumilController::class, 'index'])->name('bumil.index');
Route::get('/bumil/create', [BumilController::class, 'create'])->name('bumil.create');
Route::post('/bumil', [BumilController::class, 'store'])->name('bumil.store');
Route::get('/Bumil/Index', [BumilController::class, 'index']);
Route::get('/bumil/{nik}', [BumilController::class, 'show'])->name('bumil.show');
Route::delete('/bumil/{nik}', [BumilController::class, 'destroy'])->name('bumil.destroy');
Route::get('/bumil/{nik}/kunjungan/{id}', [KunjunganBumilController::class, 'showKunjunganBumil'])->name('bumil.kunjungan.show');
Route::get('/bumil/{nik}/edit', [BumilController::class, 'edit'])->name('bumil.edit');
Route::put('/bumil/{nik}', [BumilController::class, 'update'])->name('bumil.update');

// Cek nama ibu berdasarkan NIK
Route::get('/cek-ibu/{nik}', [PendudukController::class, 'searchIbu'])->name('cek-ibu');
Route::post('/cek-nik', [PendudukController::class, 'cekNIK'])->name('cek-nik');
Route::get('/baduta/{nik}/data', [PendudukController::class, 'getDataIbu']);

//Dashboard
// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // API for Dashboard - These will automatically filter based on user role
    Route::get('/api/baduta-locations', [BadutaController::class, 'locations']);
    Route::get('/api/kategori-per-kecamatan', [DashboardController::class, 'kategoriPerKecamatan']);
    Route::get('/api/grafik-stunting', [DashboardController::class, 'grafikStunting']);
    Route::get('/api/grafik-stunting-per-bulan', [DashboardController::class, 'grafikStuntingPerBulan']);
    Route::get('/api/kategori-oleh-tpk', [DashboardController::class, 'kategoriOlehTPK']);
    Route::get('/api/grafik-stunting-oleh-tpk', [DashboardController::class, 'grafikStuntingOlehTPK']);
    Route::get('/api/persentase-stunting', [DashboardController::class, 'persentaseStuntingPerWilayah']);
    Route::get('/api/grafik-stunting-per-bulan-oleh-tpk', [DashboardController::class, 'grafikStuntingPerBulanOlehTPK']); 
});

// Route::get('Sebaran/{nama}', [MapsebaranController::class, 'show']);
Route::get('wilayah/{namaKecamatan}', [MapsebaranController::class, 'show']);

Route::get('/sebaran/{kecamatan}', function ($kecamatan) {
    return Inertia::render('Sebaran/Sebaran', [
        'kecamatan' => $kecamatan,
    ]);
});

Route::get('/api/sebaran/{kecamatan}', [MapsebaranController::class, 'getSebaran']);
Route::get('/api/baduta/umur/{kecamatan}', [MapsebaranController::class, 'getUmurStatistik']);
Route::get('/api/stunting-per-kelurahan/{kecamatan}', [MapsebaranController::class, 'getStuntingPerKelurahan']);
Route::get('/api/bumil/ttd-ujung/{kecamatan}', [MapsebaranController::class, 'getTTDStatistik']);
Route::get('/api/statistik/ibu-anak-lebih-2/{kecamatan}', [MapsebaranController::class, 'getIbuAnakLebihDari2']);
Route::get('/api/akses-air-minum-layak/{kecamatan}', [MapsebaranController::class, 'getAksesAirMinumLayak']);
Route::get('/api/kasus-prematur/{kecamatan}', [MapsebaranController::class, 'getPrematur']);
Route::get('/api/status-kontrasepsi/{kecamatan}', [MapsebaranController::class, 'getPenggunaanKontrasepsi']);
Route::get('/api/perokok-terpapar/{kecamatan}', [MapsebaranController::class, 'getPerokokTerpapar']);
Route::get('/api/konsumsi-tablet-tambah-darah/{kecamatan}', [MapsebaranController::class, 'getTabletTambahDarah']);

// TPK mengirim bantuan (POST)
Route::post('/bantuan/request', [BantuanRequestController::class, 'store'])
    ->middleware(['auth'])
    ->name('bantuan.request.store');

// Superadmin lihat daftar bantuan (GET)
Route::get('/superadmin/bantuan', [BantuanRequestController::class, 'index'])
    ->middleware(['auth'])
    ->name('superadmin.bantuan.index');

// Superadmin update status bantuan (PUT/PATCH)
Route::put('/superadmin/bantuan/{id}/status', [BantuanRequestController::class, 'updateStatus'])
    ->middleware(['auth'])
    ->name('superadmin.bantuan.updateStatus');

// Halaman Tren Stunting
Route::get('/tren-stunting', function () {
    return Inertia::render('TrenStunting');
});




Route::get('/predict-stunting', [PredictionController::class, 'predict']);
Route::post('/predict-stunting', [PredictionController::class, 'hitungPrediksi']);
Route::post('/trend-kasus-dashboard', [PredictionController::class, 'getTrendWilayah']);
Route::post('/trend-kasus-kecamatan', [PredictionController::class, 'getTrendKecamatan']);
Route::post('/trend-kasus-kelurahan', [PredictionController::class, 'getTrendKelurahan']);
Route::get('/tren-stunting', [PredictionController::class, 'showTrenPage'])->name('tren-stunting');
Route::get('/distribusi-risiko-wilayah', [PredictionController::class, 'getDistribusiRisiko']);