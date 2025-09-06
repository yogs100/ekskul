@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Penilaian</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Tambah Penilaian Siswa</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/penilaian" method="post">
                            @csrf
                            <div class="card-header">
                                <h4>Tambah Penilaian Siswa</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Siswa</label>
                                    <select name="siswa_id" class="form-control" required>
                                        @foreach ($pendaftars as $pendaftar)
                                            <option value="{{ $pendaftar->siswa->id }}">
                                                {{ $pendaftar->siswa->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Ekstrakurikuler</label>
                                    <select name="ekstrakurikuler_id" class="form-control" required>
                                        @foreach ($ekstrakurikulers as $ekstrakurikuler)
                                            <option value="{{ $ekstrakurikuler->id }}">
                                                {{ $ekstrakurikuler->ekstrakurikuler }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nilai</label>
                                    <select name="nilai" class="form-control" required>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" name="keterangan" required>{{ old('keterangan') }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <a href="/penilaian" class="btn btn-secondary">Cancel</a>
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
