<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PelatihController extends Controller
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

        return view('admin.pelatih.index', [
            'guard' => $guard,
            'pelatihs' => Pelatih::all()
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

        return view('admin.pelatih.create', [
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
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'nohp' => 'required|max:15',
            'alamat' => 'required',
            'email' => 'required|unique:pelatihs'
        ]);

        $validatedData['password'] = Hash::make('password');
        $validatedData['level_id'] = 3;

        Pelatih::create($validatedData);

        return redirect('/pelatih')->with('success', 'Tambah Pelatih Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pelatih  $pelatih
     * @return \Illuminate\Http\Response
     */
    public function show(Pelatih $pelatih)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pelatih  $pelatih
     * @return \Illuminate\Http\Response
     */
    public function edit(Pelatih $pelatih)
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.pelatih.edit', [
            'guard' => $guard,
            'pelatih' => $pelatih
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pelatih  $pelatih
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pelatih $pelatih)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $rules = [
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'nohp' => 'required|max:15',
            'alamat' => 'required'
        ];

        if ($request->email != $pelatih->email) {
            $rules['email'] = 'required|unique:pelatihs';
        }

        $validatedData = $request->validate($rules);

        Pelatih::where('id', $pelatih->id)->update($validatedData);

        return redirect('/pelatih')->with('update', 'Edit Pelatih Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pelatih  $pelatih
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pelatih $pelatih)
    {
        Pelatih::destroy($pelatih->id);

        return redirect('/pelatih')->with('destroy', 'Hapus Pelatih Berhasil!');
    }

    public function resetPassword(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $validatedData['password'] = Hash::make('password');

        Pelatih::where('id', $request->id)->update($validatedData);

        return redirect('/pelatih')->with('reset', 'Reset Password Berhasil!');
    }
}
