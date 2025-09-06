@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Ekstrakurikuler</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Jadwal Ekstrakurikuler</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Jadwal Ekstrakurikuler Terdaftar</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Ekstrakurikuler</th>
                                            <th>Hari</th>
                                            <th>Jam Mulai</th>
                                            <th>Jam Selesai</th>
                                            <th>Tempat</th>
                                            <th>Pelatih</th>
                                            <th>Petugas Piket</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendaftars as $pendaftar)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->ekstrakurikuler }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->hari }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->jam_mulai }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->jam_selesai }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->tempat }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->pelatih->nama }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->petugas_piket }}</td>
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
