@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
        </div>

        @if (session()->has('updatePassword'))
            <script>
                swal("Berhasil!", "Password Berhasil Diperbarui!", "success");
            </script>
        @endif

        @if (Auth::guard($guard)->user()->level_id === 1)
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Pembina</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalPembina }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="far fa-newspaper"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Pelatih</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalPelatih }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-file"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Siswa</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalSiswa }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Ekskul</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalEkskul }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif (Auth::guard($guard)->user()->level_id === 2)
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Level</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard($guard)->user()->level->level }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="far fa-newspaper"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jenis Kelamin</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard($guard)->user()->jenis_kelamin }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-file"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Pelatih</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalPelatih }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Ekskul</h4>
                            </div>
                            <div class="card-body">
                                {{ $totalEkskul }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif (Auth::guard($guard)->user()->level_id === 3)
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Level</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard($guard)->user()->level->level }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="far fa-newspaper"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jenis Kelamin</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard($guard)->user()->jenis_kelamin }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-file"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Ekstrakurikuler Terdaftar</h4>
                            </div>
                            <div class="card-body">
                                {{ $ekskulTotal }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Siswa Terdaftar</h4>
                            </div>
                            <div class="card-body">
                                {{ $siswaTerdaftar }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif (Auth::guard($guard)->user()->level_id === 4)
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>NIS</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard('siswa')->user()->nis }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="far fa-newspaper"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Kelas</h4>
                            </div>
                            <div class="card-body">
                                {{ Auth::guard('siswa')->user()->kelas }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="far fa-file"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Ekstrakurikuler Terdaftar</h4>
                            </div>
                            <div class="card-body">
                                {{ $ekskulTerdaftar }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Ekstrakurikuler Total</h4>
                            </div>
                            <div class="card-body">
                                {{ $ekskulTotal }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Ekstrakurikuler</h4>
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
                                        @foreach ($ekskuls as $ekskul)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $ekskul->ekstrakurikuler }}</td>
                                                <td>{{ $ekskul->hari }}</td>
                                                <td>{{ $ekskul->jam_mulai }}</td>
                                                <td>{{ $ekskul->jam_selesai }}</td>
                                                <td>{{ $ekskul->tempat }}</td>
                                                <td>{{ $ekskul->pelatih->nama }}</td>
                                                <td>{{ $ekskul->petugas_piket }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </section>
@endsection
