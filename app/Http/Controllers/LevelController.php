<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LevelController extends Controller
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

        return view('admin.level.index', [
            'guard' => $guard,
            'levels' => Level::all()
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

        return view('admin.level.create', [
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
            'level' => 'required|unique:levels'
        ]);

        Level::create($validatedData);

        return redirect('/level')->with('success', 'Tambah Level Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function show(Level $level)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function edit(Level $level)
    {
        $guard = '';

        if (Auth::guard('admin')->check()) {
            $guard = 'admin';
        }

        return view('admin.level.edit', [
            'guard' => $guard,
            'level' => $level
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Level $level)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/dashboard');
        }

        $rules = [];

        if ($request->level != $level->level) {
            $rules['level'] = 'required|unique:levels';
        }

        $validatedData = $request->validate($rules);

        Level::where('id', $level->id)->update($validatedData);

        return redirect('/level')->with('update', 'Edit Level Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function destroy(Level $level)
    {
        Level::destroy($level->id);

        return redirect('/level')->with('destroy', 'Hapus Level Berhasil!');
    }
}
