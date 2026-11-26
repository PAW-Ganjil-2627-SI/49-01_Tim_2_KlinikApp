<?php

<<<<<<< HEAD
<<<<<<< HEAD
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('pasien.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
});

require __DIR__.'/auth.php';
=======
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');

    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::post('/register', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/', [PoliklinikController::class, 'index']);
    Route::get('/poliklinik', [PoliklinikController::class, 'index']);

    Route::post('/poliklinik/store', [PoliklinikController::class, 'store']);

    Route::get('/poliklinik/edit/{id}', [PoliklinikController::class, 'edit']);

    Route::put('/poliklinik/update/{id}', [PoliklinikController::class, 'update']);

    Route::delete('/poliklinik/delete/{id}', [PoliklinikController::class, 'destroy']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
>>>>>>> origin/andhika
=======
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

Route::middleware(['cek.poliklinik'])->group(function () {
    Route::get('/', function () {
        return view('index');
    });

    Route::post('/simpan-ruangan', function (Request $request) {
        DB::table('ruangan')->insert([
            'Nomor' => $request->Nomor,
            'Nama_Ruangan' => $request->Nama_Ruangan,
            'Jenis_Poli' => $request->Jenis_Poli,
            'Lokasi_Gedung' => $request->Lokasi_Gedung,
        ]);
        return redirect('/')->with('success', 'Data ruangan berhasil disimpan!');
    });

    Route::post('/simpan-alat', function (Request $request) {
        DB::table('alat_medis')->insert([
            'nomor' => $request->nomor,
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
        ]);
        return redirect('/')->with('success', 'Data alat medis berhasil disimpan!');
    });

    Route::get('/read', function () {
        $ruangan = DB::table('ruangan')->get();
        $alat_medis = DB::table('alat_medis')->get();
        return view('read', compact('ruangan', 'alat_medis'));
    });

    //delete ruangan
    Route::delete('/hapus-ruangan/{nomor}', function ($nomor) {
        DB::table('ruangan')->where('Nomor', $nomor)->delete();
        return redirect('/read')->with('success', 'Data ruangan berhasil dihapus!');
    });

    //delete alatmedis
    Route::delete('/hapus-alat/{nomor}', function ($nomor) {
        DB::table('alat_medis')->where('nomor', $nomor)->delete();
        return redirect('/read')->with('success', 'Data alat medis berhasil dihapus!');
    });
});
>>>>>>> origin/irsyad
