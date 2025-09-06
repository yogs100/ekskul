<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use App\Models\Ekstrakurikuler;
use Illuminate\Support\Facades\Auth;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $guard = '';

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        }

        return view('pembina.ekstrakurikuler.index', [
            'guard' => $guard,
            'ekstrakurikulers' => Ekstrakurikuler::all()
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

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        }

        return view('pembina.ekstrakurikuler.create', [
            'guard' => $guard,
            'pelatihs' => Pelatih::all()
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
        if (!Auth::guard('pembina')->check()) {
            return redirect('/dashboard');
        }

        $validatedData = $request->validate([
            'ekstrakurikuler' => 'required|unique:ekstrakurikulers',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'tempat' => 'required',
            'pelatih_id' => 'required',
            'petugas_piket' => 'required',
        ]);

        Ekstrakurikuler::create($validatedData);

        return redirect('/ekstrakurikuler')->with('success', 'Tambah Ekstrakurikuler Berhasil!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ekstrakurikuler  $ekstrakurikuler
     * @return \Illuminate\Http\Response
     */
    public function show(Ekstrakurikuler $ekstrakurikuler)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ekstrakurikuler  $ekstrakurikuler
     * @return \Illuminate\Http\Response
     */
    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        $guard = '';

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        }

        return view('pembina.ekstrakurikuler.edit', [
            'guard' => $guard,
            'ekstrakurikuler' => $ekstrakurikuler,
            'pelatihs' => Pelatih::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ekstrakurikuler  $ekstrakurikuler
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        if (!Auth::guard('pembina')->check()) {
            return redirect('/dashboard');
        }

        $rules = [
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'tempat' => 'required',
            'pelatih_id' => 'required',
            'petugas_piket' => 'required',
        ];

        if ($request->ekstrakurikuler != $ekstrakurikuler->ekstrakurikuler) {
            $rules['ekstrakurikuler'] = 'required|unique:ekstrakurikulers';
        }

        $validatedData = $request->validate($rules);

        Ekstrakurikuler::where('id', $ekstrakurikuler->id)->update($validatedData);

        return redirect('/ekstrakurikuler')->with('update', 'Edit Ekstrakurikuler Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ekstrakurikuler  $ekstrakurikuler
     * @return \Illuminate\Http\Response
     */
    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        Ekstrakurikuler::destroy($ekstrakurikuler->id);

        return redirect('/ekstrakurikuler')->with('destroy', 'Hapus Ekstrakurikuler Berhasil!');
    }

    public function pelatihEkstrakurikuler()
    {
        $guard = '';

        if (Auth::guard('pelatih')->check()) {
            $guard = 'pelatih';
        }

        return view('pelatih.ekstrakurikuler.index', [
            'guard' => $guard,
            'ekstrakurikulers' => Ekstrakurikuler::where('pelatih_id', Auth::guard($guard)->user()->id)->get()
        ]);
    }

    public function siswaEkstrakurikuler()
    {
        $guard = '';
        if (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        return view('siswa.ekstrakurikuler.index', [
            'pendaftars' => Pendaftar::where('siswa_id', Auth::guard($guard)->user()->id)->with('ekstrakurikuler')->get(),
            'guard' => $guard
        ]);
    }

    public function createEkstrakurikuler()
    {
        $guard = '';

        if (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        return view('siswa.ekstrakurikuler.create', [
            'ekstrakurikulers' => Ekstrakurikuler::all(),
            'guard' => $guard
        ]);
    }

    public function storeEkstrakurikuler(Request $request)
    {
        $validatedData = $request->validate([
            'siswa_id' => 'required',
            'ekstrakurikuler_id' => 'required',
        ]);

        $pelatih = Ekstrakurikuler::where('id', $request->ekstrakurikuler_id)->get();

        $pendaftars = Pendaftar::where('siswa_id', Auth::guard('siswa')->user()->id)->pluck('ekstrakurikuler_id');

        foreach ($pendaftars as $pendaftar) {
            if ($request->ekstrakurikuler_id == $pendaftar) {
                return redirect('/siswaEkstrakurikuler')->with('error', 'Ekstrakurikuler telah terdaftar!');
            }
        }

        $validatedData['pelatih_id'] = $pelatih[0]['pelatih_id'];

        Pendaftar::create($validatedData);

        return redirect('/siswaEkstrakurikuler')->with('success', 'Daftar ekstrakurikuler berhasil!');
    }

    public function jadwalEkstrakurikuler()
    {
        $guard = '';

        if (Auth::guard('siswa')->check()) {
            $guard = 'siswa';
        }

        $pendaftar = Pendaftar::where('siswa_id', Auth::guard($guard)->user()->id)->with('ekstrakurikuler')->get();

        return view('siswa.ekstrakurikuler.jadwal', [
            'guard' => $guard,
            'pendaftars' => $pendaftar
        ]);
    }
}
