<?php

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

    Route::get('/edit-ruangan/{nomor}', function ($nomor) {
        $ruanganEdit = DB::table('ruangan')->where('Nomor', $nomor)->first();
        if (!$ruanganEdit) {
            abort(404);
        }
        return view('index', compact('ruanganEdit'));
    });

    Route::put('/update-ruangan/{nomor}', function (Request $request, $nomor) {
        DB::table('ruangan')->where('Nomor', $nomor)->update([
            'Nomor' => $request->Nomor,
            'Nama_Ruangan' => $request->Nama_Ruangan,
            'Jenis_Poli' => $request->Jenis_Poli,
            'Lokasi_Gedung' => $request->Lokasi_Gedung,
        ]);
        return redirect('/')->with('success', 'Data ruangan berhasil diperbarui!');
    });

    Route::get('/edit-alat/{nomor}', function ($nomor) {
        $alatEdit = DB::table('alat_medis')->where('nomor', $nomor)->first();
        if (!$alatEdit) {
            abort(404);
        }
        return view('index', compact('alatEdit'));
    });

    Route::put('/update-alat/{nomor}', function (Request $request, $nomor) {
        DB::table('alat_medis')->where('nomor', $nomor)->update([
            'nomor' => $request->nomor,
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
        ]);
        return redirect('/')->with('success', 'Data alat medis berhasil diperbarui!');
    });

    // Hapus dataruangan
    Route::delete('/hapus-ruangan/{nomor}', function ($nomor) {
        DB::table('ruangan')->where('Nomor', $nomor)->delete();
        return redirect('/read')->with('success', 'Data ruangan berhasil dihapus!');
    });

    // Hapus data AlatMedis
    Route::delete('/hapus-alat/{nomor}', function ($nomor) {
        DB::table('alat_medis')->where('nomor', $nomor)->delete();
        return redirect('/read')->with('success', 'Data alat medis berhasil dihapus!');
    });
});

// (EndpointAPIuntukpraktikumdeployment)
Route::get('/api/ruangan', function () {
    return \Illuminate\Support\Facades\DB::table('ruangan')->get();
});