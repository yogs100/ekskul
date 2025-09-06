@extends('layouts.main')

@section('container')
    <!-- Main Content -->
    <section class="section">
        <div class="section-header">
            <h1>Pembina</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="/">Dashboard</a></div>
                <div class="breadcrumb-item">Pembina</div>
            </div>
        </div>

        <div class="section-body">

            @if (session()->has('success'))
                <script>
                    swal("Berhasil!", "Tambah Pembina Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('update'))
                <script>
                    swal("Berhasil!", "Edit Pembina Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('destroy'))
                <script>
                    swal("Berhasil!", "Hapus Pembina Berhasil!", "success");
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
                            <h4>List Pembina</h4>
                            <a href="/pembina/create" class="btn btn-primary ml-auto">Tambah Pembina</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIP</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>No HP</th>
                                            <th>Alamat</th>
                                            <th>Email</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pembinas as $pembina)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $pembina->nip }}</td>
                                                <td>{{ $pembina->nama }}</td>
                                                <td>{{ $pembina->jenis_kelamin }}</td>
                                                <td>{{ $pembina->nohp }}</td>
                                                <td>{{ $pembina->alamat }}</td>
                                                <td>{{ $pembina->email }}</td>
                                                <td class="text-center">
                                                    <a href="/pembina/{{ $pembina->id }}/edit"
                                                        class="badge badge-info"><span class="fas fa-edit"></span></a>
                                                </td>
                                                <td class="text-center">
                                                    <form action="/pembina/resetPassword" method="post">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $pembina->id }}">
                                                        <button class="badge badge-warning border-0"
                                                            onclick="return confirm('Reset Password User Ini?')"><span
                                                                class="fas fa-eye"></span>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-center">
                                                    <form action="/pembina/{{ $pembina->id }}" method="post">
                                                        @method('delete')
                                                        @csrf
                                                        <button class="badge badge-danger border-0"
                                                            onclick="return confirm('Hapus Pembina?')"><span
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
