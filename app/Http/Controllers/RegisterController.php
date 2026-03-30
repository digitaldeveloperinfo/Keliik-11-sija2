<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function clientForm()
    {
        return view('client.register', [
            'title' => 'Client'
        ]);
    }

    public function clientStore(Request $request)
    {
        // Validasi hanya untuk field yang ada di form register
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|string|min:6|confirmed' // 'confirmed' otomatis cek password_confirmation
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'nama_lengkap.max' => 'Nama lengkap maksimal 50 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        try {
            // Simpan data dengan nilai default untuk field lain
            Client::create([
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                // Set default values untuk field lain
                'no_hp' => '-',
                'alamat' => '-',
                'jk' => 'L',
                'tgl_lahir' => '2000-01-01',
                'foto' => 'client_img/default.jpg',
            ]);

            return redirect()->route('client.loginForm')
                ->with('success', 'Registrasi berhasil! Silakan login dan lengkapi profil Anda.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}