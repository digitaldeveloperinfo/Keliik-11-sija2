<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distributor;

class DistributorController extends Controller
{
    public function index()
    {
        return view('distributor.index', [
            'title' => 'Distributor',
            'distributors' => Distributor::all()
        ]);
    }

    public function create()
    {
        return view('distributor.create', ['title' => 'Distributor']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'no_telpon' => 'required|string|max:255',
            'alamat' => 'required',
        ]);

        $distributor = Distributor::create($request->only(['nama_distributor', 'no_telpon', 'alamat']));

        return redirect()->route('distributor.index')->with('success', 'Data distributor berhasil ditambahkan');
    }

    public function edit(Distributor $distributor)
    {
        return view('distributor.edit', [
            'title' => 'Distributor',
            'distributor' => $distributor
        ]);
    }

    public function update(Request $request, Distributor $distributor)
    {
        $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'no_telpon' => 'required|string|max:255',
            'alamat' => 'required',
        ]);

        $distributor->update($request->only(['nama_distributor', 'no_telpon', 'alamat']));

        return redirect()->route('distributor.index')->with('success', 'Data distributor berhasil diupdate');
    }

    public function show(Distributor $distributor)
    {
        // If you need to show individual distributor details, implement here
        // For now, redirect to index
        return redirect()->route('distributor.index');
    }

    public function destroy(Distributor $distributor)
    {
        $distributor->delete();
        return redirect()->route('distributor.index')->with('success', 'Data distributor berhasil dihapus');
    }
}