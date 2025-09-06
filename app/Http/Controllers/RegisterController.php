<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'email' => 'required|unique:siswas|email:dns',
            'password' => 'required|min:6|required_with:password_confirmation|same:password_confirmation|max:255',
            'password_confirmation' => 'required|min:6',
            'nohp' => 'required|max:15',
            'kelas' => 'required',
            'alamat' => 'required|max:255'
        ]);

        $validatedData['nis'] = $request->nis;
        $validatedData['password'] = Hash::make($request->password);
        $validatedData['level_id'] = 4;

        Siswa::create($validatedData);

        return redirect('/')->with('success', 'Registration succesful! Please login');
    }
}
