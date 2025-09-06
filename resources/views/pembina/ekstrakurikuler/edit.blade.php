@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Penilaian</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Edit Ekstrakurikuler</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/ekstrakurikuler/{{ $ekstrakurikuler->id }}" method="post">
                            @method('put')
                            @csrf
                            <div class="card-header">
                                <h4>Edit Ekstrakurikuler</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Ekstrakurikuler</label>
                                    <input type="text"
                                        class="form-control @error('ekstrakurikuler') is-invalid @enderror"
                                        name="ekstrakurikuler"
                                        value="{{ old('ekstrakurikuler', $ekstrakurikuler->ekstrakurikuler) }}">
                                    @error('ekstrakurikuler')
                                        <div class="invalid-feedback">
                                            {{ 'Ekstrakurikuler sudah terdaftar!' }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>Hari</label>
                                    <select class="form-control" name="hari">
                                        <option value="Senin"
                                            {{ old('hari', $ekstrakurikuler->hari) == 'Senin' ? 'selected' : '' }}>
                                            Senin</option>
                                        <option value="Selasa"
                                            {{ old('hari', $ekstrakurikuler->hari) == 'Selasa' ? 'selected' : '' }}>
                                            Selasa</option>
                                        <option value="Rabu"
                                            {{ old('hari', $ekstrakurikuler->hari) == 'Rabu' ? 'selected' : '' }}>
                                            Rabu</option>
                                        <option value="Kamis"
                                            {{ old('hari', $ekstrakurikuler->hari) == 'Kamis' ? 'selected' : '' }}>
                                            Kamis</option>
                                        <option value="Jumat"
                                            {{ old('hari', $ekstrakurikuler->hari) == 'Jumat' ? 'selected' : '' }}>
                                            Jumat</option>
                                        <option value="Sabtu"
                                            {{ old('hari', $ekstrakurikuler->hari == 'Sabtu') ? 'selected' : '' }}>
                                            Sabtu</option>
                                        <option value="Minggu"
                                            {{ old('hari', $ekstrakurikuler->hari == 'Minggu') ? 'selected' : '' }}>
                                            Minggu</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jam Mulai</label>
                                    <input type="time" class="form-control" name="jam_mulai"
                                        value="{{ old('jam_mulai', $ekstrakurikuler->jam_mulai) }}">
                                </div>
                                <div class="form-group">
                                    <label>Jam Selesai</label>
                                    <input type="time" class="form-control" name="jam_selesai"
                                        value="{{ old('jam_selesai', $ekstrakurikuler->jam_selesai) }}">
                                </div>
                                <div class="form-group">
                                    <label>Tempat</label>
                                    <input type="text" class="form-control" name="tempat"
                                        value="{{ old('tempat', $ekstrakurikuler->tempat) }}">
                                </div>
                                <div class="form-group">
                                    <label>Pelatih</label>
                                    <select name="pelatih_id" class="form-control">
                                        @foreach ($pelatihs as $pelatih)
                                            <option value="{{ $pelatih->id }}"
                                                {{ old('pelatih_id', $ekstrakurikuler->pelatih_id) == $pelatih->id ? 'selected' : '' }}>
                                                {{ $pelatih->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Petugas Piket</label>
                                    <input type="text" class="form-control" name="petugas_piket"
                                        value="{{ old('petugas_piket', $ekstrakurikuler->petugas_piket) }}">
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/ekstrakurikuler" class="btn btn-secondary">Cancel</a>
                                    <button class="btn btn-primary">Submit</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
