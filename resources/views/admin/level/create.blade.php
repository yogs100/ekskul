@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Level</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Tambah Level</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/level" method="post">
                            @csrf
                            <div class="card-header">
                                <h4>Tambah Level</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Level</label>
                                    <input type="text" class="form-control @error('level') is-invalid @enderror"
                                        name="level" value="{{ old('level') }}" required>
                                    @error('level')
                                        <div class="invalid-feedback">
                                            {{ 'Level sudah terdaftar!' }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/level" class="btn btn-secondary">Cancel</a>
                                    <button class="btn btn-primary">Submit</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
