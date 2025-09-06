@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Profile</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Profile</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form>
                            <div class="card-header">
                                <h4>Detail Profil</h4>
                            </div>
                            @if (Auth::guard($guard)->user()->level_id === 2)
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->email }}" readonly autofocus>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nama }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>NIP</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nip }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->jenis_kelamin }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Nomor HP</label>
                                        <input type="number" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nohp }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Level</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->level->level }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea class="form-control">{{ Auth::guard($guard)->user()->alamat }}</textarea>
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/dashboard" class="btn btn-primary">Dashboard</a>
                                </div>
                            @elseif (Auth::guard($guard)->user()->level_id === 3)
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->email }}" readonly autofocus>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nama }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->jenis_kelamin }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Nomor HP</label>
                                        <input type="number" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nohp }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Level</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->level->level }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea class="form-control">{{ Auth::guard($guard)->user()->alamat }}</textarea>
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/dashboard" class="btn btn-primary">Dashboard</a>
                                </div>
                            @elseif (Auth::guard($guard)->user()->level_id === 4)
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->email }}" readonly autofocus>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nama }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>NIS</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nis }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Kelas</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->kelas }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->jenis_kelamin }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Nomor HP</label>
                                        <input type="number" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->nohp }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Level</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::guard($guard)->user()->level->level }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea class="form-control">{{ Auth::guard($guard)->user()->alamat }}</textarea>
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <a href="/dashboard" class="btn btn-primary">Dashboard</a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
