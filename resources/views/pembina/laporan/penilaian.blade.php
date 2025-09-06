@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Laporan</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Laporan Penilaian</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Penilaian Siswa</h4>
                            <a href="/exportPenilaian" class="btn btn-primary ml-auto">Export Excel</a>
                        </div>
                        <div class="card-body">
                            <form action="/laporanPenilaian">
                                @if (request('kelas'))
                                    <input type="hidden" name="kelas" value="{{ request('kelas') }}">
                                @endif
                                <div class="form-group">
                                    <label>Filter Kelas</label>
                                    <select class="form-control selectric col-3" name="kelas" required>
                                        <option>X-1</option>
                                        <option>X-2</option>
                                        <option>X-3</option>
                                        <option>X-4</option>
                                        <option>X-5</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama</th>
                                            <th>Kelas</th>
                                            <th>Ekstrakurikuler</th>
                                            <th>Nilai</th>
                                            <th>Keterangan</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($penilaians as $penilaian)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $penilaian->siswa->nama }}</td>
                                                <td>{{ $penilaian->siswa->kelas }}</td>
                                                <td>{{ $penilaian->ekstrakurikuler->ekstrakurikuler }}</td>
                                                <td>{{ $penilaian->nilai }}</td>
                                                <td>{{ $penilaian->keterangan }}</td>
                                                <td class="text-center">
                                                    <a href="/penilaian/{{ $penilaian->id }}/edit"
                                                        class="badge badge-info"><span class="fas fa-edit"></span></a>
                                                </td>
                                                <td>
                                                    <form action="/penilaian/{{ $penilaian->id }}" method="post">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="badge badge-danger border-0"
                                                            onclick="return confirm('Hapus Nilai Siswa?')"><span
                                                                class="fas fa-trash"></span>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
