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
                    swal("Berhasil!", "Tambah Ekstrakurikuler Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('error'))
                <script>
                    swal("Gagal!", "Ekstrakurikuler Sudah Terdaftar!", "error");
                </script>
            @endif

            @if (session()->has('update'))
                <script>
                    swal("Berhasil!", "Edit Ekstrakurikuler Berhasil!", "success");
                </script>
            @endif

            @if (session()->has('destroy'))
                <script>
                    swal("Berhasil!", "Hapus Ekstrakurikuler Berhasil!", "success");
                </script>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>List Ekstrakurikuler</h4>
                            <a href="/ekstrakurikuler/create" class="btn btn-primary ml-auto">Tambah Ekstrakurikuler</a>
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
