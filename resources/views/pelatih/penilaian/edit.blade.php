@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Penilaian</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Edit Penilaian Siswa</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/penilaian/{{ $penilaian->id }}" method="post">
                            @method('put')
                            @csrf
                            <div class="card-header">
                                <h4>Edit Penilaian Siswa</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Siswa</label>
                                    <input type="hidden" value="{{ $penilaian->siswa_id }}" name="siswa_id">
                                    <input type="text" class="form-control" value="{{ $penilaian->siswa->nama }}"
                                        readonly>
                                </div>

                                <div class="form-group">
                                    <label>Ekstrakurikuler</label>
                                    <input type="hidden" value="{{ $penilaian->ekstrakurikuler_id }}"
                                        name="ekstrakurikuler_id">
                                    <input type="text" class="form-control"
                                        value="{{ $penilaian->ekstrakurikuler->ekstrakurikuler }}" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Siswa</label>
                                    <select name="nilai" class="form-control" required>
                                        <option value="A" {{ $penilaian->nilai == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ $penilaian->nilai == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ $penilaian->nilai == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ $penilaian->nilai == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" name="keterangan" required>{{ old('keterangan', $penilaian->keterangan) }}</textarea>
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
