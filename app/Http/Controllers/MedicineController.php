<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\BentukObat;
use App\Models\SatuanObat;
use App\Models\GolonganObat;
use App\Models\Produsen;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::with(['bentukObat', 'satuanObat', 'golonganObat', 'produsen'])->get();
        return view('medicines.index', [
            'title' => 'Data Obat',
            'medicines' => $medicines
        ]);
    }

    public function create()
    {
        return view('medicines.create', [
            'title' => 'Tambah Obat',
            'bentuk_obats' => BentukObat::all(),
            'satuan_obats' => SatuanObat::all(),
            'golongan_obats' => GolonganObat::all(),
            'produsens' => Produsen::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:150',
            'id_bentuk_obat' => 'required|exists:bentuk_obat,id',
            'id_satuan_obat' => 'required|exists:satuan_obat,id',
            'id_golongan_obat' => 'required|exists:golongan_obat,id',
            'id_produsen' => 'required|exists:produsen,id',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
            'tgl_kadaluwarsa' => 'nullable|date',
            'komposisi' => 'nullable|string'
        ]);

        Medicine::create($request->all());

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', [
            'title' => 'Edit Obat',
            'medicine' => $medicine,
            'bentuk_obats' => BentukObat::all(),
            'satuan_obats' => SatuanObat::all(),
            'golongan_obats' => GolonganObat::all(),
            'produsens' => Produsen::all()
        ]);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:150',
            'id_bentuk_obat' => 'required|exists:bentuk_obat,id',
            'id_satuan_obat' => 'required|exists:satuan_obat,id',
            'id_golongan_obat' => 'required|exists:golongan_obat,id',
            'id_produsen' => 'required|exists:produsen,id',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer',
            'tgl_kadaluwarsa' => 'nullable|date',
            'komposisi' => 'nullable|string'
        ]);

        $medicine->update($request->all());

        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil diupdate');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Data obat berhasil dihapus');
    }
}
