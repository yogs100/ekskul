<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $guard = '';

        if (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        }

        return view('pelatih.penilaian.index', [
            'guard' => $guard,
            'penilaians' => Penilaian::where('pelatih_id', Auth::guard($guard)->user()->id)->get()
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

        if (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        }

        return view('pelatih.penilaian.create', [
            'guard' => $guard,
            'pendaftars' => Pendaftar::where('pelatih_id', Auth::guard($guard)->user()->id)->get(),
            'ekstrakurikulers' => Ekstrakurikuler::where('pelatih_id', Auth::guard($guard)->user()->id)->with('pelatih')->get(),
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
        if (!Auth::guard('pelatih')->check()) {
            return redirect('/dashboard');
        }

        $validatedData = $request->validate([
            'siswa_id' => 'required',
            'ekstrakurikuler_id' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required',
        ]);

        $penilaians = Penilaian::where('siswa_id', $request->siswa_id)->get();

        foreach ($penilaians as $penilaian) {
            if ($request->siswa_id == $penilaian->siswa_id) {
                if ($request->ekstrakurikuler_id == $penilaian->ekstrakurikuler_id)
                    return redirect('/penilaian')->with('error', 'Siswa Sudah Terdaftar di Penilaian!');
            }
        }

        $validatedData['pelatih_id'] = Auth::guard('pelatih')->user()->id;

        Penilaian::create($validatedData);

        return redirect('/penilaian')->with('success', 'Tambah Penilaian Siswa Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function show(Penilaian $penilaian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function edit(Penilaian $penilaian)
    {
        $guard = '';

        if (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        }

        return view('pelatih.penilaian.edit', [
            'guard' => $guard,
            'penilaian' => $penilaian,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Penilaian $penilaian)
    {
        if (!Auth::guard('pelatih')->check()) {
            return redirect('/dashboard');
        }

        $rules = [
            'siswa_id' => 'required',
            'ekstrakurikuler_id' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required|max:255'
        ];

        $validatedData = $request->validate($rules);
        $validatedData['pelatih_id'] = Auth::guard('pelatih')->user()->id;

        Penilaian::where('id', $penilaian->id)->update($validatedData);

        return redirect('/penilaian')->with('update', 'Update Penilaian Siswa Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Penilaian  $penilaian
     * @return \Illuminate\Http\Response
     */
    public function destroy(Penilaian $penilaian)
    {
        Penilaian::destroy($penilaian->id);

        return redirect('/penilaian')->with('destroy', 'Hapus Penilaian Siswa Berhasil!');
    }
}
