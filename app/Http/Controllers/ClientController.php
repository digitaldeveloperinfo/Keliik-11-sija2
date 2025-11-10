<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        return view('client.index', [
            'title' => 'Client',
            'datas' => Client::all()
        ]);
    }

    public function create()
    {
        return view('client.create', [
            'title' => 'Client'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|string|min:6'
        ]);

        $path = $request->file('foto')->store('client_img', 'public');

        Client::create([
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'jk' => $request->jk,
            'tgl_lahir' => $request->tgl_lahir,
            'foto' => $path,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('client.index')->with('success', 'Data client berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $data = Client::findOrFail($id);
        return view('client.edit', [
            'title' => 'Client',
            'data' => $data
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6'
        ]);

        $client = Client::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($client->foto && Storage::disk('public')->exists($client->foto)) {
                Storage::disk('public')->delete($client->foto);
            }
            $path = $request->file('foto')->store('client_img', 'public');
            $client->foto = $path;
        }

        $client->nama_lengkap = $request->nama_lengkap;
        $client->no_hp = $request->no_hp;
        $client->alamat = $request->alamat;
        $client->jk = $request->jk;
        $client->tgl_lahir = $request->tgl_lahir;
        $client->email = $request->email;

        if ($request->password) {
            $client->password = Hash::make($request->password);
        }

        $client->save();

        return redirect()->route('client.index')->with('success', 'Data client berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);

        if ($client->foto && Storage::disk('public')->exists($client->foto)) {
            Storage::disk('public')->delete($client->foto);
        }

        $client->delete();

        return redirect()->route('client.index')->with('success', 'Data client berhasil dihapus');
    }
}
