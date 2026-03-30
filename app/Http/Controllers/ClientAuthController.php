<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientAuthController extends Controller
{
    public function loginForm()
    {
        return view('client.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        if (auth()->guard('client')->attempt($credentials)) {
            return redirect()->intended('/');
        }
        
        return redirect()->route('client.loginForm')->with('error', 'Invalid credentials!');
    }

    public function logout()
    {
        auth()->guard('client')->logout();
        return redirect()->route('home.index');
    }
}