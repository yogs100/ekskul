@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Ekstrakurikuler</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Ekstrakurikuler</div>
            </div>
        </div>

        <div class="section-body">
            @if (session()->has('success'))
                <script>
                    swal("Berhasil!", "Pendaftaran Ekstrakurikuler Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('error'))
                <script>
                    swal("Gagal!", "Gagal! Ekstrakurikuler Sudah Terdaftar!", "error");
                </script>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Ekstrakurikuler Terdaftar</h4>
                            <a href="/siswaEkstrakurikuler/create" class="btn btn-primary ml-auto">Daftar
                                Ekstrakurikuler</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Ekstrakurikuler</th>
                                            <th>Tanggal Daftar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendaftars as $pendaftar)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ Auth::guard('siswa')->user()->nis }}</td>
                                                <td>{{ Auth::guard('siswa')->user()->nama }}</td>
                                                <td>{{ $pendaftar->ekstrakurikuler->ekstrakurikuler }}</td>
                                                <td>{{ date('d M Y', strtotime($pendaftar->created_at)) }}</td>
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
