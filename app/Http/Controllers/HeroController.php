<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ✅ INI HARUS DI SINI (DI LUAR CLASS)

class HeroController extends Controller
{
    public function index()
    {
        return view('hero.index', [
            'title' => 'Hero',
            'datas' => Hero::all()
        ]);
    }

    public function create()
    {
        return view('hero.create', [
            'title' => 'Hero'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul1' => 'required|string|max:255',
            'judul2' => 'required|string|max:255',
            'judul3' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif',
            'aktif'  => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['url_img'] = $request->file('gambar')->store('gambar', 'public');
        }

        unset($validated['gambar']);

        Hero::create($validated);

        return redirect()->route('hero.index')->with('success', 'Data berhasil disimpan!');
    }

public function edit(string $id)
{
    $data = Hero::findOrFail($id);
    return view('hero.edit', [
        'data' => $data,
        'title' => 'Hero'
    ]);
}


    public function update(Request $request, string $id)
    {
        $hero = Hero::findOrFail($id);

        $validated = $request->validate([
            'judul1' => 'required|string|max:255',
            'judul2' => 'required|string|max:255',
            'judul3' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'aktif'  => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if ($hero->url_img && Storage::disk('public')->exists($hero->url_img)) {
                Storage::disk('public')->delete($hero->url_img);
            }

            $validated['url_img'] = $request->file('gambar')->store('gambar', 'public');
        }

        unset($validated['gambar']);

        $hero->update($validated);

        return redirect()->route('hero.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        // dd($id);
        $hero = Hero::findOrFail($id);

        if ($hero->url_img && Storage::disk('public')->exists($hero->url_img)) {
            Storage::disk('public')->delete($hero->url_img);
        }

        $hero->delete();

        return redirect()->route('hero.index')->with('success', 'Data berhasil dihapus!');
    }
    public function feIndex()
    {
        $hero = Hero::where('aktif', true)->first();
        $services = Service::all();
        return view('fe.hero', compact('hero', 'services'));
    }
}
