<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.siswa.index', [
            'guard' => $guard,
            'siswas' => Siswa::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.siswa.create', [
            'guard' => $guard,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $validatedData = $request->validate([
            'nis' => 'required|max:4|unique:siswas',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'nohp' => 'required|max:15',
            'alamat' => 'required',
            'email' => 'required|unique:siswas'
        ]);

        $validatedData['password'] = Hash::make('password');
        $validatedData['level_id'] = 4;

        Siswa::create($validatedData);

        return redirect('/siswa')->with('success', 'Tambah Siswa Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function show(Siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function edit(Siswa $siswa)
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.siswa.edit', [
            'guard' => $guard,
            'siswa' => $siswa
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Siswa $siswa)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $rules = [
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'nohp' => 'required|max:15',
            'alamat' => 'required'
        ];

        if ($request->nis != $siswa->nis) {
            $rules['nis'] = 'required|max:4|unique:siswas';
        }

        if ($request->email != $siswa->email) {
            $rules['email'] = 'required|unique:siswas';
        }

        $validatedData = $request->validate($rules);

        Siswa::where('id', $siswa->id)->update($validatedData);

        return redirect('/siswa')->with('update', 'Edit Siswa Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Siswa  $siswa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Siswa $siswa)
    {
        Siswa::destroy($siswa->id);

        return redirect('/siswa')->with('destroy', 'Hapus Siswa Berhasil!');
    }

    public function resetPassword(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $validatedData['password'] = Hash::make('password');

        Siswa::where('id', $request->id)->update($validatedData);

        return redirect('/siswa')->with('reset', 'Reset Password Berhasil!');
    }
}
