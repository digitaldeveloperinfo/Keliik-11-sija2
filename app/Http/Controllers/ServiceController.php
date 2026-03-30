<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        return view('service.index', [
            'title' => 'Service',
            'datas' => Service::all()
        ]);
    }

    public function create()
    {
        return view('service.create', ['title' => 'Service']);
    }

    public function store(Request $request)
{
    $request->validate([
        'poli'      => 'required|string|max:255',
        'deskripsi' => 'required',
    ]);

    $service = Service::create($request->only(['poli', 'deskripsi']));

    // Kalau AJAX, balikin JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'service' => $service
        ]);
    }

    // Kalau bukan AJAX, redirect biasa
    return redirect()->route('service.index')->with('success', 'Data poli berhasil ditambahkan');
}


    public function edit(Service $service)
    {
        return view('service.edit', [
            'title' => 'Service',
            'service' => $service
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'poli' => 'required|string|max:255',
            'deskripsi' => 'required',
        ]);

        $service->update($request->only(['poli', 'deskripsi']));

        return redirect()->route('service.index')->with('success', 'Data berhasil diupdate');
    }

    public function show(Service $service)
    {
        // If you need to show individual service details, implement here
        // For now, redirect to index
        return redirect()->route('service.index');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('service.index')->with('success', 'Data berhasil dihapus');
    }
}
