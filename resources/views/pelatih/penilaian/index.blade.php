@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Ekstrakurikuler</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Penilaian</div>
            </div>
        </div>

        <div class="section-body">

            @if (session()->has('success'))
                <script>
                    swal("Berhasil!", "Tambah Penilaian Siswa Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('error'))
                <script>
                    swal("Gagal!", "Siswa Sudah Terdaftar di Penilaian!", "error");
                </script>
            @endif

            @if (session()->has('update'))
                <script>
                    swal("Berhasil!", "Update Penilaian Siswa Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('destroy'))
                <script>
                    swal("Berhasil!", "Hapus Penilaian Siswa Berhasil!", "success");
                </script>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Penilaian Siswa</h4>
                            <a href="/penilaian/create" class="btn btn-primary ml-auto">Tambah Penilaian Siswa</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Siswa</th>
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
