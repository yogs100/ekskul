@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Laporan</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Laporan Ekstrakurikuler</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Ekstrakurikuler</h4>
                            <a href="/exportEkstrakurikuler" class="btn btn-primary ml-auto">Export Excel</a>
                        </div>
                        <div class="card-body">
                            <form action="/laporanEkstrakurikuler">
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
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Ekstrakurikuler</th>
                                            <th>Hari</th>
                                            <th>Jam Mulai</th>
                                            <th>Jam Selesai</th>
                                            <th>Tempat</th>
                                            <th>Pelatih</th>
                                            <th>Petugas Piket</th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ekstrakurikulers as $ekstrakurikuler)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $ekstrakurikuler->ekstrakurikuler }}</td>
                                                <td>{{ $ekstrakurikuler->hari }}</td>
                                                <td>{{ $ekstrakurikuler->jam_mulai }}</td>
                                                <td>{{ $ekstrakurikuler->jam_selesai }}</td>
                                                <td>{{ $ekstrakurikuler->tempat }}</td>
                                                <td>{{ $ekstrakurikuler->pelatih->nama }}</td>
                                                <td>{{ $ekstrakurikuler->petugas_piket }}</td>
                                                <td class="text-center">
                                                    <a href="/ekstrakurikuler/{{ $ekstrakurikuler->id }}/edit"
                                                        class="badge badge-info"><span class="fas fa-edit"></span></a>
                                                </td>
                                                <td class="text-center">
                                                    <form action="/ekstrakurikuler/{{ $ekstrakurikuler->id }}"
                                                        method="post">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="badge badge-danger border-0"
                                                            onclick="return confirm('Hapus Ekstrakurikuler?')"><span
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
