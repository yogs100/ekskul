<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Pendaftar;
use App\Models\Penilaian;
use GuzzleHttp\Psr7\Request;
use App\Exports\PembinaExport;
use App\Models\Ekstrakurikuler;
use App\Exports\PenilaianExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EkstrakurikulerExport;
use Maatwebsite\Excel\Excel as ExcelConstant;

class ExportController extends Controller
{
    public function ekstrakurikuler()
    {
        $guard = '';

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        }

        return view('pembina.laporan.ekstrakurikuler', [
            'guard' => $guard,
            'ekstrakurikulers' => Ekstrakurikuler::all()
        ]);
    }

    public function penilaian()
    {
        $guard = '';

        if (Auth::guard('pembina')->check()) {
            $guard = 'pembina';
        }

        // $query = Pendaftar::query();

        // if (request('kelas')) {
        //     $query->where('kelas', request('kelas'));
        // }

        return view('pembina.laporan.penilaian', [
            'guard' => $guard,
            'penilaians' => Penilaian::all()
        ]);
    }

    public function exportEkstrakurikuler()
    {
        return Excel::download(new EkstrakurikulerExport, 'Laporan Ekstrakurikuler.xlsx', ExcelConstant::XLSX);
    }

    public function exportPenilaian()
    {
        return Excel::download(new PenilaianExport, 'Laporan Penilaian.xlsx', ExcelConstant::XLSX);
    }
}
