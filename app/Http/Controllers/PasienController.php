<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $pasiens = Pasien::orderBy('no_rm', 'ASC')->get();
        $editData = $request->has('edit') ? Pasien::find($request->edit) : null;

        return view('pasien.index', compact('pasiens', 'editData'));
    }

    public function store(Request $request)
    {
        $data = $request->only(['no_rm', 'nama', 'domisili', 'kontak']);

        if ($request->filled('id_pasien')) {
            Pasien::where('id_pasien', $request->id_pasien)->update($data);
            $pesan = "Data pasien <b>{$request->nama}</b> berhasil diperbarui.";
        } else {
            Pasien::create($data);
            $pesan = "Data pasien baru <b>{$request->nama}</b> berhasil disimpan.";
        }

        return redirect()->route('pasien.index')->with('sukses', $pesan);
    }

    public function destroy($id)
    {
        Pasien::destroy($id);
        return redirect()->route('pasien.index')->with('sukses', 'Data pasien berhasil dihapus dari sistem.');
    }
}