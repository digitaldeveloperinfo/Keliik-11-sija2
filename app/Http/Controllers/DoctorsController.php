<?php

namespace App\Http\Controllers;

use App\Models\Doctors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorsController extends Controller
{
    public function index()
    {
        return view('hero.dokter.index', [
            'title' => 'Dokter',
            'datas' => Doctors::all()
        ]);
    }

    public function create()
    {
        return view('hero.dokter.create', [
            'title' => 'Dokter'
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_dokter'    => 'required',
        'gelar_depan'    => 'required',
        'gelar_belakang' => 'required',
        'spesialis'      => 'required',
        'jk'             => 'required',
        'alamat'         => 'required',
        'telepon'        => 'required',
        'agama'          => 'required',
        'gambar'         => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    // Proses upload gambar
    $path = $request->file('gambar')->store('dokter', 'public');

    // Simpan data ke database
    $doctor = Doctors::create([
        'nama_dokter'    => $request->nama_dokter,
        'gelar_depan'    => $request->gelar_depan,
        'gelar_belakang' => $request->gelar_belakang,
        'spesialis'      => $request->spesialis,
        'jk'             => $request->jk,
        'alamat'         => $request->alamat,
        'telepon'        => $request->telepon,
        'agama'          => $request->agama,
        'foto'           => $path,
    ]);

    // Kalau AJAX, balikin JSON
    if ($request->ajax()) {
    return response()->json([
        'success' => true,
        'doctor'  => $doctor
    ]);
}


    // Kalau bukan AJAX, balikin redirect
    return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil ditambahkan');
}


    public function edit(string $id)
    {
        $data = Doctors::findOrFail($id);
        return view('hero.dokter.edit', [
            'title' => 'Dokter',
            'data' => $data
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_dokter' => 'required',
            'gelar_depan' => 'required',
            'gelar_belakang' => 'required',
            'spesialis' => 'required',
            'jk' => 'required',
            'alamat' => 'required',
            'telepon' => 'required',
            'agama' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $dokter = Doctors::findOrFail($id);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($dokter->foto && Storage::disk('public')->exists(str_replace('storage/', '', $dokter->foto))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $dokter->foto));
            }
            // Proses upload gambar baru
            $path = $request->file('gambar')->store('dokter', 'public');
            $dokter->foto = $path; // Update path gambar
        }

        // Update data dokter
        $dokter->update([
            'nama_dokter' => $request->nama_dokter,
            'gelar_depan' => $request->gelar_depan,
            'gelar_belakang' => $request->gelar_belakang,
            'spesialis' => $request->spesialis,
            'jk' => $request->jk,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'agama' => $request->agama,
        ]);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $dokter = Doctors::findOrFail($id);

        if ($dokter->foto && Storage::disk('public')->exists(str_replace('storage/', '', $dokter->foto))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $dokter->foto));
        }

        $dokter->delete();

        return redirect()->route('dokter.index')->with('success', 'Data berhasil dihapus!');
    }
}
