<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('client.index', [
            'title' => 'Client',
            'datas' => Client::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.create', [
            'title' => 'Tambah Client'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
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

        return redirect()->route('client.index')
            ->with('success', 'Data client berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $data = auth()->guard('client')->user();
        
        // Set default foto jika kosong
        if (!$data->foto || $data->foto === '') {
            $data->foto = 'client_img/default.jpg';
        }
        
        return view('client.profile', [
            'title' => 'Profile',
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $data = auth()->guard('client')->user();
        return view('client.edit', [
            'title' => 'Edit Client',
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $client = auth()->guard('client')->user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'jk' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'password' => 'nullable|string|min:6'
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'no_hp.required' => 'Nomor HP harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'jk.required' => 'Jenis kelamin harus diisi',
            'tgl_lahir.required' => 'Tanggal lahir harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika bukan default
            if ($client->foto && $client->foto !== 'client_img/default.jpg' && Storage::disk('public')->exists($client->foto)) {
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

        if ($request->filled('password')) {
            $client->password = Hash::make($request->password);
        }

        $client->save();

        return redirect()->route('client.profile')
            ->with('success', 'Profile berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);

        if ($client->foto && Storage::disk('public')->exists($client->foto)) {
            Storage::disk('public')->delete($client->foto);
        }

        $client->delete();

        return redirect()->route('client.index')
            ->with('success', 'Data client berhasil dihapus');
    }
}