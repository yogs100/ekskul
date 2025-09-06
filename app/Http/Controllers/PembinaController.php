<?php

namespace App\Http\Controllers;

use App\Models\Pembina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PembinaController extends Controller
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

        return view('admin.pembina.index', [
            'guard' => $guard,
            'pembinas' => Pembina::all()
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

        return view('admin.pembina.create', [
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
            'nip' => 'required|max:16|unique:pembinas',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'nohp' => 'required|max:15',
            'alamat' => 'required',
            'email' => 'required|unique:pembinas'
        ]);

        $validatedData['password'] = Hash::make('password');
        $validatedData['level_id'] = 2;

        Pembina::create($validatedData);

        return redirect('/pembina')->with('success', 'Tambah Pembina Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pembina  $pembina
     * @return \Illuminate\Http\Response
     */
    public function show(Pembina $pembina)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pembina  $pembina
     * @return \Illuminate\Http\Response
     */
    public function edit(Pembina $pembina)
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.pembina.edit', [
            'guard' => $guard,
            'pembina' => $pembina
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pembina  $pembina
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pembina $pembina)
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

        if ($request->nip != $pembina->nip) {
            $rules['nip'] = 'required|max:16|unique:pembinas';
        }

        if ($request->email != $pembina->email) {
            $rules['email'] = 'required|unique:pembinas';
        }

        $validatedData = $request->validate($rules);

        Pembina::where('id', $pembina->id)->update($validatedData);

        return redirect('/pembina')->with('update', 'Edit Pembina Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pembina  $pembina
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pembina $pembina)
    {
        Pembina::destroy($pembina->id);

        return redirect('/pembina')->with('destroy', 'Hapus Pembina Berhasil!');
    }

    public function resetPassword(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $validatedData['password'] = Hash::make('password');

        Pembina::where('id', $request->id)->update($validatedData);

        return redirect('/pembina')->with('reset', 'Reset Password Berhasil!');
    }
}
