@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Siswa</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Edit Siswa</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/siswa/{{ $siswa->id }}" method="post">
                            @method('put')
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>NIS</label>
                                    <input type="text" name="nis"
                                        class="form-control @error('nis') is-invalid @enderror"
                                        value="{{ old('nis', $siswa->nis) }}" required>
                                    @error('nis')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" name="nama"
                                        value="{{ old('nama', $siswa->nama) }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <br>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio1" name="jenis_kelamin"
                                            class="custom-control-input" value="Laki-Laki"
                                            @if (old('jenis_kelamin', $siswa->jenis_kelamin == 'Laki-Laki')) checked @endif>
                                        <label class="custom-control-label" for="radio1">Laki -
                                            Laki</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio" id="radio2" name="jenis_kelamin"
                                            class="custom-control-input" value="Perempuan"
                                            @if (old('jenis_kelamin', $siswa->jenis_kelamin == 'Perempuan')) checked @endif>
                                        <label class="custom-control-label" for="radio2">Perempuan</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Kelas</label>
                                    <select class="form-control selectric" name="kelas" required>
                                        <option @if (old('kelas', $siswa->kelas == 'X-1')) selected @endif>X-1</option>
                                        <option @if (old('kelas', $siswa->kelas == 'X-2')) selected @endif>X-2</option>
                                        <option @if (old('kelas', $siswa->kelas == 'X-3')) selected @endif>X-3</option>
                                        <option @if (old('kelas', $siswa->kelas == 'X-4')) selected @endif>X-4</option>
                                        <option @if (old('kelas', $siswa->kelas == 'X-5')) selected @endif>X-5</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>No HP</label>
                                    <input type="number" class="form-control @error('nohp') is-invalid @enderror"
                                        name="nohp" value="{{ old('nohp', $siswa->nohp) }}" required>
                                    @error('nohp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email', $siswa->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ 'Email sudah terdaftar!' }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/siswa" class="btn btn-secondary">Cancel</a>
                                    <button class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
