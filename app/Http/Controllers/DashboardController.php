<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Pelatih;
use App\Models\Pembina;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $guard = '';
        if (Auth::guard('admin')->check()) {
            $guard = 'admin';

            return view('dashboard', [
                'guard' => $guard,
                'totalPembina' => Pembina::all()->count(),
                'totalPelatih' => Pelatih::all()->count(),
                'totalSiswa' => Siswa::all()->count(),
                'totalEkskul' => Ekstrakurikuler::all()->count()
            ]);
        } elseif (Auth::guard('pembina')->check()) {
            $guard = 'pembina';

            return view('dashboard', [
                'guard' => $guard,
                'totalPelatih' => Pelatih::all()->count(),
                'totalEkskul' => Ekstrakurikuler::all()->count()
            ]);
        } elseif (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';

            return view('dashboard', [
                'guard' => $guard,
                'ekskuls' => Ekstrakurikuler::where('pelatih_id', Auth::guard($guard)->user()->id)->with('pelatih')->get(),
                'ekskulTotal' => Ekstrakurikuler::where('pelatih_id', Auth::guard($guard)->user()->id)->get()->count(),
                'siswaTerdaftar' => Pendaftar::where('pelatih_id', Auth::guard($guard)->user()->id)->count(),
            ]);
        } elseif (Auth::guard('siswa')->check()) {
            $guard = 'siswa';

            return view('dashboard', [
                'guard' => $guard,
                'ekskuls' => Ekstrakurikuler::with('pelatih')->get(),
                'ekskulTerdaftar' => Pendaftar::where('siswa_id', Auth::guard($guard)->user()->id)->count(),
                'ekskulTotal' => Ekstrakurikuler::all()->count()
            ]);
        } else {
            return redirect('/dashboard');
        }
    }

    public function profile()
    {
        $guard = '';

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        } elseif (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        } elseif (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        return view('profile', [
            'guard' => $guard
        ]);
    }

    public function password()
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        } elseif (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        } elseif (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        } elseif (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        return view('password', [
            'guard' => $guard
        ]);
    }

    public function updatePassword(Request $request)
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        } elseif (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        } elseif (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        } elseif (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        $password = Auth::guard($guard)->user()->password;

        if (!Hash::check($request->oldPassword, $password)) {
            return redirect('/password')->with('wrongPassword', 'Password Lama Salah!');
        }

        if ($request->password != $request->confirmPassword) {
            return redirect('/password')->with('confirmPassword', 'Konfirmasi Password Tidak Sama!');
        }

        $validatedData = $request->validate([
            'password' => 'required|min:6'
        ]);

        $validatedData['password'] = Hash::make($request->password);
        $validatedData['updated_at'] = now();

        if (Auth::guard('admin')->check()) {
            Admin::where('id', Auth::guard($guard)->user()->id)->update($validatedData);
        } elseif (Auth::guard('pembina')->check()) {
            Pembina::where('id', Auth::guard($guard)->user()->id)->update($validatedData);
        } elseif (Auth::guard('pelatih')->check()) {
            Pelatih::where('id', Auth::guard($guard)->user()->id)->update($validatedData);
        } elseif (Auth::guard('siswa')->check()) {
            Siswa::where('id', Auth::guard($guard)->user()->id)->update($validatedData);
        }

        return redirect('/dashboard')->with('updatePassword', 'Password has been updated');
    }
}
