<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\FarmasiController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('pasien.index');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Semua Modul)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // --- Profile (Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Modul Pasien (HEAD) ---
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');

    // --- Modul Poliklinik (origin/andhika) ---
    Route::get('/poliklinik', [PoliklinikController::class, 'index'])->name('poliklinik.index');
    Route::post('/poliklinik/store', [PoliklinikController::class, 'store'])->name('poliklinik.store');
    Route::get('/poliklinik/edit/{id}', [PoliklinikController::class, 'edit'])->name('poliklinik.edit');
    Route::put('/poliklinik/update/{id}', [PoliklinikController::class, 'update'])->name('poliklinik.update');
    Route::delete('/poliklinik/delete/{id}', [PoliklinikController::class, 'destroy'])->name('poliklinik.destroy');

    // --- Modul Farmasi & Obat ---
    Route::get('/data-obat', [FarmasiController::class, 'indexObat'])->name('obat.index');
    Route::post('/tambah-obat', [FarmasiController::class, 'storeObat'])->name('obat.store');
    Route::get('/edit-obat/{id}', [FarmasiController::class, 'editObat'])->name('obat.edit');
    Route::post('/update-obat/{id}', [FarmasiController::class, 'updateObat'])->name('obat.update');
    Route::get('/hapus-obat/{id}', [FarmasiController::class, 'destroyObat'])->name('obat.destroy');

    Route::get('/kategori-obat', [FarmasiController::class, 'indexKategori'])->name('kategori.index');
    Route::post('/tambah-kategori', [FarmasiController::class, 'storeKategori'])->name('kategori.store');
    Route::get('/edit-kategori/{id}', [FarmasiController::class, 'editKategori'])->name('kategori.edit');
    Route::post('/update-kategori/{id}', [FarmasiController::class, 'updateKategori'])->name('kategori.update');
    Route::get('/hapus-kategori/{id}', [FarmasiController::class, 'destroyKategori'])->name('kategori.destroy');
});

/*
|--------------------------------------------------------------------------
| Modul Ruangan & Alat Medis (origin/irsyad)
|--------------------------------------------------------------------------
*/
Route::middleware(['cek.poliklinik'])->group(function () {
    Route::get('/ruangan-alat', function () {
        return view('index');
    })->name('ruangan-alat.index');

    Route::post('/simpan-ruangan', function (Request $request) {
        DB::table('ruangan')->insert([
            'Nomor' => $request->Nomor,
            'Nama_Ruangan' => $request->Nama_Ruangan,
            'Jenis_Poli' => $request->Jenis_Poli,
            'Lokasi_Gedung' => $request->Lokasi_Gedung,
        ]);
        return redirect('/ruangan-alat')->with('success', 'Data ruangan berhasil disimpan!');
    });

    Route::post('/simpan-alat', function (Request $request) {
        DB::table('alat_medis')->insert([
            'nomor' => $request->nomor,
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
        ]);
        return redirect('/ruangan-alat')->with('success', 'Data alat medis berhasil disimpan!');
    });
});

require __DIR__.'/auth.php';
Route::get('/api/pasien', function () {
    return \App\Models\Pasien::all();
});
Route::get('/api/poliklinik', function () {
    return \App\Models\Poliklinik::all();
});
