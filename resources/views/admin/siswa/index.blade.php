@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Siswa</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Siswa</div>
            </div>
        </div>

        <div class="section-body">

            @if (session()->has('success'))
                <script>
                    swal("Berhasil!", "Tambah Siswa Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('update'))
                <script>
                    swal("Berhasil!", "Edit Siswa Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('destroy'))
                <script>
                    swal("Berhasil!", "Hapus Siswa Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('reset'))
                <script>
                    swal("Berhasil!", "Reset Password Berhasil!", "success");
                </script>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Siswa</h4>
                            <a href="/siswa/create" class="btn btn-primary ml-auto">Tambah Siswa</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Kelas</th>
                                            <th>No HP</th>
                                            <th>Alamat</th>
                                            <th>Email</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($siswas as $siswa)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $siswa->nis }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>{{ $siswa->jenis_kelamin }}</td>
                                                <td>{{ $siswa->kelas }}</td>
                                                <td>{{ $siswa->nohp }}</td>
                                                <td>{{ $siswa->alamat }}</td>
                                                <td>{{ $siswa->email }}</td>
                                                <td class="text-center">
                                                    <a href="/siswa/{{ $siswa->id }}/edit" class="badge badge-info"><span
                                                            class="fas fa-edit"></span></a>
                                                </td>
                                                <td class="text-center">
                                                    <form action="/siswa/resetPassword" method="post">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $siswa->id }}">
                                                        <button class="badge badge-warning border-0"
                                                            onclick="return confirm('Reset Password User Ini?')"><span
                                                                class="fas fa-eye"></span>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-center">
                                                    <form action="/siswa/{{ $siswa->id }}" method="post">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="badge badge-danger border-0"
                                                            onclick="return confirm('Hapus Siswa?')"><span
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
