<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

<<<<<<< HEAD
            return redirect()->intended('/preview');
=======
            // Redirect berdasarkan role
            $role = Auth::user()->role->nama_role;

            if ($role === 'admin') {
                return redirect()->intended('/preview'); 
            } elseif ($role === 'guru') {
                return redirect()->intended('/preview');
            } else {
                return redirect()->intended('/preview');
            }
>>>>>>> 20b6d5ed8b86c9d96fc1ddd80ad1bb36a9e162a3
        }

        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/masuk');
    }
}
