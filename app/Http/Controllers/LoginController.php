<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        } elseif (Auth::guard('pembina')->check()) {
            return redirect('/dashboard');
        } elseif (Auth::guard('pelatih')->check()) {
            return redirect('/dashboard');
        } elseif (Auth::guard('siswa')->check()) {
            return redirect('/dashboard');
        }

        return view('index');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        } elseif (Auth::guard('pembina')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        } elseif (Auth::guard('pelatih')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        } elseif (Auth::guard('siswa')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->with('error', 'Email atau Password Salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('logout', 'Logout Berhasil!');
    }
}
